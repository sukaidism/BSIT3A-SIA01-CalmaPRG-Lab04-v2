<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

if (!isset($_GET['p_id'])) {
    header('Location: products.php');
    exit;
}

$the_product_id = intval($_GET['p_id']);
$query = "SELECT * FROM products WHERE product_id={$the_product_id} LIMIT 1";
$result = mysqli_query($connection, $query);
if (!$result || mysqli_num_rows($result) == 0) {
    echo "<div class='container'><h1 class='text-center'>Product not found</h1></div>";
    include "includes/footer.php";
    exit;
}

$product = mysqli_fetch_assoc($result);
?>

<!-- Page Content -->
<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header">
                <?php echo htmlspecialchars($product['name']); ?>
                <small><?php echo $product['created_at']; ?></small>
            </h1>

            <p><strong>Price:</strong> <?php echo number_format($product['price'], 2); ?></p>
            <p><strong>Stock:</strong> <?php echo intval($product['stock_quantity']); ?></p>
            <hr>
            <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

        </div>

        <?php include "includes/sidebar.php" ?>
    </div>
    <hr>
    <?php include "includes/footer.php" ?>
</div>
