
<?php
require_once "../config.php";

$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Поръчки - Администрация</title>
<link rel="stylesheet" href="../style.css">
</head>
<body>

<header>
    <h1>📋 Поръчки в лавката</h1>
</header>

<main>
<h2>Всички поръчки</h2>

<?php if (!$orders): ?>
    <p>Все още няма поръчки.</p>
<?php endif; ?>

<?php foreach ($orders as $order): ?>

<div class="product">
    <h3>Поръчка №<?= $order['id'] ?></h3>

    <p>Ученик: <?= htmlspecialchars($order['student_name']) ?></p>
    <p>Клас: <?= htmlspecialchars($order['student_class']) ?></p>
    <p>Дата: <?= htmlspecialchars($order['created_at']) ?></p>

    <h3 class="price">
        <?= number_format($order['total'], 2) ?> лв.
    </h3>

    <?php
    $stmt = $pdo->prepare(
        "SELECT products.name, order_items.quantity
         FROM order_items
         JOIN products ON products.id = order_items.product_id
         WHERE order_items.order_id = ?"
    );

    $stmt->execute([$order['id']]);
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>

    <?php foreach ($items as $item): ?>
        <p>
            <?= htmlspecialchars($item['name']) ?>
            × <?= $item['quantity'] ?>
        </p>
    <?php endforeach; ?>
</div>

<?php endforeach; ?>
</main>
</body>
</html>

