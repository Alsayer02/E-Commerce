<?php

namespace App\Helper;

use App\Models\User;
use Google\Auth\Credentials\ServiceAccountCredentials;

class NotificationService
{
    static function sendNotification($userId, $header, $body)
    {
        $user = User::find($userId);
        $tokens = $user->tokens;
        $credentialsPath = storage_path('/test-ecf5f-firebase-adminsdk-fbsvc-210d008ed3.json');
        $projectId = env('FIREBASE_PROJECT_ID');
        $credentials = new ServiceAccountCredentials(
            'https://www.googleapis.com/auth/firebase.messaging',
            $credentialsPath
        );

        $authToken = $credentials->fetchAuthToken()['access_token'];


        $headers = [
            "Authorization: Bearer $authToken",
            'Content-Type: application/json'
        ];



        foreach ($tokens as $fcmToken) {

            $data = [
                "message" => [
                    "token" => $fcmToken,
                    "notification" => [
                        'title' => $header,
                        'body' => $body
                    ],
                ]
            ];
            $payload = json_encode($data);

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, "https://fcm.googleapis.com/v1/projects/{$projectId}/messages:send");
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_VERBOSE, true);
            $response = curl_exec($ch);
            $err = curl_error($ch);
            curl_close($ch);
        }
    }
}
