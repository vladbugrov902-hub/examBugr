<?php
session_start();
$mysqli = new mysqli("localhost", "root", "", "internet_elk");
$mysqli->set_charset("utf8mb4");
function checkAuth() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit;
    }
}
function getAllToys($mysqli) {
    $res = $mysqli->query("SELECT * FROM toys ORDER BY toy_id DESC");
    return $res->fetch_all(MYSQLI_ASSOC);
}
function getUserById($mysqli, $id) {
    $id = (int)$id;
    $res = $mysqli->query("SELECT * FROM users WHERE user_id = $id");
    return $res->fetch_assoc();
}
?>
