<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class AttendanceController extends Controller
{
    public function index()
    {
        return view('index');
    }

    public function store(Request $request)
    {
        // Decide clock type based on time
        $now = now();
        $clockType = $now->lte($now->copy()->setTime(8, 0)) ? 'in' : 
                     ($now->gte($now->copy()->setTime(17, 0)) ? 'out' : 'in'); 

        // Prevent duplicate clock in/out for same day
        $existing = Attendance::where('user_id', $request->user_id)
            ->whereDate('created_at', today())
            ->where('clock_type', $clockType)
            ->exists();

        if ($existing) {
            return response()->json(['message' => "Already clocked {$clockType} today"], 400);
        }

        // Save attendance
        Attendance::create([
            'user_id'   => $request->user_id,
            'clock_type'=> $clockType,
            'submitted' => false,
        ]);

        // Count unsent
        $unsentCount = Attendance::where('submitted', false)->count();

        if ($unsentCount >= 10) {
            Artisan::call('attendance:submit-batch');
        }

        return response()->json([
            'message' => "Clocked {$clockType} successfully",
            'unsent_count' => $unsentCount,
        ]);
    }
}
