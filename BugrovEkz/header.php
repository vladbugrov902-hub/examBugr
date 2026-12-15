<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Магазин ёлочных игрушек</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .toy-img { height: 220px; object-fit: contain; padding: 10px; background: #fff; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-4 shadow-sm">
    <div class="container">
        <a class="navbar-brand font-weight-bold" href="index.php">Ёлочные игрушки</a>
        <div class="navbar-nav ml-auto">
            <?php
            if (isset($_SESSION['user_id'])) {
                echo '<a class="nav-link text-white" href="lich_kab.php">Личный кабинет</a>';
                if ($_SESSION['role'] == 'manager') {
                    echo '<a class="nav-link text-warning font-weight-bold" href="manager_panel.php">Панель менеджера</a>';
                }
                echo '<a class="nav-link text-white" href="logout.php">Выход</a>';
            } else {
                echo '<a class="nav-link text-white" href="login.php">Вход</a>';
                echo '<a class="nav-link text-white" href="register.php">Регистрация</a>';
            }
            ?>
        </div>
    </div>
</nav>
<div class="container pb-5">