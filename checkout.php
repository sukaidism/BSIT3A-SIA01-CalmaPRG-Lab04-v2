<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";
include "includes/mailer.php";

// Only Subscribers and Admins may checkout
if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], ['Subscriber', 'Admin'])) {
    echo "<div class='container'><h1 class='text-center'>Checkout</h1><p class='text-center text-danger'>You must be signed in as a Subscriber or Admin to checkout. <a href='index.php'>Login</a> or <a href='registration.php'>Register</a>.</p></div>";
    include "includes/footer.php";
    exit;
}

if (!isset($_SESSION['cart']) || !is_array($_SESSION['cart']) || count($_SESSION['cart']) == 0) {
    echo "<div class='container'><h1 class='text-center'>Checkout</h1><p class='text-center'>Your cart is empty.</p></div>";
    include "includes/footer.php";
    exit;
}

$user_id = isset($_SESSION['id']) ? intval($_SESSION['id']) : 0;
if ($user_id === 0) {
    echo "<div class='container'><h1 class='text-center'>Checkout</h1><p class='text-center text-danger'>Unable to determine user account.</p></div>";
    include "includes/footer.php";
    exit;
}

// Handle order confirmation (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_order'])) {
    // Calculate total
    $total = 0.0;
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid = intval($pid);
        $qty = intval($qty);
        if ($qty <= 0) continue;
        $q = "SELECT price FROM products WHERE product_id={$pid} LIMIT 1";
        $res = mysqli_query($connection, $q);
        if (!$res || mysqli_num_rows($res) == 0) continue;
        $row = mysqli_fetch_assoc($res);
        $price = floatval($row['price']);
        $total += $price * $qty;
    }

    // Insert order
    $ins = "INSERT INTO orders (user_id, total_amount, order_date, status) VALUES (" . intval($user_id) . ", " . number_format($total, 2, '.', '') . ", NOW(), 2)";
    if (!mysqli_query($connection, $ins)) {
        die("Order creation failed: " . mysqli_error($connection));
    }
    $order_id = mysqli_insert_id($connection);

    // Insert order items
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid = intval($pid);
        $qty = intval($qty);
        if ($qty <= 0) continue;
        $q = "SELECT price FROM products WHERE product_id={$pid} LIMIT 1";
        $res = mysqli_query($connection, $q);
        if (!$res || mysqli_num_rows($res) == 0) continue;
        $row = mysqli_fetch_assoc($res);
        $price = floatval($row['price']);

        $ins_item = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (" . intval($order_id) . ", " . intval($pid) . ", " . intval($qty) . ", " . number_format($price, 2, '.', '') . ")";
        if (!mysqli_query($connection, $ins_item)) {
            error_log('Failed to insert order item: ' . mysqli_error($connection));
            continue;
        }
    }

    // Fetch user information for email
    $user_query = "SELECT user_firstname, user_lastname, user_email FROM users WHERE user_id={$user_id} LIMIT 1";
    $user_result = mysqli_query($connection, $user_query);
    $user_info = mysqli_fetch_assoc($user_result);
    $customer_name = $user_info['user_firstname'] . ' ' . $user_info['user_lastname'];
    $customer_email = $user_info['user_email'];

    // Prepare cart items for email
    $email_items = [];
    foreach ($_SESSION['cart'] as $pid => $qty) {
        $pid = intval($pid);
        $q = "SELECT name, price FROM products WHERE product_id={$pid} LIMIT 1";
        $res = mysqli_query($connection, $q);
        if (!$res || mysqli_num_rows($res) == 0) continue;
        $row = mysqli_fetch_assoc($res);
        $price = floatval($row['price']);
        $subtotal = $price * intval($qty);
        $email_items[] = [
            'name' => $row['name'],
            'quantity' => intval($qty),
            'price' => $price,
            'subtotal' => $subtotal
        ];
    }

    // Send confirmation email
    sendOrderConfirmationEmail($order_id, $customer_name, $customer_email, $email_items, $total);

    // Clear cart
    $_SESSION['cart'] = [];

    // Redirect to confirmation
    header('Location: order_confirm.php?order_id=' . intval($order_id));
    exit;
}

// Calculate total for display
$total = 0.0;
foreach ($_SESSION['cart'] as $pid => $qty) {
    $pid = intval($pid);
    $qty = intval($qty);
    if ($qty <= 0) continue;
    $q = "SELECT price FROM products WHERE product_id={$pid} LIMIT 1";
    $res = mysqli_query($connection, $q);
    if (!$res || mysqli_num_rows($res) == 0) continue;
    $row = mysqli_fetch_assoc($res);
    $price = floatval($row['price']);
    $total += $price * $qty;
}

// Fetch user information
$user_query = "SELECT user_firstname, user_lastname, user_email FROM users WHERE user_id={$user_id} LIMIT 1";
$user_result = mysqli_query($connection, $user_query);
$user_info = mysqli_fetch_assoc($user_result);
$fullname = htmlspecialchars($user_info['user_firstname'] . ' ' . $user_info['user_lastname']);
$email = htmlspecialchars($user_info['user_email']);

?>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header">Checkout <small>Review and confirm your order</small></h1>

            <h4>Order Summary</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    foreach ($_SESSION['cart'] as $pid => $qty) {
                        $pid = intval($pid);
                        $query = "SELECT name, price FROM products WHERE product_id={$pid} LIMIT 1";
                        $res = mysqli_query($connection, $query);
                        if (!$res || mysqli_num_rows($res) == 0) continue;
                        $row = mysqli_fetch_assoc($res);
                        $name = htmlspecialchars($row['name']);
                        $price = floatval($row['price']);
                        $subtotal = $price * intval($qty);
                        $total += $subtotal;
                        echo "<tr>";
                        echo "<td>{$name}</td>";
                        echo "<td>" . number_format($price, 2) . "</td>";
                        echo "<td>" . intval($qty) . "</td>";
                        echo "<td>" . number_format($subtotal, 2) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-right"><strong>Total</strong></td>
                        <td><strong><?php echo number_format($total, 2); ?></strong></td>
                    </tr>
                </tfoot>
            </table>

            <h4>Customer Information</h4>
            <p><strong>Full Name:</strong> <?php echo $fullname; ?></p>
            <p><strong>Email Address:</strong> <?php echo $email; ?></p>

            <form method="post">
                <div class="form-group">
                    <a href="cart.php" class="btn btn-default">Back to Cart</a>
                    <button type="submit" name="confirm_order" class="btn btn-success">Confirm Order</button>
                </div>
            </form>
        </div>

        <?php include "includes/sidebar.php" ?>
    </div>
</div>

<?php include "includes/footer.php" ?>

