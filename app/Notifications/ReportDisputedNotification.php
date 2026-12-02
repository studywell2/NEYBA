<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportDisputedNotification extends Notification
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
            'type' => 'report_disputed',
            'title' => 'Your report has been disputed',
            'message' => 'A community member disputed your report: ' . $this->report->title,
            'report_id' => $this->report->id,
            'url' => route('reports.show', $this->report->id),
            'icon' => 'exclamation-triangle',
            'colour' => 'warning',
        ];
    }
}
