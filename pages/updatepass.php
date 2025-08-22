<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Update Password</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/login.css">

</head>
<body>
   <?php
   @include 'config.php';

   if(isset($_GET['email']) && isset($_GET['reset_token'])){
    date_default_timezone_set('Asia/Karachi');
    $date = date("Y-m-d");
    $query = "SELECT * FROM `user_form` WHERE email = '$_GET[email]' AND resettoken = '$_GET[reset_token]' And tokenexpire = '$date'";
    $result = mysqli_query($conn,$query);
    if($result){

        if(mysqli_num_rows($result)==1){
            echo"<div class='form-container'>

            <form method='post'>
               <h3>Update Password</h3>
               <input style='margin-bottom: 5px;' type='password' name='password' required placeholder='enter new password'>
               <input style='display: inline-block; width: 45%;' type='submit' name='update-btn' value='Update' class='form-btn'>
            </form>
         
         </div>";
        } else{
            echo"<script>alert('Invalid or Expired Link')
            window.location.href='login.php';
            </script>";
        }

    } else{
        echo"<script>alert('Server Down! Try Again Later')
            window.location.href='login.php';
            </script>";
    }
}

if(isset($_POST['update-btn'])){
    $pass = md5($_POST['password']);
    $update = "UPDATE `user_form` SET passwordd='$pass',resettoken=NULL,tokenexpire=NULL WHERE email = '$_GET[email]'";
    if(mysqli_query($conn,$update)){
        echo"<script>alert('Password Updated Successfully');
        window.location.href='login.php';
        </script>";
    } else{
        echo"<script>alert('Server Down! Try Again Later')
        window.location.href='updatepass.php';
        </script>";
    }
}

   ?>

</body>
</html>