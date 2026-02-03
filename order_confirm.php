<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";

$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id <= 0) {
    echo "<div class='container'><h1 class='text-center'>Order Confirmation</h1><p class='text-center text-danger'>Invalid order id.</p></div>";
    include "includes/footer.php";
    exit;
}

$order_q = "SELECT * FROM orders WHERE order_id={$order_id} LIMIT 1";
$order_res = mysqli_query($connection, $order_q);
if (!$order_res || mysqli_num_rows($order_res) == 0) {
    echo "<div class='container'><h1 class='text-center'>Order Confirmation</h1><p class='text-center text-danger'>Order not found.</p></div>";
    include "includes/footer.php";
    exit;
}
$order = mysqli_fetch_assoc($order_res);

$items_q = "SELECT * FROM order_items WHERE order_id={$order_id}";
$items_res = mysqli_query($connection, $items_q);
?>

<div class="container">
    <div class="row">
        <div class="col-md-8">
            <h1 class="page-header">Order Confirmation <small>Order #<?php echo intval($order['order_id']); ?></small></h1>

            <p class="lead">Thank you — your order has been placed.</p>

            <h4>Order Details</h4>
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $total = 0;
                    while ($item = mysqli_fetch_assoc($items_res)) {
                        $pid = intval($item['product_id']);
                        $pq = "SELECT name FROM products WHERE product_id={$pid} LIMIT 1";
                        $pres = mysqli_query($connection, $pq);
                        $pname = ($pres && mysqli_num_rows($pres) > 0) ? htmlspecialchars(mysqli_fetch_assoc($pres)['name']) : 'Product';
                        $unit = floatval($item['price']);
                        $qty = intval($item['quantity']);
                        $subtotal = $unit * $qty;
                        $total += $subtotal;
                        echo "<tr><td>{$pname}</td><td>" . number_format($unit, 2) . "</td><td>" . intval($qty) . "</td><td>" . number_format($subtotal, 2) . "</td></tr>";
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

            <p>Order created at: <?php echo htmlspecialchars($order['order_date']); ?></p>
            <p><a href="products.php" class="btn btn-primary">Continue Shopping</a></p>
        </div>

        <?php include "includes/sidebar.php" ?>
    </div>
</div>

<?php include "includes/footer.php" ?>
