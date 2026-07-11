<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10"; // Your actual API key
$city = "Bangkok";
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
  <title>Thailand - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇹🇭 Thailand</h1>
    <p>The Land of Smiles – tropical beauty, rich culture, and flavorful food</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> Bangkok</p>
        <p><strong>Population:</strong> 69.8 million</p>
        <p><strong>Currency:</strong> Thai Baht (THB)</p>
        <div class="card weather-card">
          <h2>💱 Exchange Rate</h2>
          <p><strong>1 THB = ₹2.30</strong></p>
          <p><small>Exchange rate updated daily</small></p>
        </div>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
          <h2>🌤️ Current Weather in Bangkok</h2>
          <p><strong>Condition:</strong> <?= $weather ?></p>
          <p><strong>Temperature:</strong> <?= $temp ?></p>
        </div>

        <div class="travel-tips section">
          <h3>🌟 Travel Tips for Thailand</h3>
          <ul>
            <li>🛕 Dress modestly when visiting temples</li>
            <li>🚰 Drink bottled water to stay safe</li>
            <li>🌶️ Try street food – it's delicious and safe</li>
            <li>👑 Respect the royal family – never criticize</li>
          </ul>
        </div>
      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> Thailand (Bangkok)</p>
      <a href="../maps/thailand-map.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/grand-palace.jpg" alt="Grand Palace"><p>Grand Palace</p></div>
        <div><img src="../assets/images/phi-phi.jpg" alt="Phi Phi Islands"><p>Phi Phi Islands</p></div>
        <div><img src="../assets/images/chiang-mai.jpg" alt="Chiang Mai Temples"><p>Chiang Mai Temples</p></div>
        <div><img src="../assets/images/floating-market.jpg" alt="Floating Market"><p>Floating Market</p></div>
        <div><img src="../assets/images/wat-arun.jpg" alt="Wat Arun"><p>Wat Arun</p></div>
         <div><img src="../assets/images/ayutthaya.jpg" alt="Ayutthaya Temples"><p>Ayutthaya Temples</p></div>
      </div>
    </div>

    <div class="section">
      <h2>💰 Travel Budget (per day in INR)</h2>
      <div class="budget-grid">
        <div class="budget-card blue">
          <h3>🏨 Accommodation</h3>
          <p>$ 5– 80/night</p>
        </div>
        <div class="budget-card green">
          <h3>🍲 Food & Dining</h3>
          <p>$5 – 25/day</p>
        </div>
        <div class="budget-card orange">
          <h3>🚕 Transportation</h3>
          <p>$3 – 15/day</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 20px;">
        <a href="../index.html" class="btn" style="background-color:#198754;">Start Planning Your Trip</a>
      </div>
    </div>

    <div class="buttons">
      <a href="../index.html" class="btn gray">⬅ Back to Home</a>
      <a href="../maps/thailand-map.html" class="btn blue" target="_blank">Explore Thailand 🌏</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
