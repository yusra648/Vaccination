<?php

@include 'config.php';

$id =  $_GET['id']; 
$deletequery = mysqli_query($conn,"delete from user_form where id = '$id'");
    if($deletequery)
    {
        echo "Deleted Successfully";
        session_destroy();

        header('location:adminhospital.php');
    }
    else
    {
        echo "Error in delete query";
        echo mysqli_error($conn);

    }
    ?>