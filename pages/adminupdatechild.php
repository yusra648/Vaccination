<?php
@include('config.php');

$selectquery2 = mysqli_query($conn,"select * 
from tbl_child where id = '".$_GET['id']."'");
$row = mysqli_fetch_assoc($selectquery2);
if(isset($_POST['btnupdate']))
{
    $name = $_POST['c-uname'];
    $age = $_POST['c-uage'];
    $gender = $_POST['c-ugender'];
    $date = $_POST['c-ubdate'];
    $bg = $_POST['c-ubg'];
    $weight = $_POST['c-uweight'];
    $id = $_GET['id'];


    $isupdated = mysqli_query($conn,"update 
    tbl_child set name = '$name', age = '$age', gender='$gender', dob='$date', bloodgroup='$bg', weight='$weight' where id ='$id'");
    if($isupdated)
    {
        echo "<script>alert('Data Updated')
        window.location.href='adminWelcome.php';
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
    
    <title>Update Child Record</title> 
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
      <h3>Update Child Details</h3>

      <input style="display: inline-block; width: 45%; margin-right: 15px;" type="text" pattern="[a-zA-Z]{1,50}" name="c-uname" placeholder="Name" value="<?php echo $row['name']?>">
      <input style="display: inline-block; width: 45%;" type="number" placeholder="Age" min="0" name="c-uage" value="<?php echo $row['age']?>" > 
      <select style="display: inline-block; width: 45%; margin-right: 15px;" name="c-ugender" value="<?php echo $row['gender']?>" >
                                <option disabled>Gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Others</option>
      </select>
      <input style="display: inline-block; width: 45%;" type="text" placeholder="Birth Date" name="c-ubdate" onfocus="(this.type='date')" value="<?php echo $row['dob']?>">
      <select style="display: inline-block; width: 45%; margin-right: 15px;" name="c-ubg" value="<?php echo $row['bloodgroup']?>">
                                <option disabled>Group</option>
                                <option>A+ve</option>
                                <option>B+ve</option>
                                <option>O+ve</option>
                                <option>A-ve</option>
                                <option>B-ve</option>
                                <option>O-ve</option>
                            </select>
                            <input style="display: inline-block; width: 45%;" type="number" min="0" name="c-uweight" placeholder="Weight" value="<?php echo $row['weight']?>">

      <a href="parentWelcome.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-Back" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="btnupdate" value="Update" class="form-btn">
   </form>

</div>

</body>
</html>
