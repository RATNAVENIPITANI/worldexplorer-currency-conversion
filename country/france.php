<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10"; // Your API key
$city = "Paris";
$apiURL = "https://api.openweathermap.org/data/2.5/weather?q=$city&appid=$apiKey&units=metric";

$weather = "Unavailable";
$temp = "";

$response = @file_get_contents($apiURL);
if ($response !== FALSE) {
  $data = json_decode($response, true);
  if (isset($data['weather'][0]['description']) && isset($data['main']['temp'])) {
    $weather = ucfirst($data['weather'][0]['description']);
    $temp = $data['main']['temp'] . "°C";
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>France - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇫🇷 France</h1>
    <p>The epitome of elegance, culture, and cuisine</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> Paris</p>
        <p><strong>Population:</strong> 67.4 million</p>
        <p><strong>Currency:</strong> Euro (EUR)</p>
        <p><strong>Exchange Rate:</strong> 1 EUR = ₹89.50 <br><small>Exchange rate updated daily</small></p>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
        
          <h2>🌤️ Current Weather in Paris</h2>
          <p><strong>Condition:</strong> <?= $weather ?></p>
          <p><strong>Temperature:</strong> <?= $temp ?></p>
        </div>

        <div class="travel-tips section">
          <h3>Travel Tips for France</h3>
          <ul>
            <li>👋 Greet shopkeepers when entering stores</li>
            <li>👗 Dress elegantly, especially in Paris</li>
            <li>🍷 Try local wines and cheeses</li>
            <li>💬 Learn basic French phrases</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> France (Paris)</p>
      <a href="../maps/france-map.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/eiffel.jpg" alt="Eiffel Tower"><p>Eiffel Tower</p></div>
        <div><img src="../assets/images/louvre.jpg" alt="Louvre Museum"><p>Louvre Museum</p></div>
        <div><img src="../assets/images/notredame.jpg" alt="Notre-Dame"><p>Notre-Dame</p></div>
        <div><img src="../assets/images/versailles.jpg" alt="Versailles"><p>Versailles</p></div>
        <div><img src="../assets/images/frenchriviera.jpg" alt="French Riviera"><p>French Riviera</p></div>
        <div><img src="../assets/images/montmartre.jpg" alt="Montmartre"><p>Montmartre</p></div>
      </div>
    </div>

    <div class="section">
      <h2>💰 Travel Budget (per day in INR)</h2>
      <div class="budget-grid">
        <div class="budget-card blue">
          <h3>🏨 Accommodation</h3>
          <p>$60–200/night</p>
        </div>
        <div class="budget-card green">
          <h3>🍽️ Food & Dining</h3>
          <p>$25–70/day</p>
        </div>
        <div class="budget-card orange">
          <h3>🚗 Transportation</h3>
          <p>$15–40/day</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 20px;">
        <a href="../index.html" class="btn" style="background-color:#198754;">Start Planning Your Trip</a>
      </div>
    </div>

    <div class="buttons">
      <a href="../index.html" class="btn gray">⬅ Back to Home</a>
      <a href="../maps/france-map.html" class="btn blue" target="_blank">Explore France 🌍</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
