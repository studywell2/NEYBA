<?php

namespace App\Services;

use Google\Auth\Credentials\ServiceAccountCredentials;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FirebasePushNotificationService
{
    /**
     * Send a push notification to one Firebase device.
     */
    public function sendToDevice(
        string $deviceToken,
        string $title,
        string $body,
        array $data = []
    ): array {
        $credentialsPath = config('services.firebase.credentials');
        $projectId = config('services.firebase.project_id');

        // Confirm that the service account file exists.
        if (!$credentialsPath || !is_file($credentialsPath)) {
            throw new RuntimeException(
                'Firebase service account file was not found.'
            );
        }

        // Read and decode the private service account.
        $credentialsJson = file_get_contents($credentialsPath);

        if ($credentialsJson === false) {
            throw new RuntimeException(
                'Unable to read Firebase service account file.'
            );
        }

        $serviceAccount = json_decode($credentialsJson, true);

        if (
            !is_array($serviceAccount) ||
            empty($serviceAccount['project_id']) ||
            empty($serviceAccount['client_email']) ||
            empty($serviceAccount['private_key'])
        ) {
            throw new RuntimeException(
                'Firebase service account credentials are invalid.'
            );
        }

        // Ensure the service account belongs to the configured project.
        if ($serviceAccount['project_id'] !== $projectId) {
            throw new RuntimeException(
                'Firebase project ID does not match the service account.'
            );
        }

        // Request Google's OAuth 2.0 access token.
        $credentials = new ServiceAccountCredentials(
            ['https://www.googleapis.com/auth/firebase.messaging'],
            $serviceAccount
        );

        $authToken = $credentials->fetchAuthToken();

        if (empty($authToken['access_token'])) {
            throw new RuntimeException(
                'Could not obtain Google access token.'
            );
        }

        // Firebase HTTP v1 endpoint.
        $endpoint = sprintf(
            'https://fcm.googleapis.com/v1/projects/%s/messages:send',
            $projectId
        );

        // FCM data values must be strings.
        $formattedData = [];

        foreach ($data as $key => $value) {
            $formattedData[$key] = is_scalar($value)
                ? (string) $value
                : json_encode($value);
        }

        // Send the notification.
        $response = Http::withToken($authToken['access_token'])
            ->acceptJson()
            ->post($endpoint, [
                'message' => [
                    'token' => $deviceToken,

                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                    ],

                    'data' => $formattedData,
                ],
            ]);

        $response->throw();

        return $response->json();
    }
}
