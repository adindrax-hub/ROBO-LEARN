/*
 * ROBO-LEARN - Firmware ESP32 Lengan Robot 4-Axis (WebSocket) - gerak halus
 *
 * Library (Arduino IDE > Library Manager / Boards Manager):
 *   - ESP32 board package (Espressif)
 *   - ESP32Servo
 *   - ArduinoJson (v7)
 *   - ESPAsyncWebServer + AsyncTCP (fork ESP32Async, install manual dari GitHub ESP32Async)
 *   Berkas motion.h harus berada satu folder dengan sketch ini.
 *
 * Protokol (JSON via ws://<IP-ESP32>/ws):
 *   Browser -> ESP32 :
 *     {"cmd":"servo","s":[b,s,e,g]}                  ikuti target dengan halus (dipakai slider)
 *     {"cmd":"move","s":[b,s,e,g],"ms":800,"ease":true}   gerak berwaktu, pelan-cepat-pelan (preset, makro, blok)
 *     {"cmd":"stop"}                                  berhenti di posisi saat ini (darurat)
 *   ESP32 -> Browser :
 *     {"type":"hello"|"telemetry","s":[...posisi saat ini...],"moving":false,"rssi":-55,"heap":..,"uptime":..}
 *
 * Perangkat keras:
 *   - Beri daya servo dari catu 5-6 V terpisah (>= 3 A untuk 4 servo), JANGAN dari pin 5V ESP32; GND harus disatukan.
 *   - Pasang kapasitor 470-1000 uF di jalur daya servo agar tegangan tidak jatuh saat servo mulai bergerak.
 *   - Atur SERVO_MIN_DEG / SERVO_MAX_DEG sesuai batas mekanis lengan (jangan sampai servo mendorong batas fisik: servo
 *     "berdengung" dan menarik arus besar). Capit (gripper) sebaiknya dibatasi agar tidak menekan benda terlalu kuat.
 */
#include <WiFi.h>
#include <ESPAsyncWebServer.h>
#include <ArduinoJson.h>
#include <ESP32Servo.h>
#include "motion.h"

// ====== KONFIGURASI (ganti sesuai jaringan & perangkat Anda) ======
const char* WIFI_SSID = "GANTI_NAMA_WIFI";
const char* WIFI_PASS = "GANTI_PASSWORD_WIFI";

const uint8_t SERVO_PINS[4]       = {13, 14, 26, 27};        // base, shoulder, elbow, gripper
const float   SERVO_MIN_DEG[4]    = {0, 0, 0, 0};            // batas mekanis bawah tiap sendi
const float   SERVO_MAX_DEG[4]    = {180, 180, 180, 180};    // batas mekanis atas tiap sendi
const float   INITIAL_DEG[4]      = {90, 90, 90, 48};        // posisi awal (sama dengan simulator)
const int     PULSE_MIN_US        = 500;                     // lebar pulsa untuk 0 derajat (sesuaikan dengan servo)
const int     PULSE_MAX_US        = 2400;                    // lebar pulsa untuk 180 derajat
const uint32_t UPDATE_MS          = 10;                      // pembaruan gerak 100x per detik
const uint32_t WIFI_TIMEOUT_MS    = 20000;
const uint32_t TELEMETRY_MS       = 2000;

Servo servos[4];
robomotion::Mover mover;
int lastPulseUs[4] = {-1, -1, -1, -1};

AsyncWebServer server(80);
AsyncWebSocket ws("/ws");
portMUX_TYPE moverMux = portMUX_INITIALIZER_UNLOCKED;   // handler WebSocket dan loop() berjalan di task berbeda
uint32_t lastTelemetry = 0;
uint32_t lastUpdate = 0;

// Tulis posisi ke servo dengan resolusi mikrodetik (lebih halus daripada write() yang berderajat bulat).
void writeServos() {
  for (int i = 0; i < 4; i++) {
    float deg = robomotion::clampf(mover.current[i], SERVO_MIN_DEG[i], SERVO_MAX_DEG[i]);
    int us = (int)lroundf(PULSE_MIN_US + (deg / 180.0f) * (PULSE_MAX_US - PULSE_MIN_US));
    if (us != lastPulseUs[i]) {
      servos[i].writeMicroseconds(us);
      lastPulseUs[i] = us;
    }
  }
}

// client == nullptr -> kirim ke semua klien
void sendState(AsyncWebSocketClient* client, const char* type) {
  float snapshot[4];
  bool moving;
  portENTER_CRITICAL(&moverMux);
  for (int i = 0; i < 4; i++) snapshot[i] = mover.current[i];
  moving = mover.moving();
  portEXIT_CRITICAL(&moverMux);

  JsonDocument doc;
  doc["type"]   = type;
  doc["moving"] = moving;
  doc["rssi"]   = WiFi.RSSI();
  doc["heap"]   = ESP.getFreeHeap();
  doc["uptime"] = millis() / 1000;
  JsonArray s = doc["s"].to<JsonArray>();
  for (int i = 0; i < 4; i++) s.add((int)lroundf(snapshot[i]));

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

  if (strcmp(cmd, "stop") == 0) {
    portENTER_CRITICAL(&moverMux);
    mover.stop();
    portEXIT_CRITICAL(&moverMux);
    return;
  }

  JsonArray s = doc["s"];
  bool isServo = strcmp(cmd, "servo") == 0;
  bool isMove  = strcmp(cmd, "move") == 0;
  if ((!isServo && !isMove) || s.isNull() || s.size() != 4) {
    Serial.println("[WS] Perintah tidak dikenal, diabaikan");
    return;
  }

  float t[4];
  for (int i = 0; i < 4; i++) t[i] = robomotion::clampf(s[i].as<float>(), SERVO_MIN_DEG[i], SERVO_MAX_DEG[i]);  // validasi rentang

  portENTER_CRITICAL(&moverMux);
  if (isServo) {
    mover.setTarget(t);
  } else {
    uint32_t ms = (uint32_t)constrain((int)(doc["ms"] | 500), 50, 10000);
    bool ease = doc["ease"] | true;
    mover.moveTo(t, millis(), ms, ease);
  }
  portEXIT_CRITICAL(&moverMux);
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

  mover.begin(INITIAL_DEG);
  for (int i = 0; i < 4; i++) {
    servos[i].setPeriodHertz(50);
    servos[i].attach(SERVO_PINS[i], PULSE_MIN_US, PULSE_MAX_US);
  }
  writeServos();   // catatan: saat daya pertama menyala servo melompat ke posisi awal; jauhkan tangan dari lengan

  connectWifi();

  ws.onEvent(onWsEvent);
  server.addHandler(&ws);
  server.on("/", HTTP_GET, [](AsyncWebServerRequest* req) {
    req->send(200, "text/plain", "ROBO-LEARN ESP32 siap. WebSocket di /ws");
  });
  server.begin();
  lastUpdate = millis();
}

void loop() {
  uint32_t now = millis();
  if (now - lastUpdate >= UPDATE_MS) {
    float dt = (now - lastUpdate) / 1000.0f;
    lastUpdate = now;
    bool changed;
    portENTER_CRITICAL(&moverMux);
    changed = mover.update(now, dt);
    portEXIT_CRITICAL(&moverMux);
    if (changed) writeServos();
  }

  ws.cleanupClients();
  if (ws.count() > 0 && now - lastTelemetry >= TELEMETRY_MS) {
    lastTelemetry = now;
    sendState(nullptr, "telemetry");
  }
}
