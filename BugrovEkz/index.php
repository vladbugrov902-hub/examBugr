<?php
require 'temp/db.php';
$toys = getAllToys($mysqli);
if (isset($_POST['buy_toy'])) {
    checkAuth();
    $toy_id = (int)$_POST['toy_id'];
    $quantity = (int)$_POST['quantity'];
    $user_id = (int)$_SESSION['user_id'];
    $date = date('Y-m-d');
    
    $mysqli->query("INSERT INTO orders (user_id, toy_id, quantity, order_date) VALUES ($user_id, $toy_id, $quantity, '$date')");
    header("Location: lich_kab.php?success=1");
    exit;
}
require 'header.php';
?>
<h2 class="mb-4 text-center">Каталог новогодних игрушек</h2>
<div class="row">
    <?php foreach ($toys as $toy): ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                <img src="img/<?= $toy['image'] ?>" class="card-img-top toy-img" alt="Игрушка">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?= $toy['title'] ?></h5>
                    <p class="card-text mb-1 text-muted">Производитель: <b><?= $toy['maker'] ?></b></p>
                    <p class="card-text mb-3 text-muted">Материал: <b><?= $toy['material'] ?></b></p>
                    
                    <div class="mt-auto">
                        <h4 class="text-danger mb-3"><?= $toy['price'] ?> ₽</h4>
                        <form method="POST" class="d-flex">
                            <input type="hidden" name="toy_id" value="<?= $toy['toy_id'] ?>">
                            <input type="number" name="quantity" value="1" min="1" class="form-control mr-2" style="width: 75px;">
                            <button type="submit" name="buy_toy" class="btn btn-success btn-block">Заказать</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    <?php endforeach; 
?>
</div>
</div>
</body>
</html>