/*
 * ROBO-LEARN - Firmware ESP32 Lengan Robot 4-Axis (WebSocket)
 *
 * Library (Arduino IDE > Library Manager / Boards Manager):
 *   - ESP32 board package (Espressif)
 *   - ESP32Servo
 *   - ArduinoJson (v7)
 *   - ESPAsyncWebServer + AsyncTCP (fork ESP32Async, install manual dari GitHub ESP32Async)
 *
 * Protokol (JSON via ws://<IP-ESP32>/ws):
 *   Browser -> ESP32 : {"cmd":"servo","s":[base,shoulder,elbow,gripper]}   (0-180 derajat)
 *   ESP32 -> Browser : {"type":"hello","s":[...],"rssi":-55,...}           (saat tersambung)
 *                      {"type":"telemetry","s":[...],"rssi":-55,"heap":..,"uptime":..} (tiap 2 detik)
 *
 * Catatan perangkat keras: beri daya servo dari sumber 5V terpisah (bukan pin 5V ESP32)
 * dan sambungkan GND-nya ke GND ESP32.
 */
#include <WiFi.h>
#include <ESPAsyncWebServer.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>

// ====== KONFIGURASI (ganti sesuai jaringan Anda) ======
const char* WIFI_SSID = "GANTI_NAMA_WIFI";
const char* WIFI_PASS = "GANTI_PASSWORD_WIFI";

const uint8_t SERVO_PINS[4]    = {13, 14, 26, 27};   // base, shoulder, elbow, gripper
const int     SERVO_MIN_US     = 500;
const int     SERVO_MAX_US     = 2400;
const uint32_t WIFI_TIMEOUT_MS = 20000;
const uint32_t TELEMETRY_MS    = 2000;

int   angles[4] = {90, 90, 90, 48};   // posisi awal = nilai awal slider di halaman simulasi
Servo servos[4];

AsyncWebServer server(80);
AsyncWebSocket ws("/ws");
uint32_t lastTelemetry = 0;

void applyAngles() {
  for (int i = 0; i < 4; i++) servos[i].write(angles[i]);
}

// client == nullptr -> kirim ke semua klien
void sendState(AsyncWebSocketClient* client, const char* type) {
  JsonDocument doc;
  doc["type"]   = type;
  doc["rssi"]   = WiFi.RSSI();
  doc["heap"]   = ESP.getFreeHeap();
  doc["uptime"] = millis() / 1000;
  JsonArray s = doc["s"].to<JsonArray>();
  for (int i = 0; i < 4; i++) s.add(angles[i]);

  String out;
  serializeJson(doc, out);
  if (client) client->text(out); else ws.textAll(out);
}

void handleCommand(uint8_t* data, size_t len) {
  JsonDocument doc;
  if (deserializeJson(doc, data, len)) {
    Serial.println("[WS] JSON tidak valid, diabaikan");
    return;
  }
  const char* cmd = doc["cmd"] | "";
  JsonArray s = doc["s"];
  if (strcmp(cmd, "servo") != 0 || s.isNull() || s.size() != 4) {
    Serial.println("[WS] Perintah tidak dikenal, diabaikan");
    return;
  }
  for (int i = 0; i < 4; i++) angles[i] = constrain(s[i].as<int>(), 0, 180);  // validasi rentang
  applyAngles();
}

void onWsEvent(AsyncWebSocket*, AsyncWebSocketClient* client, AwsEventType type,
               void* arg, uint8_t* data, size_t len) {
  switch (type) {
    case WS_EVT_CONNECT:
      Serial.printf("[WS] Klien #%u tersambung dari %s\n", client->id(), client->remoteIP().toString().c_str());
      sendState(client, "hello");
      break;
    case WS_EVT_DISCONNECT:
      Serial.printf("[WS] Klien #%u terputus\n", client->id());
      break;
    case WS_EVT_DATA: {
      AwsFrameInfo* info = (AwsFrameInfo*)arg;
      // Hanya terima frame teks utuh (pesan kecil)
      if (info->final && info->index == 0 && info->len == len && info->opcode == WS_TEXT) {
        handleCommand(data, len);
      }
      break;
    }
    default:
      break;
  }
}

void connectWifi() {
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASS);
  Serial.printf("Menghubungkan ke WiFi \"%s\"", WIFI_SSID);
  uint32_t start = millis();
  while (WiFi.status() != WL_CONNECTED) {
    if (millis() - start > WIFI_TIMEOUT_MS) {
      Serial.println("\nGagal terhubung WiFi, restart...");
      ESP.restart();
    }
    delay(500);
    Serial.print(".");
  }
  Serial.printf("\nTerhubung. IP ESP32: %s  -> isi IP ini di halaman Simulasi\n", WiFi.localIP().toString().c_str());
}

void setup() {
  Serial.begin(115200);

  ESP32PWM::allocateTimer(0);
  ESP32PWM::allocateTimer(1);
  ESP32PWM::allocateTimer(2);
  ESP32PWM::allocateTimer(3);
  for (int i = 0; i < 4; i++) {
    servos[i].setPeriodHertz(50);
    servos[i].attach(SERVO_PINS[i], SERVO_MIN_US, SERVO_MAX_US);
  }
  applyAngles();

  connectWifi();

  ws.onEvent(onWsEvent);
  server.addHandler(&ws);
  server.on("/", HTTP_GET, [](AsyncWebServerRequest* req) {
    req->send(200, "text/plain", "ROBO-LEARN ESP32 siap. WebSocket di /ws");
  });
  server.begin();
}

void loop() {
  ws.cleanupClients();
  if (ws.count() > 0 && millis() - lastTelemetry >= TELEMETRY_MS) {
    lastTelemetry = millis();
    sendState(nullptr, "telemetry");
  }
}
