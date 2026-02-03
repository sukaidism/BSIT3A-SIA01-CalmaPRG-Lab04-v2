<?php
if (isset($_POST['create_product'])) {
    $product_name = mysqli_real_escape_string($connection, $_POST['product_name']);
    $product_description = mysqli_real_escape_string($connection, $_POST['product_description']);
    $product_price_raw = isset($_POST['product_price']) ? $_POST['product_price'] : '';
    $product_stock = intval($_POST['product_stock']);
    $product_status = isset($_POST['product_status']) ? intval($_POST['product_status']) : 0; // status: 1 = active, 0 = inactive
    $created_at = date('Y-m-d H:i:s');

    // Added Form Validation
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

        $query = "INSERT INTO products(name, description, price, stock_quantity, status, created_at) ";
        $query .= "VALUES('{$product_name}', '{$product_description}', {$product_price}, {$product_stock}, {$product_status}, '{$created_at}')";
        $create_product_query = mysqli_query($connection, $query);
        if (!$create_product_query) {
            die('Query Failed: ' . mysqli_error($connection));
        }

        $the_product_id = mysqli_insert_id($connection);
        echo "<p class='alert alert-success'>Product added successfully. <a href='../products.php?product_id={$the_product_id}'>View Product</a></p>";
    }
}

?>

<form action="" method="post" enctype="multipart/form-data" autocomplete="off">
    <div class="form-group">
        <label for="product_name">Product Name</label>
        <input type="text" class="form-control" name="product_name" placeholder="Enter product name">
    </div>

    <div class="form-group">
        <label for="product_description">Product Description</label>
        <textarea class="form-control" name="product_description" rows="6" placeholder="Short description of the product"></textarea>
    </div>

    <div class="form-group">
        <label for="product_price">Price</label>
        <input type="text" class="form-control" name="product_price" placeholder="0.00">
    </div>

    <div class="form-group">
        <label for="product_stock">Stock Quantity</label>
        <input type="number" class="form-control" name="product_stock" value="0" placeholder="0">
    </div>

    <div class="form-group">
        <label for="product_status">Status</label>
        <select class="form-control" name="product_status">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>

    <div class="form-group">
        <input type="submit" class="btn btn-primary" name="create_product" value="Create Product">
    </div>
</form>