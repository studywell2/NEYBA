<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewNeighbourhoodReportNotification extends Notification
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
            'type' => 'new_neighbourhood_report',
            'title' => 'New report in your saved area',
            'message' => 'A new ' . ($this->report->category?->name ?? 'community') . ' report was submitted in ' . ($this->report->neighbourhood?->name ?? 'your saved area') . ': ' . $this->report->title,
            'report_id' => $this->report->id,
            'url' => route('reports.show', $this->report->id),
            'icon' => 'geo-alt',
            'colour' => 'primary',
        ];
    }
}
