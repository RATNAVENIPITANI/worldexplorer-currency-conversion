<?php
$apiKey = "83bca3613a9b7244b6259b0a25186f10";
$city = "London";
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
  <title>United Kingdom - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🇬🇧 United Kingdom</h1>
    <p>A realm of royal heritage, literary legends, and timeless traditions steeped in history.</p>
  </header>

  <main class="country-detail">
    <div class="info-box">
      <div class="left-info">
        <p><strong>Capital:</strong> London</p>
        <p><strong>Population:</strong> 67.3 million</p>
        <p><strong>Currency:</strong> British Pound (GBP)</p>
        <p><strong>Exchange Rate:</strong> 1 GBP = ₹106.50 <br><small>Exchange rate updated daily</small></p>
      </div>
      <div class="right-info">
        <p><strong>Current Weather:</strong> <?= ucfirst($weather) ?>, <?= $temp ?></p>
        <div class="card weather-card">
          <h2>🌤️ Current Weather in London</h2>
          <p><strong>Condition:</strong> <?= $weather ?></p>
          <p><strong>Temperature:</strong> <?= $temp ?></p>
        </div>

        <div class="travel-tips">
  <h3>Travel Tips for United Kingdom</h3>
  <ul>
    <li>💬 Always greet with “please” and “thank you” — politeness is valued</li>
    <li>🚶 Walk on the left side of stairs and escalators (stand on right)</li>
    <li>🌧️ Weather changes quickly — carry an umbrella or raincoat</li>
    <li>🚇 Use contactless cards or Oyster cards for public transport</li>
    <li>🍽️ Tipping is optional but 10–15% is common in restaurants</li>
  </ul>
</div>

      </div>
    </div>

    <div class="map-box">
      <p><strong>📍 Location & Navigation:</strong> United Kingdom (London)</p>
      <a href="../maps/uk-map.html" class="btn green" target="_blank">📍 View Exact Location</a>
    </div>

    <div class="section">
      <h2>📸 Top Attractions</h2>
      <div class="attractions-grid">
        <div><img src="../assets/images/big-ben.jpg" alt="Big Ben"><p>Big Ben</p></div>
        <div><img src="../assets/images/buckingham.jpg" alt="Buckingham Palace"><p>Buckingham Palace</p></div>
        <div><img src="../assets/images/tower-bridge.jpg" alt="Tower Bridge"><p>Tower Bridge</p></div>
        <div><img src="../assets/images/stonehenge.jpg" alt="Stonehenge"><p>Stonehenge</p></div>
        <div><img src="../assets/images/edinburgh.jpg" alt="Edinburgh Castle"><p>Edinburgh Castle</p></div>
        <div><img src="../assets/images/oxford.jpg" alt="Oxford University"><p>Oxford University</p></div>

      </div>
    </div>

    <div class="section">
      <h2>Travel Budget (per day in INR)</h2>
      <div class="budget-grid">
        <div class="budget-card blue">
          <h3>🏨 Accommodation</h3>
          <p>$70–250/night</p>
        </div>
        <div class="budget-card green">
          <h3>🍽️ Food & Dining</h3>
          <p>$30–80/day</p>
        </div>
        <div class="budget-card orange">
          <h3>🚗 Transportation</h3>
          <p>$20–50/day</p>
        </div>
      </div>
      <div style="text-align: center; margin-top: 20px;">
        <a href="../index.html" class="btn" style="background-color:#198754;">Start Planning Your Trip</a>
      </div>
    </div>

    <div class="buttons">
      <a href="../index.html" class="btn gray">⬅ Back to Home</a>
      <a href="../maps/uk-map.html" class="btn blue" target="_blank">Explore UK 🌍</a>
    </div>
  </main>

  <footer>
    <p>© 2025 Rupee Explorer | All rights reserved</p>
  </footer>
</body>
</html>
