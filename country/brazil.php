<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10";
$city = "Brasilia";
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
  <title>Brazil - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇧🇷 Brazil</h1>
    <p>A land of rhythm, football, rainforests, and carnival spirit</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> Brasilia</p>
        <p><strong>Population:</strong> 213 million</p>
        <p><strong>Currency:</strong> Brazilian Real (BRL)</p>
        <p><strong>Exchange Rate:</strong> 1 BRL = ₹16.50 <br><small>Exchange rate updated daily</small></p>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
          <h2>☀️ Current Weather in Brasilia</h2>
          <p><strong>Condition:</strong> <?= $weather ?></p>
          <p><strong>Temperature:</strong> <?= $temp ?></p>
        </div>

        <div class="travel-tips">
          <h3>Travel Tips for Brazil</h3>
          <ul>
            <li>🌏 Stay aware of your surroundings in big cities</li>
            <li>✉️ Use insect repellent in Amazon and jungle areas</li>
            <li>🎺 Embrace the local culture and music</li>
            <li>🌲 Be respectful in indigenous areas and nature reserves</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> Brazil (Brasilia)</p>
      <a href="../maps/brazil-map.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/rio.jpg" alt="Rio de Janeiro"><p>Rio de Janeiro</p></div>
        <div><img src="../assets/images/amazon.jpg" alt="Amazon Rainforest"><p>Amazon Rainforest</p></div>
        <div><img src="../assets/images/iguazu.jpg" alt="Iguazu Falls"><p>Iguazu Falls</p></div>
        <div><img src="../assets/images/salvador.jpg" alt="Salvador"><p>Salvador</p></div>
        <div><img src="../assets/images/pantanal.jpg" alt="Pantanal"><p>Pantanal Wetlands</p></div>
        <div><img src="../assets/images/sugarloaf.jpg" alt="Sugarloaf Mountain"><p>Sugarloaf Mountain</p></div>
      </div>
    </div>

    <div class="section">
      <h2>Travel Budget (per day in INR)</h2>
      <div class="budget-grid">
        <div class="budget-card blue">
          <h3>🏨 Accommodation</h3>
          <p>$40–130/night</p>
        </div>
        <div class="budget-card green">
          <h3>🍽️ Food & Dining</h3>
          <p>$15–50/day</p>
        </div>
        <div class="budget-card orange">
          <h3>🚗 Transportation</h3>
          <p>$10–30/day</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 20px;">
        <a href="../index.html" class="btn" style="background-color:#198754;">Start Planning Your Trip</a>
      </div>
    </div>

    <div class="buttons">
      <a href="../index.html" class="btn gray">⬅️ Back to Home</a>
      <a href="../maps/brazil-map.html" class="btn blue" target="_blank">Explore Brazil 🌏</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
