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
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Requests</title> 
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
  <a style="navtext" href="parentWelcome.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Home</a>
  <a style="navtext" href="adminappointment.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Appointments</a>
  <a style="navtext" href="adminhospital.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Hospitals</a>
  <a style="navtext" href="adminvaccine.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Vaccines</a>
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Requests</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>



 <section style="margin-top: 50px;">

 <Center><h1 class="t-heading"> <span>"</span> Requests <span>"</span></h1>
<div style="overflow-x:auto;">
<table id="customers">
  <tr>
    <th>ParentId</th>
    <th>ID</th>
    <th>Name</th>
    <th>Doses</th>
    <th>Purpose</th>
    <th>Location</th>
    <th>Phone</th>
    <th>Requested For</th>
    <th>Status</th>

    <th>UPDATE</th>
    <th>DELETE</th>

  </tr>

  <tbody>
    <?php
    //  $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    //  $selectidconnect = mysqli_query($conn,$selectid);
    //  $r = mysqli_fetch_array($selectidconnect);
   
    $selectquery = mysqli_query($conn,"SELECT * FROM tbl_request");
    while($row = mysqli_fetch_assoc($selectquery))
    {
    ?>
    <tr>
    <td><?php echo $row['parentid']?></td>
    <td><?php echo $row['id']?></td>
    <td><?php echo $row['name']?></td>
    <td><?php echo $row['doses']?></td>
    <td><?php echo $row['purpose']?></td>
    <td><?php echo $row['location']?></td>
    <td><?php echo $row['phone']?></td>
    <td><?php echo $row['requestedfor']?></td>
    <td style="color: blue; font-weight: 600;"><?php echo $row['status']?></td>

    <td><a class="c-ubtn" href="adminupdaterequest.php?id=<?php echo $row['id']?>">Update</a></td>
    <td><a class="c-dbtn" href="adminrequestdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
   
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

