<?php
require 'temp/db.php';
checkAuth();
if ($_SESSION['role'] != 'manager') die("Доступ запрещен!");
if (isset($_POST['add_toy'])) {
    $title = $_POST['title'];
    $maker = $_POST['maker'];
    $material = $_POST['material'];
    $price = (int)$_POST['price'];
    $img_name = 'ball.png';

    if (!empty($_FILES['photo']['name'])) {
        $img_name = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], 'img/' . $img_name);
    }
    $mysqli->query("INSERT INTO toys (title, maker, material, price, image) VALUES ('$title', '$maker', '$material', $price, '$img_name')");
}
if (isset($_POST['edit_toy'])) {
    $id = (int)$_POST['id'];
    $title = $_POST['title'];
    $maker = $_POST['maker'];
    $material = $_POST['material'];
    $price = (int)$_POST['price'];
    $mysqli->query("UPDATE toys SET title='$title', maker='$maker', material='$material', price=$price WHERE toy_id=$id");
}
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];
    $mysqli->query("DELETE FROM toys WHERE toy_id = $id");
    header("Location: manager_panel.php");
    exit;
}
$toys = getAllToys($mysqli);
$from = $_GET['from'] ?? date('Y-m-01');
$to = $_GET['to'] ?? date('Y-m-d');
$sql = "SELECT orders.order_date, users.name AS client, toys.title, orders.quantity, (toys.price * orders.quantity) AS total 
        FROM orders 
        JOIN users ON orders.user_id = users.user_id 
        JOIN toys ON orders.toy_id = toys.toy_id 
        WHERE orders.order_date BETWEEN '$from' AND '$to'";
$report = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
require 'header.php';
?>
<h2 class="mb-4">Панель управления менеджера</h2>
<div class="card p-3 mb-4 shadow-sm">
    <h4>Добавить новую игрушку</h4>
    <form method="POST" enctype="multipart/form-data" class="form-row">
        <div class="col-md-3 mb-2"><input type="text" name="title" class="form-control" placeholder="Название" required></div>
        <div class="col-md-2 mb-2"><input type="text" name="maker" class="form-control" placeholder="Производитель" required></div>
        <div class="col-md-2 mb-2"><input type="text" name="material" class="form-control" placeholder="Материал" required></div>
        <div class="col-md-2 mb-2"><input type="number" name="price" class="form-control" placeholder="Цена" required></div>
        <div class="col-md-2 mb-2"><input type="file" name="photo" class="form-control-file" accept="image/*" required></div>
        <div class="col-md-1 mb-2"><button type="submit" name="add_toy" class="btn btn-success btn-block">+</button></div>
    </form>
</div>
<div class="card p-3 mb-4 shadow-sm">
    <h4>Редактирование товаров</h4>
    <table class="table table-bordered table-sm">
        <thead class="thead-light">
            <tr><th>Название</th><th>Производитель</th><th>Материал</th><th>Цена</th><th>Действия</th></tr>
        </thead>
        <tbody>
            <?php foreach ($toys as $t): ?>
                <tr>
                    <form method="POST">
                        <input type="hidden" name="id" value="<?= $t['toy_id'] ?>">
                        <td><input type="text" name="title" class="form-control form-control-sm" value="<?= $t['title'] ?>"></td>
                        <td><input type="text" name="maker" class="form-control form-control-sm" value="<?= $t['maker'] ?>"></td>
                        <td><input type="text" name="material" class="form-control form-control-sm" value="<?= $t['material'] ?>"></td>
                        <td><input type="number" name="price" class="form-control form-control-sm" value="<?= $t['price'] ?>" style="width:90px;"></td>
                        <td>
                            <button type="submit" name="edit_toy" class="btn btn-primary btn-sm">Сохранить</button>
                            <a href="?del=<?= $t['toy_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Удалить?')">Удалить</a>
                        </td>
                    </form>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<div class="card p-3 shadow-sm">
    <h4>Отчёт о заказах за период</h4>
    <form method="GET" class="form-inline mb-3">
        <label class="mr-2">С:</label>
        <input type="date" name="from" class="form-control mr-3" value="<?= $from ?>">
        <label class="mr-2">По:</label>
        <input type="date" name="to" class="form-control mr-3" value="<?= $to ?>">
        <button type="submit" class="btn btn-info">Сформировать</button>
    </form>
    <table class="table table-bordered table-striped">
        <thead class="thead-light">
            <tr><th>Дата</th><th>Клиент</th><th>Товар</th><th>Кол-во</th><th>Сумма</th></tr>
        </thead>
        <tbody>
            <?php foreach ($report as $row): ?>
                <tr>
                    <td><?= $row['order_date'] ?></td>
                    <td><?= $row['client'] ?></td>
                    <td><?= $row['title'] ?></td>
                    <td><?= $row['quantity'] ?></td>
                    <td><b><?= $row['total'] ?> ₽</b></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
</div>
</body>
</html>