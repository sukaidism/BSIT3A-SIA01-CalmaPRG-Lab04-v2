<?php
// Delete single product handled here
if (isset($_GET["delete"])) {
    $product_id = intval($_GET['delete']);
    $query = "DELETE FROM products WHERE product_id=$product_id";
    $delete_query = mysqli_query($connection, $query);
    header("Location: products.php");
    if (!$delete_query) {
        die("Query Failed: " . mysqli_error($connection));
    }
}

if (isset($_POST["apply"])) {
    if (isset($_POST["checkBoxArray"])) {
        foreach ($_POST["checkBoxArray"] as $checkBoxValue) {
            $bulk_option = $_POST['bulk_option'];
            switch ($bulk_option) {
                case 'Active':
                    $query = "UPDATE products SET status=1 WHERE product_id=$checkBoxValue";
                    $update_product = mysqli_query($connection, $query);
                    echo "<p class='alert alert-success'>Product activated successfully.</p>";
                    if (!$update_product) {
                        die("Query Failed: " . mysqli_error($connection));
                    }
                    break;
                case 'Inactive':
                    $query = "UPDATE products SET status=0 WHERE product_id=$checkBoxValue";
                    $update_product = mysqli_query($connection, $query);
                    echo "<p class='alert alert-success'>Product inactivated successfully.</p>";
                    if (!$update_product) {
                        die("Query Failed: " . mysqli_error($connection));
                    }
                    break;
                case 'Delete':
                    $query = "DELETE FROM products WHERE product_id=$checkBoxValue";
                    $update_product = mysqli_query($connection, $query);
                    echo "<p class='alert alert-success'>Product deleted successfully.</p>";
                    if (!$update_product) {
                        die("Query Failed: " . mysqli_error($connection));
                    }
                    break;
                default:
                    echo "<p class='alert alert-danger'>Please select an option.</p>";
                    break;
            }
        }
    } else {
        echo "<p class='alert alert-danger'>Please select product(s).</p>";
    }
}

?>

<form action="" method="POST">
    <table class="table table-bordered table-hover" id="viewposts">
        <div class="row">
            <div class="col-sm-4">
                <select class="form-control" name="bulk_option">
                    <option value="">Select Options</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                    <option value="Delete">Delete</option>
                </select>
            </div>
            <div class="form-group col-xs-4">
                <input type="submit" class="btn btn-success" name="apply" value="Apply">
                <a class="btn btn-primary" href="products.php?source=add_product">Add New</a>
            </div>
        </div>
        <thead>
            <tr>
                <th><input type='checkbox' id='selectAllBoxes' onclick="selectAll(this)"></th>
                <th>ID</th>
                <th>Name</th>
                <th>Price</th>
                <th>Stock</th>
                <th>Status</th>
                <th>Created At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query = "SELECT * FROM products";
            $fetch_products_data = mysqli_query($connection, $query);
            while ($Row = mysqli_fetch_assoc($fetch_products_data)) {
                $the_product_id = $Row['product_id'];
                echo "<tr>"; ?>
                <td><input type='checkbox' name='checkBoxArray[]' value='<?php echo $the_product_id ?>'></td>
            <?php
                echo "<td>{$Row['product_id']}</td>
                <td>{$Row['name']}</td>
                <td>{$Row['price']}</td>
                <td>{$Row['stock_quantity']}</td>
                <td>" . ($Row['status'] == 1 ? 'Active' : 'Inactive') . "</td>
                <td>{$Row['created_at']}</td>";
                ?>
                <td class="text-nowrap">
                    <a class="btn btn-xs btn-danger" onClick="return confirm('Are you sure you want to delete this product?');" href="products.php?delete=<?php echo $the_product_id; ?>">
                        <i class="fa fa-trash"></i> Delete
                    </a>
                    <a class="btn btn-xs btn-primary" href="products.php?source=edit_product&product_id=<?php echo $the_product_id; ?>">
                        <i class="fa fa-pencil"></i> Edit
                    </a>
                </td>
            </tr>
            <?php
            }
            ?>
        </tbody>
    </table>
</form>
