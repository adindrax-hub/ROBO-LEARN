// Uji motion.h di komputer:  g++ -std=c++17 -Wall -Wextra -O2 firmware/test/test_motion.cpp -o test_motion && ./test_motion
#include <cstdio>
#include <cstdlib>
#include "../robo_learn_esp32/motion.h"

using namespace robomotion;
static int failures = 0, checks = 0;
#define CHECK(cond, msg) do { checks++; if (!(cond)) { failures++; std::printf("GAGAL: %s  (%s:%d)\n", msg, __FILE__, __LINE__); } } while (0)

static void init(Mover& m, float a, float b = 0, float c = 0, float d = 0) { float v[N] = {a, b, c, d}; m.begin(v); }

int main() {
  // 1) smootherstep
  CHECK(smootherstep(0) == 0.f && smootherstep(1) == 1.f, "ujung 0 dan 1");
  CHECK(fabsf(smootherstep(0.5f) - 0.5f) < 1e-6f, "simetris di 0,5");
  CHECK(smootherstep(0.01f) < 1e-4f, "awal sangat landai");
  { float prev = -1; bool mono = true; for (int i = 0; i <= 100; i++) { float v = smootherstep(i / 100.f); if (v < prev) mono = false; prev = v; } CHECK(mono, "monoton naik"); }

  // 2) moveTo: tiba tepat, mulai landai, kecepatan puncak terbatas
  { Mover m; init(m, 0); float t[N] = {90, 0, 0, 0};
    m.moveTo(t, 1000, 1000, true);
    float prev = 0, peak = 0, at5 = -1; uint32_t now = 1000; bool monotone = true;
    for (int i = 1; i <= 120; i++) {
      now += 10; m.update(now, 0.01f);
      float v = m.current[0]; if (v < prev - 1e-4f) monotone = false;
      float speed = (v - prev) / 0.01f; if (speed > peak) peak = speed;
      if (i == 5) { at5 = v; }
      prev = v;
    }
    CHECK(m.current[0] == 90.f, "tiba tepat di 90");
    CHECK(!m.timed, "gerakan berwaktu selesai");
    CHECK(monotone, "tidak pernah mundur");
    CHECK(at5 < 0.02f * 90, "5% waktu pertama < 2% jarak (tanpa hentakan)");
    CHECK(peak <= 90.f * 1.875f * 1.03f, "kecepatan puncak <= 1,875 x rata-rata");
    std::printf("  moveTo 0->90 / 1 dtk: kecepatan puncak %.1f deg/dtk (rata-rata 90, batas %.1f)\n", peak, 90 * 1.875f); }

  // 3) semua sendi tiba bersamaan
  { Mover m; init(m, 0, 0, 0, 0); float t[N] = {180, 30, 0, 90}; m.moveTo(t, 0, 800, true);
    for (int i = 1; i <= 40; i++) m.update(i * 10, 0.01f);   // 400 ms = setengah waktu
    CHECK(fabsf(m.current[0] / 180.f - m.current[1] / 30.f) < 1e-4f && fabsf(m.current[0] / 180.f - m.current[3] / 90.f) < 1e-4f, "fraksi jarak sama tiap sendi");
    for (int i = 41; i <= 90; i++) m.update(i * 10, 0.01f);
    CHECK(m.current[0] == 180.f && m.current[1] == 30.f && m.current[3] == 90.f, "semua tiba di target"); }

  // 4) linear bila ease=false
  { Mover m; init(m, 0); float t[N] = {100, 0, 0, 0}; m.moveTo(t, 0, 1000, false);
    for (int i = 1; i <= 50; i++) m.update(i * 10, 0.01f);
    CHECK(fabsf(m.current[0] - 50.f) < 0.01f, "linear: separuh waktu = separuh jarak"); }

  // 5) mode ikut-target: tidak overshoot, batas kecepatan, konvergen
  { Mover m; init(m, 0); float t[N] = {180, 0, 0, 0}; m.setTarget(t);
    float prev = 0, peak = 0; bool ok = true;
    for (int i = 1; i <= 400; i++) { m.update(i * 10, 0.01f); float v = m.current[0]; if (v > 180.f + 1e-4f || v < prev - 1e-4f) ok = false; float sp = (v - prev) / 0.01f; if (sp > peak) peak = sp; prev = v; }
    CHECK(ok, "tidak melampaui target dan tidak mundur");
    CHECK(m.current[0] == 180.f, "konvergen ke target");
    CHECK(peak <= FOLLOW_MAX_SPEED * 1.001f, "patuh batas kecepatan");
    std::printf("  ikut-target 0->180: kecepatan puncak %.1f deg/dtk (batas %.0f)\n", peak, FOLLOW_MAX_SPEED); }

  // 6) stop, serta sela-menyela
  { Mover m; init(m, 0); float a[N] = {100, 0, 0, 0}; m.moveTo(a, 0, 1000, true);
    for (int i = 1; i <= 30; i++) m.update(i * 10, 0.01f);
    float frozen = m.current[0]; m.stop();
    for (int i = 31; i <= 80; i++) m.update(i * 10, 0.01f);
    CHECK(m.current[0] == frozen && !m.moving(), "stop: diam di tempat");
    float b[N] = {0, 0, 0, 0}; m.moveTo(b, 800, 500, true);
    m.update(810, 0.01f);
    CHECK(fabsf(m.current[0] - frozen) < 0.5f, "gerakan baru lanjut dari posisi saat ini (tanpa lonjakan)"); }
  { Mover m; init(m, 0); float a[N] = {100, 0, 0, 0}; m.moveTo(a, 0, 1000, true);
    for (int i = 1; i <= 40; i++) m.update(i * 10, 0.01f);
    float before = m.current[0]; float t[N] = {10, 0, 0, 0}; m.setTarget(t); m.update(410, 0.01f);
    CHECK(!m.timed && fabsf(m.current[0] - before) < 3.f, "setTarget membatalkan gerakan berwaktu tanpa lonjakan"); }

  // 7) millis() berputar (uint32)
  { Mover m; init(m, 0); float t[N] = {60, 0, 0, 0}; uint32_t t0 = 0xFFFFFFF0u; m.moveTo(t, t0, 1000, true);
    uint32_t now = t0; for (int i = 1; i <= 110; i++) { now += 10; m.update(now, 0.01f); }
    CHECK(now < t0, "waktu memang sudah berputar melewati 0 (now lebih kecil dari t0)");
    CHECK(m.current[0] == 60.f, "tetap tiba di target setelah millis() berputar"); }

  // 8) durasi minimum 20 ms
  { Mover m; init(m, 0); float t[N] = {10, 0, 0, 0}; m.moveTo(t, 0, 1, true); CHECK(m.ms == 20, "durasi dijepit minimal 20 ms"); }

  std::printf("%d pemeriksaan, %d gagal\n", checks, failures);
  return failures == 0 ? 0 : 1;
}
