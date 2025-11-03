<?php include 'db_connect.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$evt = $conn->query("SELECT title FROM events WHERE id={$id}")->fetch_assoc();
if (!$evt) { header('Location: index.php'); exit; }
$res = $conn->query("SELECT * FROM registrations WHERE event_id={$id} ORDER BY registered_at DESC");
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Registrations</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2>Registrations for <?php echo htmlspecialchars($evt['title']); ?></h2>
  <a href="view_event.php?id=<?php echo $id; ?>" class="btn btn-secondary mb-3">Back</a>
  <table class="table table-striped">
    <thead><tr><th>#</th><th>Name</th><th>Email</th><th>Phone</th><th>When</th></tr></thead>
    <tbody>
    <?php
    $i=1;
    if ($res && $res->num_rows) {
        while ($r = $res->fetch_assoc()) {
            echo '<tr>';
            echo '<td>'.$i.'</td>';
            echo '<td>'.htmlspecialchars($r['attendee_name']).'</td>';
            echo '<td>'.htmlspecialchars($r['attendee_email']).'</td>';
            echo '<td>'.htmlspecialchars($r['phone']).'</td>';
            echo '<td>'.htmlspecialchars($r['registered_at']).'</td>';
            echo '</tr>';
            $i++;
        }
    } else {
        echo '<tr><td colspan="5">No registrations yet.</td></tr>';
    }
    ?>
    </tbody>
  </table>
</div>
</body>
</html>
