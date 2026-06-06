<?php
include './Admin/backend/connection.php';
if(isset($_SESSION['UID']))
{
    $UID = $_SESSION['UID'];



if (isset($_POST['editaddress']))
{
    $newAddress=$_POST['new_address'];
    $sql="select * from mst_user where uid=$UID";
    $result=mysqli_query($con,$sql);
    if(mysqli_num_rows($result)==1)
    {
        $sql1="update mst_user set uaddress=$newAddress";
        $result1=mysqli_query($con,$sql1);
        if($result1)
        {
            echo '<div class="alert alert-success alerttrash alert-dismissable">
            <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
            Record <a class="alert-link" href="save_address.php">Updated successfully</a>.
            </div>';


        }
       
    }


}
}
?>