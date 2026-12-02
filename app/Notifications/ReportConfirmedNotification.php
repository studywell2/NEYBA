<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ReportConfirmedNotification extends Notification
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
            'type' => 'report_confirmed',
            'title' => 'Your report received a confirmation',
            'message' => 'Someone in the community confirmed your report: ' . $this->report->title,
            'report_id' => $this->report->id,
            'url' => route('reports.show', $this->report->id),
            'icon' => 'lightning-charge',
            'colour' => 'success',
        ];
    }
}
