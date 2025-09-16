<?php
require 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit; }
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Map</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>#map{height:85vh;}</style>
</head>
<body>
<nav class="navbar navbar-light bg-light px-3">
  <a class="navbar-brand" href="dashboard.php">← Dashboard</a>
  <div><a href="logout.php" class="btn btn-danger btn-sm">Logout</a></div>
</nav>
<div id="map"></div>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
  var map = L.map('map').setView([9.03, 38.74], 13);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
  // Fetch household markers via simple AJAX to a PHP endpoint (not implemented in skeleton)
  // Example markers:
  L.marker([9.03, 38.74]).addTo(map).bindPopup("Household 1");
  L.marker([9.035, 38.745]).addTo(map).bindPopup("Household 2");
</script>
</body>
</html>
