<?php
include "includes/header.php";
include "includes/navigation.php";
// Handle delete
if (isset($_GET['delete'])) {
    $the_product_id = intval($_GET['delete']);
    $query = "DELETE FROM products WHERE product_id = {$the_product_id}";
    $delete_query = mysqli_query($connection, $query);
    if (!$delete_query) {
        die('Query Failed: ' . mysqli_error($connection));
    }
    header('Location: products.php');
}

?>
<div id="page-wrapper">
    <div class="container-fluid">
        <!-- Page Heading -->
        <div class="row">
            <div class="col-lg-12">
                <h1 class="page-header">
                    Products
                    <small>Manage Products</small>
                </h1>
            </div>
            <div class="col-xs-12">
                <?php
                if (isset($_GET['source'])) {
                    $source = $_GET['source'];
                } else {
                    $source = "";
                }
                switch ($source) {
                    case 'add_product':
                        include "./includes/add_product.php";
                        break;
                    case 'edit_product':
                        // future: include edit product file
                        include "./includes/edit_product.php";
                        break;
                    default:
                        include "./includes/view_all_products.php";
                        break;
                }
                ?>
            </div>
        </div>
    </div>
</div>

<?php include "includes/footer.php" ?>
