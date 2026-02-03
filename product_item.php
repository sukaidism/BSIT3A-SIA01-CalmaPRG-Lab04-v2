<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

$param = 'product_id';
if (!isset($_GET[$param])) {
    header('Location: products.php');
    exit;
}

$the_product_id = intval($_GET[$param]);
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

            <?php
            // Only Subscribers and Admins may add items to cart
            $can_add_to_cart = (isset($_SESSION['role']) && in_array($_SESSION['role'], ['Subscriber', 'Admin']));

            // Handle add to cart
            if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_to_cart'])) {
                if (!$can_add_to_cart) {
                    echo "<p class='alert alert-danger'>You must be signed in as a Subscriber to add items to the cart. <a href='registration.php'>Register</a> or <a href='index.php'>Login</a>.</p>";
                } else {
                    $qty = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
                    if ($qty < 1) {
                        echo "<p class='alert alert-danger'>Quantity must be at least 1.</p>";
                    } elseif ($qty > intval($product['stock_quantity'])) {
                        echo "<p class='alert alert-danger'>Requested quantity exceeds stock.</p>";
                    } else {
                        if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
                            $_SESSION['cart'] = [];
                        }
                        if (!isset($_SESSION['cart'][$the_product_id])) {
                            $_SESSION['cart'][$the_product_id] = 0;
                        }
                        $_SESSION['cart'][$the_product_id] += $qty;
                        echo "<p class='alert alert-success'>Added {$qty} item(s) to cart.</p>";
                    }
                }
            }

            if ($can_add_to_cart) {
            ?>

            <form method="post" class="form-inline">
                <div class="form-group">
                    <label for="quantity">Quantity</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="<?php echo intval($product['stock_quantity']); ?>" style="width:100px;margin-left:8px;margin-right:12px;">
                </div>
                <button type="submit" name="add_to_cart" class="btn btn-success">Add to Cart</button>
            </form>

            <?php } else { ?>
                <p class="text-muted">Please <a href="index.php">login</a> or <a href="registration.php">register</a> as a Subscriber to add this product to your cart.</p>
            <?php } ?>

        </div>

        <?php include "includes/sidebar.php" ?>
    </div>
    <hr>
    <?php include "includes/footer.php" ?>
</div>
