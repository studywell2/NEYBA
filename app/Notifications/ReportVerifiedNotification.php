<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportVerifiedNotification extends Notification
{
    use Queueable;

    public function __construct(public Report $report)
    {
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'report_verified',
            'title' => 'Your report is now verified',
            'message' => 'Your report has received enough community confirmations: ' . $this->report->title,
            'report_id' => $this->report->id,
            'url' => route('reports.show', $this->report->id),
            'icon' => 'patch-check-fill',
            'colour' => 'success',
        ];
    }
}
