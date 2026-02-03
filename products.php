<?php
include "includes/db.php";
include "includes/header.php";
include "includes/navigation.php";
?>

<!-- Page Content -->
<div class="container">

    <div class="row">

        <!-- Products Column -->
        <div class="col-md-8">
            <h1 class="page-header">
                Products
                <small>Catalog</small>
            </h1>

            <?php
            $query = "SELECT * FROM products WHERE status=1";
            $fetch_data = mysqli_query($connection, $query);

            if (mysqli_num_rows($fetch_data) == 0) {
                echo "<h1 class='text-center'>No products found</h1>";
            } else {
                while ($Row = mysqli_fetch_assoc($fetch_data)) {
                    $product_id = $Row['product_id'];
                    $name = $Row['name'];
                    $price = $Row['price'];
                    $stock = $Row['stock_quantity'];
                    $created_at = $Row['created_at'];
                    $description = substr($Row['description'], 0, 300) . "...";
                    ?>

                    <div class="product-item">
                        <h2>
                            <a href="product_item.php?product_id=<?php echo $product_id; ?>"><?php echo htmlspecialchars($name); ?></a>
                        </h2>
                        <p><strong>Price:</strong> <?php echo number_format($price, 2); ?></p>
                        <p><strong>Stock:</strong> <?php echo intval($stock); ?></p>
                        <p><?php echo $description; ?></p>
                        <a class="btn btn-primary" href="product_item.php?product_id=<?php echo $product_id; ?>">View Product <span class="glyphicon glyphicon-chevron-right"></span></a>
                        <hr>
                    </div>

            <?php
                }
            }
            ?>

        </div>

        <?php include "includes/sidebar.php" ?>

    </div>
    <!-- /.row -->

    <hr>

    <?php include "includes/footer.php" ?>
