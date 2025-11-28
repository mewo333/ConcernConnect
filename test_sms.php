<?php
$url = 'https://www.iprogsms.com/api/v1/sms_messages';

$data = [
    'api_token' => '1765df917a2deec4cbb0994bf284558a85fd907a',
    'message' => 'Test SMS from PHP at ' . date('Y-m-d H:i:s'),
    'phone_number' => '639554918057'  // ← CHANGE THIS to your phone number
];

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Content-Type: application/x-www-form-urlencoded'
]);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: " . $httpCode . "\n";
echo "Response: " . $response . "\n\n";

$responseData = json_decode($response, true);
if ($httpCode == 200 && isset($responseData['status']) && $responseData['status'] == 200) {
    echo "✅ SUCCESS! Message ID: " . ($responseData['message_id'] ?? 'N/A') . "\n";
} else {
    echo "❌ FAILED! " . ($responseData['message'] ?? 'Unknown error') . "\n";
}
?>
