<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['admin_name'])){
   header('location: login.php');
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
    <!-- <link rel="stylesheet" href="../css/nav.css"> -->
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Appointments</title> 
    <style>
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
    </style>
</head>
<body style="background-color: #f5f5f5;">

<div id="mySidenav" class="sidenav">
  <a href="javascript:void(0)" class="closebtn" onclick="closeNav()">&times;</a>
  <a style="navtext" href="adminWelcome.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Home</a>
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Appointments</a>
  <a style="navtext" href="adminhospital.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Hospitals</a>
  <a style="navtext" href="adminvaccine.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Vaccines</a>
  <a style="navtext" href="adminrequest.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Requests</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>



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
   // $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment JOIN users on tbl_appointment.u_id = users.id");
   $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment;");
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
   <td style="color: blue; font-weight: 600;"><?php echo $row['status']?></td>
  
   <td><a class="c-ubtn" href="adminappupdate.php?id=<?php echo $row['id']?>">Update</a></td>
   <td><a class="c-dbtn" href="adminappdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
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

