<?php
@include('config.php');

session_start();

if(!isset($_SESSION['admin_name'])){
    header('location: login.php');
 }

$selectquery2 = mysqli_query($conn,"select * 
from user_form where id = '".$_GET['id']."'");
$row = mysqli_fetch_assoc($selectquery2);
if(isset($_POST['btnupdate']))
{

    $name = $_POST['a-hname'];
    $email = $_POST['a-hemail'];
    $pass = md5($_POST['a-hpass']);
    $id = $_GET['id'];


    $isupdated = mysqli_query($conn,"UPDATE `user_form` SET `name`='$name', `email`='$email', `passwordd`='$pass' where id ='$id'");
    if($isupdated)
    {
        echo "<script>alert('Data Updated')
        window.location.href='adminhospital.php';
        </script>";
    }
    else{
        echo "Data Cannot Be Updated";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
    <link rel="stylesheet" href="../css/login.css">
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Update Hospital</title> 
</head>
<style>
    .container header::before{
    content: "";
    position: absolute;
    left: 0;
    bottom: -2px;
    height: 3px;
    width: 27px;
    border-radius: 8px;
    background-color: #16a085;
}
</style>
<body style="background-color: #f5f5f5;">


   
<div class="form-container">

   <form action="" method="post">

      <h3>Update Hospital Details</h3>

     <input style="display: inline-block; width: 45%; margin-right: 15px;" type="text" readonly value="<?php echo $row['id']; ?>">
     <input style="display: inline-block; width: 45%;" type="text" name="a-hname" pattern="[a-zA-Z]{1,50}" value="<?php echo $row['name']; ?>">
     <input style="display: inline-block; width: 45%; margin-right: 15px;" type="text" name="a-hemail" value="<?php echo $row['email']; ?>">
     <input style="display: inline-block; width: 45%;" type="text" name="a-hpass" placeholder="password">

                           
      
     
      <a href="adminhospital.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-Back" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="btnupdate" value="Update" class="form-btn">
   </form>

</div>

</body>
</html>
