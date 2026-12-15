<?php
require 'temp/db.php';
checkAuth();
$user_id = (int)$_SESSION['user_id'];
$msg = '';
if (isset($_POST['update_profile'])) {
    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $mysqli->query("UPDATE users SET name = '$name', phone = '$phone' WHERE user_id = $user_id");
    $msg = "Данные успешно сохранены!";
}
if (isset($_GET['success'])) {
    $msg = "Спасибо! Ваш заказ оформлен.";
}
$user = getUserById($mysqli, $user_id);
$sql = "SELECT toys.title, toys.price, orders.quantity, orders.order_date 
        FROM orders JOIN toys ON orders.toy_id = toys.toy_id 
        WHERE orders.user_id = $user_id";
$my_orders = $mysqli->query($sql)->fetch_all(MYSQLI_ASSOC);
require 'header.php';
?>
<?php if ($msg): ?><div class="alert alert-success"><?= $msg ?></div><?php endif; ?>
<div class="row">
    <div class="col-md-4 mb-4">
        <div class="card p-3 shadow-sm">
            <h4>Мои данные</h4>
            <form method="POST">
                <div class="form-group">
                    <label>Имя</label>
                    <input type="text" name="name" class="form-control" value="<?= $user['name'] ?>" required>
                </div>
                <div class="form-group">
                    <label>Телефон</label>
                    <input type="text" name="phone" class="form-control" value="<?= $user['phone'] ?>">
                </div>
                <button type="submit" name="update_profile" class="btn btn-primary btn-block">Обновить данные</button>
            </form>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card p-3 shadow-sm">
            <h4>История моих заказов</h4>
            <table class="table table-bordered table-striped mt-2">
                <thead class="thead-light">
                    <tr><th>Товар</th><th>Цена</th><th>Кол-во</th><th>Сумма</th><th>Дата</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($my_orders as $ord): ?>
                        <tr>
                            <td><?= $ord['title'] ?></td>
                            <td><?= $ord['price'] ?> ₽</td>
                            <td><?= $ord['quantity'] ?></td>
                            <td><b><?= $ord['price'] * $ord['quantity'] ?> ₽</b></td>
                            <td><?= $ord['order_date'] ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</div>
</body>
</html>