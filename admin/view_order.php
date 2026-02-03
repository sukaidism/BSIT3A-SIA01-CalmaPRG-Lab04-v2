<?php
include "includes/header.php";
include "includes/navigation.php";

// Verify admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    echo "<div class='container'><h1 class='text-center'>Access Denied</h1></div>";
    include "includes/footer.php";
    exit;
}

// Get order ID from query string
$order_id = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;
if ($order_id <= 0) {
    echo "<div class='container'><h1 class='text-center'>Invalid Order</h1></div>";
    include "includes/footer.php";
    exit;
}

// Fetch order details
$order_query = "SELECT o.*, u.user_firstname, u.user_lastname, u.user_email 
                FROM orders o 
                JOIN users u ON o.user_id = u.user_id 
                WHERE o.order_id = {$order_id} 
                LIMIT 1";
$order_result = mysqli_query($connection, $order_query);

if (!$order_result || mysqli_num_rows($order_result) === 0) {
    echo "<div class='container'><h1 class='text-center'>Order Not Found</h1></div>";
    include "includes/footer.php";
    exit;
}

$order = mysqli_fetch_assoc($order_result);
$customer_name = htmlspecialchars($order['user_firstname'] . ' ' . $order['user_lastname']);
$customer_email = htmlspecialchars($order['user_email']);
$total_amount = number_format($order['total_amount'], 2);
$order_date = date('F j, Y, h:i A', strtotime($order['order_date']));

// Fetch order items
$items_query = "SELECT oi.*, p.name 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.product_id 
                WHERE oi.order_id = {$order_id}";
$items_result = mysqli_query($connection, $items_query);

?>

<div id="page-wrapper">
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Order Details
                    <small>Order #<?php echo intval($order['order_id']); ?></small>
                </h1>
            </div>
        </div>

        <!-- Order Information -->
        <div class="row">
            <div class="col-lg-8">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Order Items</h4>
                    </div>
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Quantity</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $total = 0;
                                    if ($items_result && mysqli_num_rows($items_result) > 0) {
                                        while ($item = mysqli_fetch_assoc($items_result)) {
                                            $product_name = htmlspecialchars($item['name']);
                                            $quantity = intval($item['quantity']);
                                            $price = floatval($item['price']);
                                            $subtotal = $price * $quantity;
                                            $total += $subtotal;

                                            echo "<tr>";
                                            echo "<td>{$product_name}</td>";
                                            echo "<td>" . $quantity . "</td>";
                                            echo "<td>" . number_format($price, 2) . "</td>";
                                            echo "<td>" . number_format($subtotal, 2) . "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='4' class='text-center'>No items found</td></tr>";
                                    }
                                    ?>
                                </tbody>
                                <tfoot>
                                    <tr style="font-weight: bold;">
                                        <td colspan="3" class="text-right">Total:</td>
                                        <td><?php echo number_format($total, 2); ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <!-- Customer Information Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Customer Information</h4>
                    </div>
                    <div class="panel-body">
                        <p>
                            <strong>Name:</strong><br>
                            <?php echo $customer_name; ?>
                        </p>
                        <p>
                            <strong>Email:</strong><br>
                            <?php echo $customer_email; ?>
                        </p>
                    </div>
                </div>

                <!-- Order Information Panel -->
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Order Information</h4>
                    </div>
                    <div class="panel-body">
                        <p>
                            <strong>Order Date:</strong><br>
                            <?php echo $order_date; ?>
                        </p>
                        <p>
                            <strong>Total Amount:</strong><br>
                            <span style="font-size: 18px; font-weight: bold; color: #27ae60;"><?php echo $total_amount; ?></span>
                        </p>
                        <p>
                            <strong>Status:</strong><br>
                            <?php
                            $status_code = intval($order['status']);
                            if ($status_code === 2) {
                                $status_label = 'Success';
                                $status_class = 'label-success';
                            } elseif ($status_code === 1) {
                                $status_label = 'Pending';
                                $status_class = 'label-warning';
                            } else {
                                $status_label = 'Failed';
                                $status_class = 'label-danger';
                            }
                            echo "<span class='label {$status_class}'>{$status_label}</span>";
                            ?>
                        </p>
                    </div>
                </div>
                 <a href="orders.php" class="btn btn-default btn-block btn-primary">Back to Orders</a>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php" ?>
