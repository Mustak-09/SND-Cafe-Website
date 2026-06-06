<?php

if(isset($_SESSION['UID']))
{
    $UID = $_SESSION['UID'];
}


$sql="select * from mst_user where uid='$UID'";
$result=mysqli_query($con,$sql);
if($row=mysqli_fetch_array($result))
{
    $Name=$row['uname'];

$Email=$row['uemail'];
}
?>
<div class="profile-name">
    <h5 class="user-name"><?php echo $Name?></h5>
    <h6><?php echo $Email?></h6>
</div>

<ul class="profile-list">
        <li <?php
if( isset($pid))
{
    echo 'class="active"';
}
?>>
            <i class="ri-user-3-line"></i>
            <a href="profile.php">Change Profile</a>
        </li>

        <li

        <?php
        if( isset($ord))
{
    echo 'class="active"';
}
?>
>
            <i class="ri-shopping-bag-3-line"></i>
            <a href="my_order.php">My Order</a>
        </li>
        <li 
<?php
if( isset($sadd))
{
    echo 'class="active"';
}
?>
        >
            <i class="ri-map-pin-line"></i>
            <a href="save_address.php">Saved Address</a>
        </li>               
        <li>
            <i class="ri-logout-box-r-line"></i>
            <a href="logout.php">Log Out</a>
        </li>
</ul>