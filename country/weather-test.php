<?php
$apiKey = " 55a8946d95144e21ba1164003251007"; // 🔁 Replace with your actual API key
$city = "Tokyo"; // You can change this to any city
$apiURL = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

// Initialize cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiURL);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);

$response = curl_exec($ch);
$curlError = curl_error($ch);
curl_close($ch);

// Handle the response
if ($response !== false) {
    $data = json_decode($response, true);

    if (isset($data['weather'][0]['description']) && isset($data['main']['temp'])) {
        $weather = ucfirst($data['weather'][0]['description']);
        $temp = $data['main']['temp'] . "°C";
        echo "<h2>🌤️ Weather in $city</h2>";
        echo "<p><strong>Condition:</strong> $weather</p>";
        echo "<p><strong>Temperature:</strong> $temp</p>";
    } else {
        echo "<p style='color:red;'>❌ API Error: " . ($data['message'] ?? "Unknown error") . "</p>";
    }
} else {
    echo "<p style='color:red;'>❌ cURL Error: $curlError</p>";
}
?>
