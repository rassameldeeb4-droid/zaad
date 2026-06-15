<?php

namespace App\Console\Commands;

use App\Models\ActivityLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class CleanupOldRecords extends Command
{
    protected $signature = 'records:cleanup';
    protected $description = 'Delete old notifications and activity logs, keeping only latest 200 of each';

    public function handle()
    {
        $keep = 200;

        $activityLogs = ActivityLog::count();
        if ($activityLogs > $keep) {
            $ids = ActivityLog::orderBy('created_at', 'desc')->skip($keep)->take($activityLogs - $keep)->pluck('id');
            ActivityLog::whereIn('id', $ids)->delete();
            $this->info("Deleted {$ids->count()} old activity logs");
        } else {
            $this->info("Activity logs ({$activityLogs}) are under {$keep}, nothing to delete");
        }

        $notifications = DB::table('notifications')->count();
        if ($notifications > $keep) {
            $ids = DB::table('notifications')->orderBy('created_at', 'desc')->skip($keep)->take($notifications - $keep)->pluck('id');
            DB::table('notifications')->whereIn('id', $ids)->delete();
            $this->info("Deleted {$ids->count()} old notifications");
        } else {
            $this->info("Notifications ({$notifications}) are under {$keep}, nothing to delete");
        }

        return Command::SUCCESS;
    }
}
