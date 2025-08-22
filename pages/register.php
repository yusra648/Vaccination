<?php

@include 'config.php';

session_start();

if (isset($_SESSION['admin_name'])) {
    header("Location: ../index.php");
}

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($email,$v_code){

   require('mailer/PHPMailer.php');
   require('mailer/SMTP.php');
   require('mailer/Exception.php');

   $mail = new PHPMailer(true);

   try {
   
      $mail->isSMTP();                                            //Send using SMTP
      $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
      $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
      $mail->Username   = 'ahproject2109@gmail.com';                     //SMTP username
      $mail->Password   = 'oepwwmpuaygeojya';                               //SMTP password
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
      $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
   
      //Recipients
      $mail->setFrom('ahproject2109@gmail.com', 'Medcare');
      $mail->addAddress($email);     //Add a recipient
   
      //Content
      $mail->isHTML(true);                                  //Set email format to HTML
      $mail->Subject = 'Email Verification';
      $mail->Body    = "<h3>Thanks For Registration!</h3> <br> Here Is Your Verificaion Link: <br>
                        <a href='http://localhost/hospital/pages/verifyemail.php?email=$email&verificationcode=$v_code'>
                        Verify 
                        </a>";
   
   
      $mail->send();
      return true;
   } catch (Exception $e) {
      return false;
   }
}

if(isset($_POST['submit'])){

   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']);
   $cpass = md5($_POST['cpassword']);
   $user_type = $_POST['user_type'];
   $v_code = bin2hex(random_bytes(16));

   $select = " SELECT * FROM user_form WHERE email = '$email' && passwordd = '$pass' ";

   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) > 0){

      $error[] = 'user already exist!';

   }else{

      if($pass != $cpass){
         $error[] = 'password not matched!';
      }else{
         $insert = "INSERT INTO user_form(name, email, passwordd, user_type, verificationcode, isverified) VALUES('$name','$email','$pass','$user_type','$v_code','0')";
         mysqli_query($conn, $insert) && sendMail($_POST['email'],$v_code);
         echo"<script>alert('Registration Successful')
            window.location.href='login.php';
            </script>";
      }
   }

};


?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Registeration Form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/login.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>Register now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="text" name="name" required placeholder="Enter Name" pattern="[a-zA-Z]{1,25}">
      <input type="email" name="email" required placeholder="Enter email">
      <input type="password" name="password" required placeholder="Enter password">
      <input type="password" name="cpassword" required placeholder="Confirm password">
      <select name="user_type">
         <option value="Parent">Parent</option>
         <option value="Hospital">Hospital</option>
      </select>
      <a href="../index.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-return" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="submit" value="register" class="form-btn">
      <p>already have an account? <a href="login.php">login now</a></p>
   </form>

</div>

</body>
</html>