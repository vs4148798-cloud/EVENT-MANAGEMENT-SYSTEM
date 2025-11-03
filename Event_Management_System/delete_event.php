<?php include 'db_connect.php';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id) {
    $conn->query("DELETE FROM events WHERE id={$id}");
}
header('Location: index.php');
exit;
?>
