<?php
@include('config.php');

session_start();

if(!isset($_SESSION['parent_name'])){
    header('location: login.php');
 }

$selectquery2 = mysqli_query($conn,"select * 
from tbl_appointment where id = '".$_GET['id']."'");
$row = mysqli_fetch_assoc($selectquery2);
if(isset($_POST['btnupdate']))
{
    $name = $_POST['a-cname'];
    $date = $_POST['a-date'];
    $mobile = $_POST['a-mobile'];
    $hname = $_POST['a-hname'];
    $vname = $_POST['a-vname'];
    $dname = $_POST['a-dname'];
    $id = $_GET['id'];


    $isupdated = mysqli_query($conn,"UPDATE `tbl_appointment` SET `child_name`='$name',`date_time`='$date',`mobile`='$mobile',`hospital_name`='$hname',`doctor_name`='$dname',`vaccine_name`='$vname' where id ='$id'");
    if($isupdated)
    {
        echo "<script>alert('Data Updated')
        window.location.href='parentappointment.php';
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

   <?php
              $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
              $selectidconnect = mysqli_query($conn,$selectid);
              $r = mysqli_fetch_array($selectidconnect);

            $query = "SELECT `name` FROM `tbl_child` WHERE parentid='".$r['id']."'";
            $sql = mysqli_query($conn, $query);

            $query1 = "SELECT `name` FROM `user_form` WHERE user_type = 'Hospital'";
            $sql1 = mysqli_query($conn, $query1);

            $query2 = "SELECT `name` FROM `tbl_vaccine`";
            $sql2 = mysqli_query($conn, $query2);
            ?>
      <h3>Update Appointment Details</h3>

      <select style="display: inline-block; width: 45%;  margin-right: 15px;" name="a-cname">
                          
                          <option selected disabled> <?php echo $row['child_name']; ?></option>
                             
                          <?php while($rown = mysqli_fetch_array($sql)){ ?>
                              <option > <?php echo $rown['name']; ?></option>
                              }
                              <?php } ?>
                          ?>
                          </select>
     <input style="display: inline-block; width: 45%;" type="text" onfocus="(this.type='date')" name="a-date" value="<?php echo $row['date_time']; ?>">
     <input style="display: inline-block; width: 45%; margin-right: 15px;" type="text" name="a-mobile" value="<?php echo $row['mobile']; ?>">
     <select style="display: inline-block; width: 45%;" name="a-hname">
                          
                                <option selected disabled> <?php echo $row['hospital_name']; ?></option>
                                   
                                <?php while($row1 = mysqli_fetch_array($sql1)){ ?>
                                    <option > <?php echo $row1['name']; ?></option>
                                    }
                                    <?php } ?>
                                ?>
                                </select>

     <select style="display: inline-block; width: 45%; margin-right: 15px;" name="a-vname">
                          
                                <option selected disabled> <?php echo $row['vaccine_name']; ?></option>
                                   
                                <?php while($row2 = mysqli_fetch_array($sql2)){ ?>
                                    <option > <?php echo $row2['name']; ?></option>
                                    }
                                    <?php } ?>
                                ?>
                                </select>
    <input style="display: inline-block; width: 45%;" type="text" name="a-dname" value="<?php echo $row['doctor_name']; ?>">
    
    
                                
      
     
      <a href="parentappointment.php"><input style="display: inline-block; width: 45%; margin-right: 15px;" type="button" value="<-Back" class="form-btn" id="form-btn2"></a>
      <input style="display: inline-block; width: 45%;" type="submit" name="btnupdate" value="Update" class="form-btn">
   </form>

</div>

</body>
</html>
