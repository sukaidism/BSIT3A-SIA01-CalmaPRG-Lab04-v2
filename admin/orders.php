<?php
include "includes/header.php";
include "includes/navigation.php";

// Verify admin access
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'Admin') {
    echo "<div class='container'><h1 class='text-center'>Access Denied</h1></div>";
    include "includes/footer.php";
    exit;
}

?>

<div id="page-wrapper">
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Orders
                    <small>Manage Customer Orders</small>
                </h1>
            </div>
        </div>
        <!-- /.row -->

        <!-- Orders Table -->
        <div class="row">
            <div class="col-xs-12">
                <table class="table table-striped table-bordered table-hover" id="vieworders">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Customer</th>
                            <th>Total Amount</th>
                            <th>Order Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = "SELECT o.order_id, o.user_id, o.total_amount, o.order_date, o.status, u.user_firstname, u.user_lastname 
                                 FROM orders o 
                                 JOIN users u ON o.user_id = u.user_id 
                                 ORDER BY o.order_date DESC";
                        $result = mysqli_query($connection, $query);

                        if ($result && mysqli_num_rows($result) > 0) {
                            while ($order = mysqli_fetch_assoc($result)) {
                                $order_id = intval($order['order_id']);
                                $user_name = htmlspecialchars($order['user_firstname'] . ' ' . $order['user_lastname']);
                                $total = number_format($order['total_amount'], 2);
                                $order_date = date('F j, Y, h:i A', strtotime($order['order_date']));
                                $status_code = intval($order['status']);
                                
                                if ($status_code === 2) {
                                    $status = 'Success';
                                    $status_class = 'label-success';
                                } elseif ($status_code === 1) {
                                    $status = 'Pending';
                                    $status_class = 'label-warning';
                                } else {
                                    $status = 'Failed';
                                    $status_class = 'label-danger';
                                }

                                echo "<tr>";
                                echo "<td>{$order_id}</td>";
                                echo "<td>{$user_name}</td>";
                                echo "<td>₱{$total}</td>";
                                echo "<td>{$order_date}</td>";
                                echo "<td><span class='label {$status_class}'>{$status}</span></td>";
                                echo "<td><a href='view_order.php?order_id={$order_id}' class='btn btn-info btn-xs'>View</a></td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center'>No orders found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
        <!-- /.row -->
    </div>
    <!-- /.container-fluid -->
</div>
<!-- /#page-wrapper -->

<?php include "includes/footer.php" ?>
