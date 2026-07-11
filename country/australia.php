<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10";
$city = "Canberra";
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
  <title>Australia - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇦🇺 Australia</h1>
    <p>A land of diverse landscapes, from vibrant cities to pristine wilderness and unique wildlife.</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> Canberra</p>
        <p><strong>Population:</strong> 25.7 million</p>
        <p><strong>Currency:</strong> Australian Dollar (AUD)</p>
        <p><strong>Exchange Rate:</strong> 1 AUD = ₹55.20 <br><small>Exchange rate updated daily</small></p>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
          <h2>🌤️ Current Weather in Canberra</h2>
          <p><strong>Condition:</strong> <?= $weather ?></p>
          <p><strong>Temperature:</strong> <?= $temp ?></p>
        </div>

        <div class="travel-tips">
  <h3>Travel Tips for Australia</h3>
  <ul>
    <li>🌞 Wear sunscreen — the sun can be very strong even on cloudy days</li>
    <li>🦘 Respect wildlife — don’t feed or approach wild animals</li>
    <li>🚰 Tap water is safe to drink in most areas</li>
    <li>📵 Tipping is not mandatory but appreciated in restaurants</li>
    <li>🚘 Drive on the left side of the road</li>
  </ul>
</div>

      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> Australia (Canberra)</p>
      <a href="../maps/australia-map.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/sydney.jpg" alt="Sydney Opera House"><p>Sydney Opera House</p></div>
        <div><img src="../assets/images/great-barrier.jpg" alt="Great Barrier Reef"><p>Great Barrier Reef</p></div>
        <div><img src="../assets/images/uluru.jpg" alt="Uluru"><p>Uluru</p></div>
        <div><img src="../assets/images/melbourne.jpg" alt="Melbourne City"><p>Melbourne City</p></div>
        <div><img src="../assets/images/bondi.jpg" alt="Bondi Beach"><p>Bondi Beach</p></div>
        <div><img src="../assets/images/kangaroo-island.jpg" alt="Kangaroo Island"><p>Kangaroo Island</p></div>

      </div>
    </div>

    <div class="section">
      <h2>Travel Budget (per day in INR)</h2>
      <div class="budget-grid">
        <div class="budget-card blue">
          <h3>🏨 Accommodation</h3>
          <p>$50–180/night</p>
        </div>
        <div class="budget-card green">
          <h3>🍽️ Food & Dining</h3>
          <p>$25–65/day</p>
        </div>
        <div class="budget-card orange">
          <h3>🚗 Transportation</h3>
          <p>$15–35/day</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 20px;">
        <a href="../index.html" class="btn" style="background-color:#198754;">Start Planning Your Trip</a>
      </div>
    </div>

    <div class="buttons">
      <a href="../index.html" class="btn gray">⬅ Back to Home</a>
      <a href="../maps/australia-map.html" class="btn blue" target="_blank">Explore Australia 🌏</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
