<?php

namespace App\Notifications;

use App\Models\Report;
use App\Services\FirebasePushNotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;
use Throwable;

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
            'message' => 'A new ' .
                ($this->report->category?->name ?? 'community') .
                ' report was submitted in ' .
                ($this->report->neighbourhood?->name ?? 'your saved area') .
                ': ' . $this->report->title,
            'report_id' => $this->report->id,
            'url' => route('reports.show', $this->report->id),
            'icon' => 'geo-alt',
            'colour' => 'primary',
        ];
    }

    /**
     * Send Firebase push notifications to all registered devices.
     */
    public function sendPushNotification(object $notifiable): void
    {
        $devices = $notifiable->firebaseDevices()->get();

        if ($devices->isEmpty()) {
            return;
        }

        $title = 'New report in your saved area';

        $body = 'A new ' .
            ($this->report->category?->name ?? 'community') .
            ' report was submitted in ' .
            ($this->report->neighbourhood?->name ?? 'your saved area') .
            ': ' . $this->report->title;

        $url = route('reports.show', $this->report->id);

        $firebase = app(FirebasePushNotificationService::class);

        foreach ($devices as $device) {
            try {
                $firebase->sendToDevice(
                    $device->token,
                    $title,
                    $body,
                    [
                        'type' => 'new_neighbourhood_report',
                        'report_id' => (string) $this->report->id,
                        'url' => $url,
                    ]
                );
            } catch (Throwable $exception) {
                Log::warning(
                    'NEYBA report push notification failed.',
                    [
                        'user_id' => $notifiable->id,
                        'device_id' => $device->id,
                        'error' => $exception->getMessage(),
                    ]
                );
            }
        }
    }
}
