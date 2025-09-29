<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AttendanceController extends Controller
{
    public function index()
    {
        $file = 'current.txt';

        if (Storage::exists($file)) {
            $lines = explode("\n", trim(Storage::get($file)));

            $entries = collect($lines)
                ->filter() // remove empty lines
                ->map(function ($line) {
                    // Expected format: id|name|class|clock_type|timestamp
                    [$id, $name, $class, $clockType, $timestamp] = explode('|', $line);
                    return [
                        'student_id' => $id,
                        'name'       => $name,
                        'class'      => $class,
                        'clock_type' => $clockType,
                        'clock_time' => $timestamp,
                    ];
                });
        } else {
            $entries = collect();
        }

        return view('index', compact('entries'));
    }

    public function store(Request $request)
    {
        $studentId = $request->input('student_id');
        $students  = $this->getStudents();

        if (!isset($students[$studentId])) {
            return response()->json(['error' => 'Student not found'], 404);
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

        return back();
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
