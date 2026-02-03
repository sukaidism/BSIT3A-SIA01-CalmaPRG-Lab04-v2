<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

// Only Subscribers and Admins may use the cart
$is_allowed = (isset($_SESSION['role']) && in_array($_SESSION['role'], ['Subscriber', 'Admin']));

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$messages = [];
// Remove item
if (isset($_GET['remove'])) {
    $remove_id = intval($_GET['remove']);
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
        $messages[] = "Item removed from cart.";
        header('Location: cart.php');
        exit;
    }
}

// Update quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    if (isset($_POST['quantities']) && is_array($_POST['quantities'])) {
        foreach ($_POST['quantities'] as $pid => $q) {
            $pid = intval($pid);
            $q = intval($q);
            if ($q <= 0) {
                unset($_SESSION['cart'][$pid]);
            } else {
                // optional: check stock
                $_SESSION['cart'][$pid] = $q;
            }
        }
        $messages[] = "Cart updated.";
    }
}

?>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header">Your Cart <small>Review items</small></h1>

            <?php foreach ($messages as $m) { echo "<p class='alert alert-success'>{$m}</p>"; } ?>

            <?php if (!$is_allowed) { ?>
                <div class="well text-center" style="margin-top:20px;">
                    <h3>Cart</h3>
                    <p class="text-danger">You must be signed in as a Subscriber or Admin to view and manage the cart.</p>
                    <p>
                        <a href="index.php" class="btn btn-primary">Login</a>
                        <a href="registration.php" class="btn btn-default">Register</a>
                    </p>
                </div>
            <?php } elseif (count($_SESSION['cart']) === 0) { ?>
                <div class="well text-center" style="margin-top:20px;">
                    <h3>Your cart is empty</h3>
                    <p><a href="products.php" class="btn btn-primary">Browse Products</a></p>
                </div>
            <?php } else { ?>
            <form method="post">
                <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php
                $total = 0;
                foreach ($_SESSION['cart'] as $pid => $qty) {
                    $pid = intval($pid);
                    $query = "SELECT * FROM products WHERE product_id={$pid} LIMIT 1";
                    $res = mysqli_query($connection, $query);
                    if (!$res || mysqli_num_rows($res) == 0) continue;
                    $row = mysqli_fetch_assoc($res);
                    $name = htmlspecialchars($row['name']);
                    $price = floatval($row['price']);
                    $subtotal = $price * intval($qty);
                    $total += $subtotal;
                    echo "<tr>";
                    echo "<td>{$name}</td>";
                    echo "<td>" . number_format($price,2) . "</td>";
                    echo "<td><input type='number' name='quantities[{$pid}]' value='" . intval($qty) . "' min='0' class='form-control' style='width:100px;'></td>";
                    echo "<td>" . number_format($subtotal,2) . "</td>";
                    echo "<td><a href='cart.php?remove={$pid}' class='btn btn-sm btn-danger' onclick=\"return confirm('Remove this item?')\">Remove</a></td>";
                    echo "</tr>";
                }
                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td colspan="2"><strong><?php echo number_format($total,2); ?></strong></td>
                </tr>
            </tfoot>
                </table>

                <div class="form-group">
                    <input type="submit" name="update_cart" class="btn btn-primary" value="Update Cart">
                    <a href="products.php" class="btn btn-default">Continue Shopping</a>
                    <a href="checkout.php" class="btn btn-success">Proceed to Checkout</a>
                </div>
            </form>
            <?php } ?>
        </div>

        <?php include "includes/sidebar.php" ?>
    </div>
    <?php include "includes/footer.php" ?>

</div>
