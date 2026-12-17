
<?php
require_once "config.php";

$cart = $_SESSION['cart'] ?? [];
$error = "";

if (!$cart) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['student_name'] ?? '');
    $class = trim($_POST['student_class'] ?? '');

    if ($name === '' || $class === '') {
        $error = "Моля, попълни всички полета!";
    } else {
        try {
            $pdo->beginTransaction();

            $ids = array_map('intval', array_keys($cart));
            $marks = implode(',', array_fill(0, count($ids), '?'));

            $stmt = $pdo->prepare(
                "SELECT * FROM products WHERE id IN ($marks)"
            );
            $stmt->execute($ids);
            $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (count($products) !== count($cart)) {
                throw new Exception("Невалиден продукт.");
            }

            $total = 0;

            foreach ($products as $product) {
                $total += $product['price'] * $cart[$product['id']];
            }

            $stmt = $pdo->prepare(
                "INSERT INTO orders (student_name, student_class, total)
                 VALUES (?, ?, ?)"
            );
            $stmt->execute([$name, $class, $total]);

            $orderId = $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                "INSERT INTO order_items
                 (order_id, product_id, quantity, price)
                 VALUES (?, ?, ?, ?)"
            );

            foreach ($products as $product) {
                $stmt->execute([
                    $orderId,
                    $product['id'],
                    $cart[$product['id']],
                    $product['price']
                ]);
            }

            $pdo->commit();
            unset($_SESSION['cart']);

            header("Location: checkout.php?success=1");
            exit;

        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            $error = "Възникна грешка при поръчката.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="bg">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Завърши поръчката</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>📝 Направи поръчка</h1>
</header>

<main>

<?php if (isset($_GET['success'])): ?>

    <h2>✅ Поръчката е приета!</h2>
    <p>Благодарим ти! Очакваме те в училищната лавка.</p>
    <a href="index.php" class="cart-button">Начало</a>

<?php else: ?>

    <h2>Данни за поръчката</h2>

    <?php if ($error): ?>
        <p><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" class="product">
        <p>Име и фамилия:</p>
        <input type="text" name="student_name" maxlength="100" required>

        <br><br>

        <p>Клас:</p>
        <input type="text" name="student_class" maxlength="30"
               placeholder="Например 8А" required>

        <br><br>

        <button type="submit">"Потвърди поръчката"</button>
    </form>

<?php endif; ?>

</main>
</body>
</html>
