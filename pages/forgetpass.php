<?php

@include 'config.php';

session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($email,$reset_token){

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
   $mail->Subject = 'Password Reset Link';
   $mail->Body    = "Here Is Your Reset Link: <br>
                     <a href='http://localhost/hospital/pages/updatepass.php?email=$email&reset_token=$reset_token'>
                     Reset Password
                     </a>";


   $mail->send();
   return true;
} catch (Exception $e) {
   echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
}

if(isset($_POST['send-reset-link'])){
   $query = "SELECT * FROM user_form WHERE email = '$_POST[email]'";
   $result = mysqli_query($conn,$query);

   if($result){

      if(mysqli_num_rows($result)==1){
         $reset_token = bin2hex(random_bytes(16));
         date_default_timezone_set('Asia/Karachi');
         $date = date("Y-m-d");
         $query = "UPDATE `user_form` SET resettoken='$reset_token',tokenexpire='$date' WHERE email = '$_POST[email]'";
         if(mysqli_query($conn,$query) && sendMail($_POST['email'],$reset_token)){
            echo"<script>alert('Reset Link Sent To Email')
            window.location.href='login.php';
            </script>";
         } else{
            echo"<script>alert('Server Down! Try Again Later')
            window.location.href='login.php';
            </script>";
         }

      } else{
         echo"<script>alert('Email Not Found')
         window.location.href='forgetpass.php';
         </script>";
      }

   } else{
      echo"<script>alert('cannot run query')
      window.location.href='login.php';
      </script>";
   }
}



?>

<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>Reset Password</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="../css/login.css">

</head>
<body>
   
<div class="form-container">

   <form action="forgetpass.php" method="post">
      <h3>Reset Password</h3>

      <input type="email" name="email" required placeholder="enter your email">
      <a href="login.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-Login" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="send-reset-link" value="Send Link" class="form-btn">
   </form>

</div>

</body>
</html>