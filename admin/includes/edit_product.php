<?php

if (isset($_POST['update_product'], $_GET['product_id'])) {
    $the_product_id = $_GET['product_id'];

    $product_name = mysqli_real_escape_string($connection, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($connection, $_POST['product_description']);
    $product_price_raw = isset($_POST['product_price']) ? $_POST['product_price'] : '';
    $product_stock = intval($_POST['product_stock']);
    $product_status = isset($_POST['product_status']) ? intval($_POST['product_status']) : 0; // status: 1 = active, 0 = inactive

    // Form Validation
    $errors = [];
    if (empty($product_name)) {
        $errors[] = 'Product name is required.';
    }
    if (empty(trim($product_description))) {
        $errors[] = 'Product description is required.';
    }
    if ($product_price_raw === '' || !is_numeric($product_price_raw)) {
        $errors[] = 'Product price must be a valid number.';
    } else {
        $product_price = floatval($product_price_raw);
        if ($product_price < 0) {
            $errors[] = 'Product price must be zero or positive.';
        }
    }

    if (!empty($errors)) {
        foreach ($errors as $err) {
            echo "<p class='alert alert-danger'>{$err}</p>";
        }
    } else {
        if (!isset($product_price)) {
            $product_price = 0;
        }

        // Update product in database
        $query = "UPDATE products SET ";
        $query .= "name='{$product_name}', ";
        $query .= "description='{$product_description}', ";
        $query .= "price={$product_price}, ";
        $query .= "stock_quantity={$product_stock}, ";
        $query .= "status={$product_status} ";
        $query .= "WHERE product_id={$the_product_id}";
        $update_product_query = mysqli_query($connection, $query);
        if (!$update_product_query) {
            die('Query Failed: ' . mysqli_error($connection));
        }

        $update_product_query = mysqli_query($connection, $query);
        if (!$update_product_query) {
            die("Query Failed: " . mysqli_error($connection));
        }

        echo "<p class='alert alert-success'>Product updated successfully. <a href='../products.php?product_id=$the_product_id'>View Product</a></p>";
    }
}
?>


<?php
if (isset($_GET['product_id'])) {
    $the_product_id = $_GET['product_id'];
    $query = "SELECT * FROM products WHERE product_id=$the_product_id";
    $fetch_data = mysqli_query($connection, $query);
    while ($Row = mysqli_fetch_assoc($fetch_data)) {
        $product_id = $Row['product_id'];
        $product_name = $Row['name'];
        $product_description = $Row['description'];
        $product_price = $Row['price'];
        $product_stock = $Row['stock_quantity'];
        $product_status = $Row['status'];
?>
        <form action="" method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label for="product_name">Product Name</label>
                <input type="text" class="form-control" name="product_name" placeholder="Enter product name" value="<?php echo htmlspecialchars($product_name); ?>">
            </div>

            <div class="form-group">
                <label for="product_description">Product Description</label>
                <textarea class="form-control" name="product_description" rows="6" placeholder="Short description of the product"><?php echo htmlspecialchars($product_description); ?></textarea>
            </div>

            <div class="form-group">
                <label for="product_price">Price</label>
                <input type="text" class="form-control" name="product_price" placeholder="0.00" value="<?php echo htmlspecialchars($product_price); ?>">
            </div>

            <div class="form-group">
                <label for="product_stock">Stock Quantity</label>
                <input type="number" class="form-control" name="product_stock" value="<?php echo htmlspecialchars($product_stock); ?>" placeholder="0">
            </div>

            <div class="form-group">
                <label for="product_status">Status</label>
                <select class="form-control" name="product_status">
                    <option value="1" <?php if ($product_status == 1) echo 'selected'; ?>>Active</option>
                    <option value="0" <?php if ($product_status == 0) echo 'selected'; ?>>Inactive</option>
                </select>
            </div>

            <div class="form-group">
                <input type="submit" class="btn btn-primary" name="update_product" value="Update Product">
            </div>
        </form>
<?php }
}
?>