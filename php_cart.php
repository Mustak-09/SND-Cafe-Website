<?php
include './Admin/backend/connection.php';
session_start();

if (isset($_SESSION['UID'])) {
  $UID = $_SESSION['UID'];

  if (isset($_POST['submit'])) {
    // $UID=1;
    $PID = $_POST['pname'];
    $productPrice = $_POST['price'];
    $quantity = $_POST['qty'];
    $Total = $productPrice * $quantity;
    $sql1 = "SELECT * FROM mst_order WHERE uid='$UID' AND pid='$PID' AND status=1";
    $result1 = mysqli_query($con, $sql1);
    if (mysqli_num_rows($result1) > 0) {
      echo "<script>
    alert('Product already exists in the cart');
    window.location.href='index.php';
  </script>";
    } else {
      $sql = "INSERT INTO `mst_order`(`uid`, `pid`, `product_price`, `quantity`, `Total`) VALUES ('$UID', '$PID', '$productPrice', '$quantity', '$Total')";
      $result = mysqli_query($con, $sql);
      if ($result) {
        echo "<script>
    alert('Product added to the cart');
    window.location.href='index.php';
  </script>";
      } else {
        echo "<script>
    alert('Failed to add the product to the cart');
    window.location.href='index.php';
  </script>";
      }
    }
  } else if (isset($_POST['submit_combo'])) {
    $COID = $_POST['coid'];
    $productPrice = $_POST['price'];
    $quantity = $_POST['qty'];
    $Total = $productPrice * $quantity;
    $sql1 = "SELECT * FROM mst_order WHERE uid='$UID' AND coid='$COID' AND status=1";
    $result1 = mysqli_query($con, $sql1);
    if (mysqli_num_rows($result1) > 0) {
      echo "<script>
      alert('Combo already exists in the cart');
      window.location.href='index.php';
    </script>";
    } else {
      $sql = "INSERT INTO `mst_order`(`uid`, `coid`, `product_price`, `quantity`, `Total`) VALUES ('$UID', '$COID', '$productPrice', '$quantity', '$Total')";
      $result = mysqli_query($con, $sql);
      if ($result) {
        echo "<script>
      alert('Combo added to the cart');
      window.location.href='index.php';
    </script>";
      } else {
        echo "<script>
      alert('Failed to add the combo to the cart');
      window.location.href='index.php';
    </script>";
      }
    }
  }
} else {
  echo "<script>
          alert('Please login first');
          window.location.href='login.php';
        </script>";
  exit();
}
?>
