<?php
include './Admin/backend/connection.php';

if (isset($_POST['save'])) {
    if (is_array($_POST['qty'])) {
        foreach ($_POST['qty'] as $oid => $quantity) {
            if (is_numeric($quantity) && $quantity > 0) {
                // Step 1: Get the product price for the order
                $sql_product = "SELECT product_price FROM mst_order WHERE oid = $oid";
                $result_product = mysqli_query($con, $sql_product);

                if ($result_product && mysqli_num_rows($result_product) == 1) {
                    $row_product = mysqli_fetch_assoc($result_product);
                    $product_price = $row_product['product_price'];

                    // Step 2: Calculate the new total
                    $new_total = $product_price * $quantity;

                    // Step 3: Update the quantity and total in the database
                    $sql_update = "UPDATE mst_order SET quantity = $quantity, Total = $new_total WHERE oid = $oid";
                    $result_update = mysqli_query($con, $sql_update);

                    if ($result_update) {
                        // Update success, show success message
                        $message = "Quantity updated successfully.";
                        echo "<script> window.location.href='my_order.php';</script>";
                    } else {
                        // Database update failed, show error message
                        $message = "Failed to update the quantity for order $oid.";
                    }
                } else {
                    // If product price retrieval fails, show error
                    $message = "Could not retrieve product price for order $oid.";
                }
            } else {
                // If the quantity is invalid, show an error message
                $message = "Invalid quantity for order $oid.";
            }
        }

        // Redirect to my_order.php with the success/error message
        // echo "<script>alert('$message'); window.location.href='my_order.php';</script>";
    } else {
        echo "<script>alert('Invalid quantity data'); window.location.href='my_cart.php';</script>";
    }
}
?>
