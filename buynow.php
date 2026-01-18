<?php
require_once 'guard.php';  // Protected page - requires login
require_once 'config.php';
include 'products.php';

$title = 'Buy Now - Aimazon';
$hide_front = true;

// Check if product ID is provided
if (!isset($_GET['product_id'])) {
    header('Location: index.php');
    exit;
}

$product_id = (string) $_GET['product_id'];
$quantity = max(1, intval($_GET['quantity'] ?? 1));

// Find the product in our products array
$product = null;
foreach ($products as $category) {
    foreach ($category as $prod) {
        if ((string)$prod['id'] === $product_id) {
            $product = $prod;
            break 2;
        }
    }
}

if (!$product) {
    header('Location: index.php');
    exit;
}

// Calculate total
$subtotal = floatval($product['price']) * $quantity;
$_SESSION['buy_now'] = [
    'product' => $product,
    'quantity' => $quantity,
    'subtotal' => $subtotal
];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($title); ?></title>
    <link rel="stylesheet" href="aimazon.css">
</head>
<body>
    <?php include 'header.php' ?>
<main class="container" style="padding: 2rem 0; max-width: 1300px; margin: 0 auto;">
    <div class="section-header">
        <h2>Buy Now</h2>
        <div style="display: flex; justify-content: center; width: 100%;">
            <table style="width: 80%; max-width: 1000px; border-collapse: collapse; margin: 2rem auto; background: #fff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
                <thead>
                    <tr style="background-color: #2F4F4F; color: white; font-size: 20px;">
                        <th style="padding: 1.3rem; text-align: center;">Product</th>
                        <th style="padding: 1.3rem; text-align: left;">Price</th>
                        <th style="padding: 1.3rem; text-align: center;">Quantity</th>
                        <th style="padding: 1.3rem; text-align: center;">Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr style="border-bottom: 1px solid #ddd;">
                        <td style="padding: 1.5rem; display: flex; align-items: center; gap: 10px;">
                            <?php if (!empty($product['image'])): ?>
                            <img src="<?php echo htmlspecialchars($product['image']); ?>"
                                alt="<?php echo htmlspecialchars($product['name']); ?>" 
                                style="width: 150px; height: 80px; object-fit: contain; border-radius: 6px; border: 1px solid #ccc;">
                            <?php endif; ?>
                            <span><?php echo htmlspecialchars($product['name']); ?></span>
                        </td>
                        <td style="padding: 1rem; text-align: left;">₱<?php echo number_format($product['price'], 2); ?></td>
                        <td style="padding: 1rem; text-align: center;">
                            <form method="GET" style="display:inline;">
                                <input type="hidden" name="product_id" value="<?php echo htmlspecialchars($product_id); ?>">
                                <input type="number" name="quantity" value="<?php echo $quantity; ?>" min="1" 
                                    style="width: 60px; padding: 0.5rem; border: 1px solid #ddd; border-radius: 4px;"
                                    onchange="this.form.submit()">
                            </form>
                        </td>
                        <td style="padding: 1rem; text-align: center;">₱<?php echo number_format($subtotal, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div style="text-align: center; margin-top: 1rem;">
            <p style="font-size: 1.5rem; font-weight: bold; color: #2F4F4F;">Total: ₱<?php echo number_format($subtotal, 2); ?></p>
            <?php $_SESSION['checkout_total'] = $subtotal; ?>
            <a href="checkout.php?buy_now=1" style="padding: 0.5rem 1rem; background: #2F4F4F; color: white; text-decoration: none; border-radius: 4px;">Proceed to Checkout</a>
        </div>
    </div>
</main>

<?php include 'footer.php'; ?>
</body>
</html>