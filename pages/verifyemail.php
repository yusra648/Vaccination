<?php
 
@include 'config.php';


if(isset($_GET['email']) && isset($_GET['verificationcode'])){
    $query = "SELECT * FROM `user_form` WHERE email = '$_GET[email]' AND verificationcode = '$_GET[verificationcode]'";
    $result = mysqli_query($conn,$query);
    if($result){

        if(mysqli_num_rows($result)==1){
            $result_fetch = mysqli_fetch_assoc($result);

            if($result_fetch['isverified']==0){
                $update = "UPDATE `user_form` SET isverified='1' WHERE email='$result_fetch[email]'";

                if(mysqli_query($conn,$update)){
                    echo"<script>alert('Email Verificatoin Successful')
                    window.location.href='login.php';
                    </script>"; 
                } else{
                    echo"<script>alert('Cannot Run Query')
            window.location.href='../index.php';
            </script>";
                }

            } else{
                echo"<script>alert('Email Already Verified')
            window.location.href='login.php';
            </script>";
            }

        }

    } else{
        echo"<script>alert('Cannot Run Query')
            window.location.href='../index.php';
            </script>";
    }
}




?>