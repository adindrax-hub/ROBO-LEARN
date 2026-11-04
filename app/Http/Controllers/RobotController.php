<?php

namespace App\Http\Controllers;

use App\Models\Robot;
use Illuminate\Http\Request;

class RobotController extends Controller
{
    public function index()
    {
        $robots = Robot::latest()->get();
        $totalRobots = Robot::count();$connectedCount = Robot::where('status', 'Connected')->count();
        
        return view('admin.dashboard', compact('robots', 'totalRobots', 'connectedCount'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:robots,serial_number',
            'status' => 'required|in:Connected,Disconnected,Maintenance',
            'battery_or_power' => 'required|integer',
        ]);

        Robot::create($request->all());

        return redirect()->route('dashboard')->with('success', 'Perangkat robot berhasil ditambahkan!');
    }

    public function update(Request $request, Robot$robot)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'serial_number' => 'required|string|unique:robots,serial_number,' . $robot->id,
            'status' => 'required|in:Connected,Disconnected,Maintenance',
            'battery_or_power' => 'required|integer',
        ]);

        $robot->update($request->all());

        return redirect()->route('dashboard')->with('success', 'Data perangkat berhasil diperbarui!');
    }

    public function destroy(Robot $robot)
    {
        $robot->delete();
        return redirect()->route('dashboard')->with('success', 'Perangkat robot berhasil dihapus!');
    }
}