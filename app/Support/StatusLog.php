<?php

namespace App\Support;

use App\Models\Application;
use App\Models\User;
use App\Notifications\StatusChanged;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;

class StatusLog
{
    public static function record(Application $application, ?int $versionId, ?string $from, bool $notify): void
    {
        // A logging problem must never block a save or a submission.
        rescue(function () use ($application, $versionId, $from, $notify) {
            DB::table('application_status_histories')->insert([
                'application_version_id' => $versionId,
                'changed_by' => auth()->id(),
                'previous_status' => $from,
                'new_status' => $application->status,
                'changed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            if (! $notify) {
                return;
            }

            if ($application->status === 'pending_review') {
                Notification::send(User::whereIn('role', ['codl_admin', 'admin'])->get(),
                    new StatusChanged($application, 'was submitted for review'));
            } elseif ($from === 'pending_review') {
                $message = $application->status === 'draft' ? 'was returned for revision' : 'was ' . $application->status;
                $application->user?->notify(new StatusChanged($application, $message));
            }
        });
    }
}
