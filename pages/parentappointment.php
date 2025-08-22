<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['parent_name'])){
   header('location: login.php');
}

if(isset($_POST['btninsert']))
{
    $name = $_POST['c-name'];
    $date = $_POST['c-date'];
    $mobile = $_POST['c-mobile'];
    $h_name = $_POST['c-hname'];
    $d_name = $_POST['c-dname'];
    $vaccine = $_POST['c-vname'];

    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);

    $select = " SELECT * FROM tbl_appointment WHERE child_name = '$name' && date_time = '$date' AND parentid='".$r['id']."' ";

    $result = mysqli_query($conn, $select);
 
    if(mysqli_num_rows($result) > 0){
 
       echo "<script>alert('appointment already booked')</script>";
 
    }else{

    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);
    $query = mysqli_query($conn,"INSERT INTO `tbl_appointment`(`parentid`, `child_name`, `date_time`, `mobile`, `hospital_name`, `doctor_name`, `vaccine_name`, `status`) VALUES ('".$r['id']."','$name','$date','$mobile','$h_name','$d_name','$vaccine','Requested')");
    if($query)
    {
        echo "<script>alert('Data Inserted')
        window.location.href='parentappointment.php';
        </script>";
       
    }
    else
    {
        echo "<script>alert('Data Cannot Be Inserted');
        </script>";
    }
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
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Book Appointment</title> 
    <style>
        body{
            background: #f5f5f5;
        }
      .sidenav {
  height: 100%;
  width: 0;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #111;
  overflow-x: hidden;
  transition: 0.5s;
  padding-top: 60px;
}

.sidenav a {
  padding: 8px 8px 8px 32px;
  text-decoration: none;
  font-size: 17px;
  color: #818181;
  display: block;
  transition: 0.3s;
}

.sidenav a:hover {
  color: #fff;
}

.sidenav .closebtn {
  position: absolute;
  top: 0;
  right: 25px;
  font-size: 36px;
  margin-left: 50px;
}

@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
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

</head>
<body style="background: #f5f5f5;">
  
<div id="mySidenav" class="sidenav">

  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <a style="navtext" href="parentWelcome.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Home</a>
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Book Appointments</a>
  <a style="navtext" href="parenttodayapp.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Today's Appointments</a>
  <a style="navtext" href="parentrequest.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Hospital</a>
  <a style="navtext" href="parentrequestv.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Vaccine</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>


<!---form--->
<section class="f-home" style="background: #f5f5f5; margin-top: -100px;">
<div class="container">
        <header>Appointment Booking</header>

        <form method="POST">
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
            <div class="form first">
                <div class="details personal">
                    <span class="title">Appointment Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Child's Name</label>
                            <select required name="c-name">
                                <option selected disabled >Select Child</option>
                                <?php while($row = mysqli_fetch_array($sql)){ ?>
                                    <option> <?php echo $row['name']; ?></option>
                                    }
                                    <?php } ?>
                                ?>
                            </select>    
                        </div>
                        
                        <div class="input-field">
                            <label>Date & Time</label>
                            <input type="datetime-local" placeholder="Enter Time" name="c-date" required>
                        </div>

                        <div class="input-field">
                            <label>Mobile</label>
                            <input type="text" placeholder="Enter Phone Number" pattern="03(?!1234567)(?!1111111)(?!7654321)[0-9]{9}" name="c-mobile" required>
                        </div>

                        <div class="input-field">
                            <label>Hospital Name</label>
                            <select required name="c-hname">
                                <option disabled selected>Select Hospital</option>
                                <?php while($row1 = mysqli_fetch_array($sql1)){ ?>
                                    <option> <?php echo $row1['name']; ?></option>
                                    }
                                    <?php } ?>
                                ?>
                            </select> 
                        </div>

                        <div class="input-field">
                            <label>Vaccine Name</label>
                            <select required name="c-vname">
                                <option disabled selected>Select Vaccine</option>
                                <?php while($row2 = mysqli_fetch_array($sql2)){ ?>
                                    <option> <?php echo $row2['name']; ?></option>
                                    }
                                    <?php } ?>
                                ?>
                            </select> 
                            </div>

                        <div class="input-field">
                            <label>Doctor's Name</label>
                            <input type="text" placeholder="(Optional)" name="c-dname">
                        </div>

                          
                        
                    </div>
                </div>

                        <div>
                          <input class="nextBtn" type="submit" value="Submit" name="btninsert" required>
                        </div>
            </div>
        </form>
    </div>
</section>

 <section>

 <Center><h1 class="t-heading"> <span>"</span> Appointment Details <span>"</span></h1>
<div style="overflow-x:auto;">
<table id="customers">
  <tr>
    <th>ParentId</th>
    <th>Id</th>
    <th>Name</th>
    <th>Date-Time</th>
    <th>Phone</th>
    <th>Hospital</th>
    <th>Doctor</th>
    <th>Vaccine</th>
    <th>Status</th>

    <th>UPDATE</th>
    <th>DELETE</th>
  </tr>

  <tbody>
    <?php
    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);
    // $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment JOIN users on tbl_appointment.u_id = users.id");
    $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment WHERE parentid='".$r['id']."'");
    while($row = mysqli_fetch_assoc($selectquery))
    {
    ?>
    <tr>
    <td><?php echo $row['parentid']?></td>
    <td><?php echo $row['id']?></td>
    <td><?php echo $row['child_name']?></td>
    <td><?php echo $row['date_time']?></td>
    <td><?php echo $row['mobile']?></td>
    <td><?php echo $row['hospital_name']?></td>
    <td style="overflow-y:auto; height: 15px;"><?php echo $row['doctor_name']?></td>
    <td style="overflow-y:auto; height: 15px;"><?php echo $row['vaccine_name']?></td>
    <td style="color: blue; font-weight: 600;" ><?php echo $row['status']?></td>
   
    <td><a class="c-ubtn" href="updateappointment.php?id=<?php echo $row['id']?>">Update</a></td>
    <td><a class="c-dbtn" href="appointmentdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
    </tr>
    <?php
    }
    ?>

</tbody>
  
</table>
</div>
</Center>


</section> 


    <!-- custom js file link  -->
<script>

function openNav() {
  document.getElementById("mySidenav").style.width = "250px";
}

function closeNav() {
  document.getElementById("mySidenav").style.width = "0";
}

$(function(){
  $('#keywords').tablesorter(); 
});

    let menu = document.querySelector('#menu-btn');
let navbar = document.querySelector('.navbar');

menu.onclick = () =>{
    menu.classList.toggle('fa-times');
    navbar.classList.toggle('active');
}

window.onscroll = () =>{
    menu.classList.remove('fa-times');
    navbar.classList.remove('active');
}
</script>

</body>
</html>
