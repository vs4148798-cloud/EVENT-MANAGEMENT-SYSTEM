<?php include 'db_connect.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$name = $conn->real_escape_string($_POST['name'] ?? '');
$email = $conn->real_escape_string($_POST['email'] ?? '');
$phone = $conn->real_escape_string($_POST['phone'] ?? '');

if (!$name || !$email) {
    header('Location: view_event.php?id='.$id);
    exit;
}

// check capacity
$ev = $conn->query("SELECT capacity FROM events WHERE id={$id}")->fetch_assoc();
if ($ev) {
    $capacity = $ev['capacity'];
    if ($capacity !== null) {
        $cnt = $conn->query("SELECT COUNT(*) as c FROM registrations WHERE event_id={$id}")->fetch_assoc()['c'];
        if ($cnt >= (int)$capacity) {
            header('Location: view_event.php?id='.$id);
            exit;
        }
    }
}

$sql = "INSERT INTO registrations (event_id, attendee_name, attendee_email, phone) VALUES ({$id}, '$name', '$email', '$phone')";
$conn->query($sql);
header('Location: view_event.php?id='.$id);
exit;
?>
