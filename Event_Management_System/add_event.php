<?php include 'db_connect.php'; 
// Insert or update event
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $title = $conn->real_escape_string($_POST['title'] ?? '');
    $description = $conn->real_escape_string($_POST['description'] ?? '');
    $location = $conn->real_escape_string($_POST['location'] ?? '');
    $start_time = $_POST['start_time'] ?? '';
    $end_time = $_POST['end_time'] ?? '';
    $capacity = $_POST['capacity'] !== '' ? (int)$_POST['capacity'] : 'NULL';

    if ($id > 0) {
        $sql = "UPDATE events SET title='$title', description='$description', location='$location', start_time='$start_time', end_time='$end_time', capacity={$capacity} WHERE id={$id}";
    } else {
        $sql = "INSERT INTO events (title, description, location, start_time, end_time, capacity) VALUES ('$title','$description','$location','$start_time','$end_time',{$capacity})";
    }
    if ($conn->query($sql)) {
        header('Location: index.php');
        exit;
    } else {
        $error = $conn->error;
    }
}

// if editing, load event
$editing = false;
$event = null;
if (isset($_GET['id'])) {
    $eid = (int)$_GET['id'];
    $r = $conn->query("SELECT * FROM events WHERE id={$eid}");
    if ($r && $r->num_rows) {
        $event = $r->fetch_assoc();
        $editing = true;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?php echo $editing ? 'Edit Event' : 'Add Event'; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-4">
  <h2><?php echo $editing ? 'Edit Event' : 'Add Event'; ?></h2>
  <?php if (!empty($error)) echo "<div class='alert alert-danger'>".htmlspecialchars($error)."</div>"; ?>
  <form method="POST">
    <?php if ($editing) echo '<input type="hidden" name="id" value="'.(int)$event['id'].'">'; ?>
    <div class="mb-3">
      <label class="form-label">Title</label>
      <input name="title" class="form-control" required value="<?php echo $editing ? htmlspecialchars($event['title']) : ''; ?>">
    </div>
    <div class="mb-3">
      <label class="form-label">Description</label>
      <textarea name="description" class="form-control" rows="4"><?php echo $editing ? htmlspecialchars($event['description']) : ''; ?></textarea>
    </div>
    <div class="mb-3">
      <label class="form-label">Location</label>
      <input name="location" class="form-control" value="<?php echo $editing ? htmlspecialchars($event['location']) : ''; ?>">
    </div>
    <div class="row">
      <div class="col-md-6 mb-3">
        <label class="form-label">Start Time</label>
        <input name="start_time" type="datetime-local" class="form-control" required value="<?php echo $editing ? date('Y-m-d\TH:i', strtotime($event['start_time'])) : ''; ?>">
      </div>
      <div class="col-md-6 mb-3">
        <label class="form-label">End Time</label>
        <input name="end_time" type="datetime-local" class="form-control" required value="<?php echo $editing ? date('Y-m-d\TH:i', strtotime($event['end_time'])) : ''; ?>">
      </div>
    </div>
    <div class="mb-3">
      <label class="form-label">Capacity (optional)</label>
      <input name="capacity" type="number" min="0" class="form-control" value="<?php echo $editing && $event['capacity'] !== null ? (int)$event['capacity'] : ''; ?>">
    </div>
    <button class="btn btn-primary"><?php echo $editing ? 'Update' : 'Add'; ?></button>
    <a class="btn btn-secondary" href="index.php">Cancel</a>
  </form>
</div>
</body>
</html>
