<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index()
    {
        $entries = [];

        if (Storage::exists('current.txt')) {
            $lines = Storage::get('current.txt');
            $lines = explode("\n", trim($lines));

            foreach ($lines as $line) {
                $parts = explode('|', $line);

                if (count($parts) >= 5) {
                    $entries[] = [
                        'id'         => $parts[0],
                        'name'       => $parts[1],
                        'class'      => $parts[2],
                        'clock_type' => $parts[3],
                        'clock_time' => Carbon::parse($parts[4]), // ✅ parse into Carbon
                    ];
                }
            }
        }

        return view('index', compact('entries'));
    }

    public function store(Request $request)
    {
        $studentId = $request->input('student_id');
        $students  = $this->getStudents();

        if (!isset($students[$studentId])) {
            return back()->with('error', 'Student not found!');
        }

        $student   = $students[$studentId];
        $timestamp = now('Asia/Jakarta')->toDateTimeString();

        // Determine clock type (clock-in vs clock-out)
        // $hour = now('Asia/Jakarta')->hour;
        // $clockType = $hour <= 8 ? 'clock_in' : ($hour >= 17 ? 'clock_out' : 'invalid');

        // if ($clockType === 'invalid') {
        //     return response()->json(['error' => 'Not valid attendance time'], 400);
        // }

        // FOR DEMONSTRATION ONLY
        $clockType = "ATTEND";

        $record = "{$studentId}|{$student['name']}|{$student['class']}|{$clockType}|{$timestamp}";

        Storage::append('current.txt', $record);

        return back()->with('success', 'Successfully logged!');
    }

    private function getStudents()
    {
        $file = 'students.txt';
        $students = [];

        if (Storage::exists($file)) {
            $lines = explode("\n", trim(Storage::get($file)));

            foreach ($lines as $line) {
                [$id, $name, $class] = explode('|', $line);

                $students[trim($id)] = [
                    'name'  => trim($name),
                    'class' => trim($class), // 🔹 trims newline/spaces
                ];
            }
        }

        return $students;
    }
}
