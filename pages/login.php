<?php

@include 'config.php';
@include 'verifyemail.php';

session_start();

if (isset($_SESSION['admin_name'])) {
    header("Location: adminWelcome.php");
}

if(isset($_POST['submit'])){
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']);

   $select = " SELECT * FROM user_form WHERE email = '$email' && passwordd = '$pass' ";

   
   $result = mysqli_query($conn, $select);
 
   
      if(mysqli_num_rows($result) > 0){

         $row = mysqli_fetch_array($result);
         // if($result_fetch['ísverified']==1){
   
         if($row['user_type'] == 'Admin'){
   
            $_SESSION['admin_name'] = $row['name'];

            $query="SELECT * FROM `user_form` where email='$email' and isverified=1";

            $result1=mysqli_query($conn,$query);

            if(mysqli_num_rows($result1)>0){
               header('location: adminWelcome.php');
            }
            else
            {
               echo"<script>alert('Email Not Verified')</script>";
            }

           
   
         }elseif($row['user_type'] == 'Parent'){
   
            $_SESSION['parent_name'] = $row['name'];
            $query="SELECT * FROM `user_form` where email='$email' and isverified=1";

            $result1=mysqli_query($conn,$query);

            if(mysqli_num_rows($result1)>0){
               header('location: parentWelcome.php');
            }else
            {
               echo"<script>alert('Email Not Verified')</script>";
            }

   
         }elseif($row['user_type'] == 'Hospital'){
   
            $_SESSION['hospital_name'] = $row['name'];
            $query="SELECT * FROM `user_form` where email='$email' and isverified=1";

            $result1=mysqli_query($conn,$query);

            if(mysqli_num_rows($result1)>0){
               header('location: hospitalWelcome.php');
            }
            else
            {
               echo"<script>alert('Email Not Verified')</script>";
            }

         }
      }
    else{
      $error[] = 'incorrect email or password!';
   }
};

?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Login Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/login.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>login now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="email" name="email" required placeholder="enter your email">
      <input style="margin-bottom: -5px;"type="password" name="password" required placeholder="enter your password">
      <p><a id="forgetpass" style="color: crimson; font-size: 14px;" href="forgetpass.php">forget password?</a></p>
      <a href="../index.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-return" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="submit" value="login" class="form-btn">
      <p>don't have an account? <a href="register.php">register now</a></p>
   </form>

</div>

</body>
</html>