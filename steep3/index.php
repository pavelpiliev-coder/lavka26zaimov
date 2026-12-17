
<?php
require_once "config.php";

$categories = ["Всички", "Сандвичи", "Бургери", "Хот-дог", "Напитки", "Десерти"];
$category = $_GET['category'] ?? 'Всички';

if ($category === 'Всички') {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY id");
} else {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE category = ?");
    $stmt->execute([$category]);
}

$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['product_id'] ?? 0);

    $stmt = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $stmt->execute([$id]);

    if ($stmt->fetch()) {
        $_SESSION['cart'][$id] = min(99, ($_SESSION['cart'][$id] ?? 0) + 1);
    }

    header("Location: index.php?category=" . urlencode($category));
    exit;
}

$icons = [
    'Сандвичи' => '🥪',
    'Бургери' => '🍔',
    'Хот-дог' => '🌭',
    'Напитки' => '🥤',
    'Десерти' => '🍫'
];
?>

<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>" Зелена лавка" </title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>" 🌿 Зелена лавка" </h1>
    <p>" Вкусна храна за всеки учебен ден!" </p>
    <a href="cart.php" class="cart-button">
       " 🛒 Количка" (<?= array_sum($_SESSION['cart'] ?? []) ?>)
    </a>
</header>

<nav>
<?php foreach ($categories as $cat): ?>
    <a href="index.php?category=<?= urlencode($cat) ?>">
        <?= htmlspecialchars($cat) ?>
    </a>
<?php endforeach; ?>
</nav>

<main>
    <h2>" Нашите вкусни предложения" </h2>

    <div class="products">

    <?php foreach ($products as $product): ?>
        <div class="product">
            <div class="product-icon">
                <?= $icons[$product['category']] ?? '🍽️' ?>
            </div>

            <h3><?= htmlspecialchars($product['name']) ?></h3>

            <p><?= htmlspecialchars($product['description']) ?></p>

            <div class="price">
                <?= number_format($product['price'], 2) ?> лв.
            </div>

            <form method="POST">
                <input type="hidden" name="product_id"
                       value="<?= $product['id'] ?>">
                <button type="submit">+" Добави в количката" </button>
            </form>
        </div>
    <?php endforeach; ?>

    </div>
</main>

<footer>
    <p>" 🌿 Зелена лавка | 2026" </p>
    <p>" Вкусно, свежо и удобно!" </p>
</footer>

</body>
</html>
