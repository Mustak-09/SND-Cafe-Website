<?php
include './Admin/backend/connection.php';

if(isset($_POST['contact_submit']))
{
    $fname=$_POST['fname'];
    $lname=$_POST['lname'];
    $email=$_POST['email'];
    $phone_number=$_POST['phone_number'];
    $query=$_POST['enquiry'];

    $sql="Insert into mst_enquiry(first_name,last_name,email,phone_number,query) Values('$fname','$lname','$email','$phone_number', '$query')";
    $result=mysqli_query($con,$sql);
    if($result)
    {
        echo"<script>
        alert('Thank You for Your Submission! We have received your enquiry. Our team will review it and get back to you as soon as possible.')
        window.location.href='index.php'
        </script>";
    }
    else
    {
        echo"Failed to insert";
    }
}
?>