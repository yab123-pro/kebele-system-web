
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark px-3">
  <span class="navbar-brand">Kebele System</span>
  <div class="d-flex align-items-center">
    <span class="text-white me-3"><?=$_SESSION['name']?> (<?=$_SESSION['role']?>)</span>
    <a href="logout.php" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>
<div class="container mt-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Dashboard</h2>
    <div><a class="btn btn-outline-primary" href="map.php"><i class="fa fa-map"></i> Map</a></div>
  </div>
  <div class="row g-3">
    <div class="col-md-3">
      <div class="card p-3 shadow text-center">
        <i class="fa fa-users fa-2x text-primary"></i>
        <h5 class="mt-2">Residents</h5>
        <a href="residents/list.php" class="btn btn-sm btn-primary">Manage</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 shadow text-center">
        <i class="fa fa-home fa-2x text-success"></i>
        <h5 class="mt-2">Households</h5>
        <a href="households/list.php" class="btn btn-sm btn-success">Manage</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 shadow text-center">
        <i class="fa fa-file fa-2x text-warning"></i>
        <h5 class="mt-2">Requests</h5>
        <a href="requests/list.php" class="btn btn-sm btn-warning">Manage</a>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card p-3 shadow text-center">
        <i class="fa fa-calendar fa-2x text-info"></i>
        <h5 class="mt-2">Visits</h5>
        <a href="visits/schedule.php" class="btn btn-sm btn-info">Schedule</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
