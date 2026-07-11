<?php
// Static country data (no database)
$countries = [
  1 => [
    "name" => "Japan",
    "capital" => "Tokyo",
    "currency" => "Japanese Yen (¥)",
    "population" => "125 million",
    "budget" => "₹1,50,000 - ₹2,20,000",
    "attractions" => ["Mount Fuji", "Kyoto Temples", "Sushi Culture"],
    "tips" => ["Use Japan Rail Pass", "Carry cash", "Follow bowing etiquette"],
    "map" => "https://www.google.com/maps?q=Tokyo,Japan",
    "city" => "Tokyo"
  ],
  2 => [
    "name" => "France",
    "capital" => "Paris",
    "currency" => "Euro (€)",
    "population" => "67 million",
    "budget" => "₹1,80,000 - ₹2,50,000",
    "attractions" => ["Eiffel Tower", "Louvre Museum", "Seine River"],
    "tips" => ["Learn French basics", "Use Metro", "Avoid pickpockets"],
    "map" => "https://www.google.com/maps?q=Paris,France",
    "city" => "Paris"
  ],
  3 => [
    "name" => "Thailand",
    "capital" => "Bangkok",
    "currency" => "Thai Baht (฿)",
    "population" => "70 million",
    "budget" => "₹80,000 - ₹1,30,000",
    "attractions" => ["Phi Phi Islands", "Grand Palace", "Chiang Mai"],
    "tips" => ["Use Grab app", "Light clothes", "Respect Buddhist temples"],
    "map" => "https://www.google.com/maps?q=Bangkok,Thailand",
    "city" => "Bangkok"
  ],
  4 => [
    "name" => "United Kingdom",
    "capital" => "London",
    "currency" => "Pound Sterling (£)",
    "population" => "67 million",
    "budget" => "₹2,00,000 - ₹2,80,000",
    "attractions" => ["Big Ben", "Buckingham Palace", "West End"],
    "tips" => ["Use Oyster Card", "Umbrella always", "Drive left"],
    "map" => "https://www.google.com/maps?q=London,United+Kingdom",
    "city" => "London"
  ],
  5 => [
    "name" => "Australia",
    "capital" => "Canberra",
    "currency" => "Australian Dollar (A$)",
    "population" => "26 million",
    "budget" => "₹2,00,000 - ₹2,70,000",
    "attractions" => ["Sydney Opera House", "Bondi Beach", "Great Barrier Reef"],
    "tips" => ["Sunscreen", "Drive on left", "Travel insurance"],
    "map" => "https://www.google.com/maps?q=Canberra,Australia",
    "city" => "Canberra"
  ],
  6 => [
    "name" => "Brazil",
    "capital" => "Brasília",
    "currency" => "Brazilian Real (R$)",
    "population" => "215 million",
    "budget" => "₹1,70,000 - ₹2,30,000",
    "attractions" => ["Christ the Redeemer", "Amazon", "Copacabana Beach"],
    "tips" => ["Learn Portuguese basics", "Be cautious", "Try street food"],
    "map" => "https://www.google.com/maps?q=Brasilia,Brazil",
    "city" => "Brasilia"
  ]
];

$id = $_GET['id'] ?? 1;
$data = $countries[$id];

// Get weather for the capital city
$apiKey = "YOUR_API_KEY";
$weather = "Unavailable";
$temp = "";

$weatherURL = "https://api.openweathermap.org/data/2.5/weather?q={$data['city']}&appid=$apiKey&units=metric";
$response = @file_get_contents($weatherURL);
if ($response !== FALSE) {
  $wdata = json_decode($response, true);
  $weather = ucfirst($wdata['weather'][0]['description']);
  $temp = $wdata['main']['temp'] . "°C";
}
?>

<!DOCTYPE html>
<html>
<head>
  <title><?= $data['name'] ?> - World Explorer</title>
  <link rel="stylesheet" href="../css/style.css" />
</head>
<body>
  <header>
    <h1>🌍 <?= $data['name'] ?></h1>
    <p>Explore information about <?= $data['name'] ?></p>
  </header>

  <main class="country-detail">
    <p><strong>Capital:</strong> <?= $data['capital'] ?></p>
    <p><strong>Currency:</strong> <?= $data['currency'] ?></p>
    <p><strong>Population:</strong> <?= $data['population'] ?></p>
    <p><strong>Weather Now:</strong> <?= $weather ?>, <?= $temp ?></p>

    <h2>Top Attractions</h2>
    <ul>
      <?php foreach ($data['attractions'] as $item): ?>
        <li>🌟 <?= $item ?></li>
      <?php endforeach; ?>
    </ul>

    <h2>Travel Tips</h2>
    <ul>
      <?php foreach ($data['tips'] as $item): ?>
        <li>✅ <?= $item ?></li>
      <?php endforeach; ?>
    </ul>

    <h2>Estimated Budget</h2>
    <p>💰 <?= $data['budget'] ?></p>

    <a href="<?= $data['map'] ?>" target="_blank" class="btn">📍 View Exact Location</a>
    <a href="../index.html" class="btn">⬅ Back to Home</a>
  </main>
</body>
</html>
