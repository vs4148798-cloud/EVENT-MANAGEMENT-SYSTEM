<?php include 'db_connect.php'; 
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$r = $conn->query("SELECT * FROM events WHERE id={$id}");
if (!$r || !$r->num_rows) { header('Location: index.php'); exit; }
$event = $r->fetch_assoc();
// count registrations
$cntR = $conn->query("SELECT COUNT(*) as c FROM registrations WHERE event_id={$id}")->fetch_assoc()['c'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo htmlspecialchars($event['title']); ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <div class="d-flex justify-content-between">
    <div>
      <h2><?php echo htmlspecialchars($event['title']); ?></h2>
      <p class="text-muted"><?php echo htmlspecialchars($event['location']); ?></p>
      <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
      <p><strong>When:</strong> <?php echo date('M d, Y h:i A', strtotime($event['start_time'])).' - '.date('M d, Y h:i A', strtotime($event['end_time'])); ?></p>
      <?php if ($event['capacity'] !== null) { ?>
        <p><strong>Capacity:</strong> <?php echo (int)$event['capacity']; ?> — <strong>Registered:</strong> <?php echo (int)$cntR; ?></p>
      <?php } ?>
      <a href="index.php" class="btn btn-link">Back</a>
      <a href="registrations.php?id=<?php echo (int)$event['id']; ?>" class="btn btn-outline-secondary">View Registrations</a>
    </div>
    <div style="min-width:320px;">
      <div class="card">
        <div class="card-body">
          <h5 class="card-title">Register</h5>
          <?php if ($event['capacity'] !== null && $cntR >= (int)$event['capacity']) { ?>
            <div class="alert alert-warning">Event is full.</div>
          <?php } else { ?>
            <form method="POST" action="register_event.php?id=<?php echo (int)$event['id']; ?>">
              <div class="mb-2">
                <label class="form-label small">Name</label>
                <input name="name" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label small">Email</label>
                <input name="email" type="email" class="form-control" required>
              </div>
              <div class="mb-2">
                <label class="form-label small">Phone</label>
                <input name="phone" class="form-control">
              </div>
              <button class="btn btn-primary btn-sm">Register</button>
            </form>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
</div>
</body>
</html>
