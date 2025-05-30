<?php
require_once APPPATH . "/third_party/google_apiclient/vendor/autoload.php";

use Google\Auth\OAuth2;

class Firebase {
    public function sendPushNotification($deviceToken, $title, $body, $imageUrl = "", $data = []) {
        
        // Path to your Firebase service account JSON key
        $serviceAccountPath = __DIR__ . '/landmarklive-7132f-962b6f095ebb.json'; // Change this path
    
        // Your Firebase project ID
        $projectId = 'landmarklive-7132f'; // Replace with your Firebase project ID
    
        // URL for Firebase HTTP v1 API
        $url = "https://fcm.googleapis.com/v1/projects/" . $projectId . "/messages:send";
    

        $oauth = new OAuth2([
            'audience' => 'https://oauth2.googleapis.com/token',
            'issuer' => $serviceAccount->client_email,
            'signingAlgorithm' => 'RS256',
            'signingKey' => $serviceAccount->private_key,
            'scope' => 'https://www.googleapis.com/auth/firebase.messaging',
        ]);

        $authToken = $oauth->fetchAuthToken();
        $accessToken = $authToken['access_token'];

        $payload = [
                'message' => [
                    'token' => $deviceToken,
                    'notification' => [
                        'title' => $title,
                        'body' => $body,
                        'image' => $imageUrl
                    ],
                    'data' => $data, // Optional custom data
                ]
            ];
        
        $headers = array(
            "Authorization: Bearer " . $accessToken,
            "Content-Type: application/json"
        );
    
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        // Execute request
        $response = curl_exec($ch);
        curl_close($ch);

        // Output response
        return $response;
    }
}

?>