// ROBO-LEARN: pembangkit gerak servo yang halus. C++ murni (tanpa Arduino) agar bisa diuji di komputer.
// Model yang sama dipakai simulator di browser (public/js/robolearn-motion.js).
//
// Servo hobi yang diperintah langsung ke sudut tujuan bergerak secepat motornya (sekitar 300-600 derajat/detik),
// mulai dan berhenti mendadak: lengan terlihat kaku, bergetar, dan menarik arus besar sesaat.
// Di sini perintah diubah menjadi lintasan:
//   moveTo    : lintasan berwaktu, kurva smootherstep (pelan-cepat-pelan)
//   setTarget : mengikuti target dengan penghalusan eksponensial + batas kecepatan (untuk slider)
#pragma once
#include <math.h>
#include <stdint.h>

namespace robomotion {

const int N = 4;                      // jumlah sendi
const float TAU = 0.08f;              // konstanta waktu mode ikut-target (detik)
const float FOLLOW_MAX_SPEED = 240.f; // batas kecepatan mode ikut-target (derajat/detik)

inline float clampf(float v, float lo, float hi) { return v < lo ? lo : (v > hi ? hi : v); }

// 0..1 -> 0..1 dengan kemiringan nol di kedua ujung.
inline float smootherstep(float t) {
  t = clampf(t, 0.f, 1.f);
  return t * t * t * (t * (t * 6.f - 15.f) + 10.f);
}

struct Mover {
  float current[N];   // posisi saat ini (derajat, pecahan)
  float target[N];
  float start[N];
  float end[N];
  bool timed;
  bool ease;
  uint32_t t0;
  uint32_t ms;

  void begin(const float* initial) {
    for (int i = 0; i < N; i++) { current[i] = target[i] = start[i] = end[i] = initial[i]; }
    timed = false; ease = true; t0 = 0; ms = 1;
  }

  // Mode ikut-target (slider). Membatalkan gerakan berwaktu.
  void setTarget(const float* t) {
    timed = false;
    for (int i = 0; i < N; i++) target[i] = t[i];
  }

  // Gerakan berwaktu ke semua sendi. easeMode=false -> linear.
  void moveTo(const float* t, uint32_t now, uint32_t duration, bool easeMode) {
    for (int i = 0; i < N; i++) { start[i] = current[i]; end[i] = t[i]; target[i] = t[i]; }
    t0 = now;
    ms = duration < 20 ? 20 : duration;
    ease = easeMode;
    timed = true;
  }

  // Berhenti di posisi saat ini.
  void stop() {
    timed = false;
    for (int i = 0; i < N; i++) target[i] = current[i];
  }

  bool moving() const {
    if (timed) return true;
    for (int i = 0; i < N; i++) if (fabsf(target[i] - current[i]) > 0.02f) return true;
    return false;
  }

  // Panggil tiap ~10 ms. dt dalam detik. Mengembalikan true bila ada sendi yang berubah.
  bool update(uint32_t now, float dt) {
    bool changed = false;
    if (timed) {
      float k = (float)(uint32_t)(now - t0) / (float)ms;   // selisih unsigned: aman saat millis() berputar
      bool done = k >= 1.f;
      float s = done ? 1.f : (ease ? smootherstep(k) : k);
      for (int i = 0; i < N; i++) {
        float v = start[i] + (end[i] - start[i]) * s;
        if (v != current[i]) changed = true;
        current[i] = v;
      }
      if (done) timed = false;
    } else {
      for (int i = 0; i < N; i++) {
        float diff = target[i] - current[i];
        if (fabsf(diff) < 0.02f) {
          if (current[i] != target[i]) { current[i] = target[i]; changed = true; }
          continue;
        }
        float step = diff * (1.f - expf(-dt / TAU));
        float lim = FOLLOW_MAX_SPEED * dt;
        if (fabsf(step) > lim) step = step > 0 ? lim : -lim;
        current[i] += step;
        changed = true;
      }
    }
    return changed;
  }
};

}  // namespace robomotion
