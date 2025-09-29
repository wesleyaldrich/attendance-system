<?php

namespace App\Console\Commands;

use App\Models\Attendance;
use Illuminate\Console\Command;

class SubmitAttendanceBatchCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:submit-attendance-batch-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Submit attendance every 10 records';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $records = Attendance::where('submitted', false)
            ->orderBy('created_at')
            ->take(10)
            ->get();

        if ($records->count() === 10) {
            // Example: push to remote DB or API
            foreach ($records as $record) {
                $record->submitted = true;
                $record->save();
            }

            $this->info("Submitted 10 attendance records.");
        } else {
            $this->info("Not enough records yet. Found {$records->count()}.");
        }
    }
}
