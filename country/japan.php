<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10"; // Replace with your actual API key
$city = "Tokyo";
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
  <title>Japan - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇯🇵 Japan</h1>
    <p>Land of the Rising Sun, where ancient traditions meet modern marvels</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> Tokyo</p>
        <p><strong>Population:</strong> 125.8 million</p>
        <p><strong>Currency:</strong> Japanese Yen (JPY)</p>
        <p><strong>Exchange Rate:</strong> 1 JPY = ₹0.67 <br><small>Updated daily</small></p>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
  <h2>🌤️ Current Weather in Tokyo</h2>
  <p><strong>Condition:</strong> <?= $weather ?></p>
  <p><strong>Temperature:</strong> <?= $temp ?></p>
</div>

        <div class="travel-tips">
          <h3>Travel Tips for Japan</h3>
          <ul>
            <li>🧦 Remove shoes in homes/temples</li>
            <li>💳 Many places don’t accept cards</li>
            <li>🚶 Don’t eat/drink while walking</li>
            <li>💬 Learn basic Japanese phrases</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> Japan (Tokyo)</p>
      <a href="../maps/japan-maps.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/fuji.jpg" alt="Mount Fuji"><p>Mount Fuji</p></div>
        <div><img src="../assets/images/tokyo-tower.jpg" alt="Tokyo Tower"><p>Tokyo Tower</p></div>
        <div><img src="../assets/images/kyoto.jpg" alt="Kyoto Temples"><p>Kyoto Temples</p></div>
        <div><img src="../assets/images/osaka.jpg" alt="Osaka Castle"><p>Osaka Castle</p></div>
        <div><img src="../assets/images/hiroshima.jpg" alt="Hiroshima Memorial"><p>Hiroshima Peace Memorial</p></div>
      <div><img src="../assets/images/nara.jpg" alt="Nara Deer Park"><p>Nara Deer Park</p></div>


      </div>
    </div>

  <div class="section">
  <h2>Travel Budget (per day in INR)</h2>
  <div class="budget-grid">
    <div class="budget-card blue">
      <h3>🏨 Accommodation</h3>
      <p>$50–150/night</p>
    </div>
    <div class="budget-card green">
      <h3>🍽️ Food & Dining</h3>
      <p>$20–60/day</p>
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
      <a href="../index.html" class="btn gray">⬅ Back to Home</a>
      <a href="../maps/japan-maps.html" class="btn blue" target="_blank">Explore Japan 🌏</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
