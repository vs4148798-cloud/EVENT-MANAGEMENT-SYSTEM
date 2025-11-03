<?php include 'db_connect.php'; ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Event Management System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
  <div class="container">
    <a class="navbar-brand" href="index.php">EventMS</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Events</a></li>
        <li class="nav-item"><a class="nav-link" href="add_event.php">Add Event</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Upcoming Events</h2>
    <a class="btn btn-success" href="add_event.php">+ Add Event</a>
  </div>

  <?php
  // ensure table exists (in case user imports SQL later, safe-guard)
  $conn->query("CREATE TABLE IF NOT EXISTS events (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT,
    location VARCHAR(150),
    start_time DATETIME NOT NULL,
    end_time DATETIME NOT NULL,
    capacity INT DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
  ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

  $res = $conn->query("SELECT * FROM events ORDER BY start_time ASC");
  if ($res && $res->num_rows > 0) {
      echo '<div class="row">';
      while ($row = $res->fetch_assoc()) {
          $id = (int)$row['id'];
          $title = htmlspecialchars($row['title']);
          $loc = htmlspecialchars($row['location']);
          $desc = htmlspecialchars(substr($row['description'],0,150));
          $start = date('M d, Y h:i A', strtotime($row['start_time']));
          echo "
          <div class='col-md-6 mb-3'>
            <div class='card'>
              <div class='card-body'>
                <h5 class='card-title'>{$title}</h5>
                <h6 class='card-subtitle mb-2 text-muted'>{$loc}</h6>
                <p class='card-text'>{$desc}</p>
                <p class='small text-muted'>{$start}</p>
                <a class='btn btn-primary btn-sm' href='view_event.php?id={$id}'>View</a>
                <a class='btn btn-outline-secondary btn-sm' href='add_event.php?id={$id}'>Edit</a>
                <a class='btn btn-danger btn-sm' href='delete_event.php?id={$id}' onclick="return confirm('Delete event?');">Delete</a>
              </div>
            </div>
          </div>";
      }
      echo '</div>';
  } else {
      echo '<p>No events yet. <a href="add_event.php">Create one</a>.</p>';
  }
  ?>
</div>

</body>
</html>
