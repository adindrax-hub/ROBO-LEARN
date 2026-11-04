<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RoboLearnController extends Controller
{
    /**
     * Show the main ROBO-LEARN SPA page.
     */
    public function index()
    {
        return view('robolearn');
    }

    /**
     * Return dummy telemetry data (in real use, this would proxy to the ESP32).
     */
    public function getTelemetry(Request $request)
    {
        // Simulasi data telemetry - di produksi ini akan forward ke ESP32
        return response()->json([
            'cpu_load'  => rand(10, 80),
            'ram_used'  => rand(80, 200),
            'latency'   => rand(10, 60),
            'battery'   => number_format(rand(68, 84) / 10, 1),
            'connected' => false,
        ]);
    }

    /**
     * Forward servo command to ESP32 (proxy endpoint).
     */
    public function sendCommand(Request $request)
    {
        $request->validate([
            'ip'     => 'required|ip',
            'servo0' => 'required|integer|min:0|max:180',
            'servo1' => 'required|integer|min:0|max:180',
            'servo2' => 'required|integer|min:0|max:180',
        ]);

        // Di lingkungan produksi, kirim HTTP POST ke http://{ip}/servo
        // Untuk demo, kita hanya return success
        return response()->json([
            'status'  => 'ok',
            'message' => 'Perintah berhasil dikirim ke robot',
            'data'    => $request->only(['servo0', 'servo1', 'servo2']),
        ]);
    }
}
