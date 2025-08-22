<?php
@include('config.php');

session_start();

if(!isset($_SESSION['hospital_name'])){
    header('location: login.php');
 }

$selectquery2 = mysqli_query($conn,"select * 
from tbl_appointment where id = '".$_GET['id']."'");
$row = mysqli_fetch_assoc($selectquery2);
if(isset($_POST['btnupdate']))
{

    $date = $_POST['a-date'];
    $status = $_POST['a-status'];
    $id = $_GET['id'];


    $isupdated = mysqli_query($conn,"UPDATE `tbl_appointment` SET `date_time`='$date', `status`='$status' where id ='$id'");
    if($isupdated)
    {
        echo "<script>alert('Data Updated')
        window.location.href='hospitalWelcome.php';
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
    
    <title>Update Appointment</title> 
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

      <h3>Update Appointment Details</h3>

     <input style="display: inline-block; width: 45%;" type="text" onfocus="(this.type='date')" name="a-date" value="<?php echo $row['date_time']; ?>">

     <select style="display: inline-block; width: 45%; margin-right: 15px;" name="a-status">
                          
                                <option selected disabled> <?php echo $row['status']; ?></option>
                                   
                                <option>In Progress</option>
                                <option>Vaccinated</option>
                                </select>
                           
      
     
      <a href="hospitalWelcome.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-Back" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="btnupdate" value="Update" class="form-btn">
   </form>

</div>

</body>
</html>
