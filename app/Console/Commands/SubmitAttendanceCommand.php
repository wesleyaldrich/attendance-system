<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class SubmitAttendanceCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:submit-attendance-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Submit all attendance in current.txt to DB and archive the file';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $file = 'current.txt';

        if (!Storage::exists($file) || trim(Storage::get($file)) === '') {
            $this->error("No attendance records found in {$file}.");
            return;
        }

        $lines = explode("\n", trim(Storage::get($file)));

        foreach ($lines as $line) {
            if (empty($line)) continue;

            [$userId, $studentName, $classCode, $clockType, $timestamp] = explode('|', $line);

            Attendance::create([
                'user_id'    => $userId,
                'student_name' => $studentName,
                'class_code' => $classCode,
                'clock_type' => $clockType,
                'clock_time' => $timestamp,
            ]);
        }

        // Archive into stored/{date}.txt
        $archiveFile = 'stored/' . now()->toDateString() . '.txt';
        Storage::append($archiveFile, Storage::get($file));

        // Clear current.txt
        Storage::put($file, '');

        $this->info("✅ Submitted all attendance to DB and archived to {$archiveFile}");
    }
}
