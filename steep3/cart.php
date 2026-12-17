
<?php
require_once "config.php";

if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][(int)$_GET['remove']]);
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$products = [];
$total = 0;

if ($cart) {
    $ids = array_map('intval', array_keys($cart));
    $marks = implode(',', array_fill(0, count($ids), '?'));

    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");
    $stmt->execute($ids);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Моята количка</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>"🛒 Моята количка" </h1>
    <a href="index.php" class="cart-button">"← Към продуктите"</a>
</header>

<main>
<h2>" Избрани продукти" </h2>

<?php if (!$products): ?>
    <p>" Твоята количка е празна!" </p>
<?php else: ?>

    <?php foreach ($products as $product):
        $quantity = (int)$cart[$product['id']];
        $subtotal = $product['price'] * $quantity;
        $total += $subtotal;
    ?>

    <div class="product">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p>" Количество:"  <?= $quantity ?></p>
        <p class="price"><?= number_format($subtotal, 2) ?> лв.</p>

        <a href="cart.php?remove=<?= $product['id'] ?>">
           " ❌ Премахни"
        </a>
    </div>

    <?php endforeach; ?>

    <h2>Общо: <?= number_format($total, 2) ?> лв.</h2>

    <a href="checkout.php" class="cart-button">
       " Продължи към поръчка"
    </a>

<?php endif; ?>
</main>
</body>
</html>
