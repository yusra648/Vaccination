<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['parent_name'])){
   header('location: login.php');
}

if(isset($_POST['btninsert']))
{
    $vname = $_POST['v-name'];
    $dose = $_POST['v-dose'];
    $purpose = $_POST['v-purpose'];

    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);


    $query = mysqli_query($conn,"INSERT INTO `tbl_request`(`parentid`, `name`, `doses`, `purpose`, `status`, `requestedfor`) VALUES ('".$r['id']."','$vname','$dose','$purpose','Requested','Vaccine')");
    if($query)
    {
        echo "<script>alert('Request Sent')
        window.location.href='parentrequestv.php';
        </script>";
       
    }
    else
    {
        echo mysqli_error($conn);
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
    
    <title>Vaccine Request</title> 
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
  <a style="navtext" href="parentappointment.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Book Appointments</a>
  <a style="navtext" href="parenttodayapp.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Today's Appointments</a>
  <a style="navtext" href="parentrequest.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Hospital</a>
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Vaccine</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>


<!---form--->
<section class="f-home" style="background-color: #f5f5f5; margin-top: -130px;">
<div class="container" style="max-width: 700px;">
        <header>Request For Vaccine</header>

        <form method="POST" style="min-height: 190px;">
            <div class="form first">
                <div class="details personal">
                    <span class="title">Vaccine Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Vaccine Name</label>
                            <input type="text" placeholder="Enter Name" name="v-name" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Recommended dosages</label>
                            <input type="number" min="0" placeholder="Enter Dosages" name="v-dose" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Purpose</label>
                            <input type="text" placeholder="(Optional)" name="v-purpose">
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

 <Center><h1 class="t-heading" style="margin-top: -50px;"> <span>"</span> Vaccine Details <span>"</span></h1>
<div style="overflow-x:auto;">
<table id="customers">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Recommended Dosages</th>
    <th>Purpose</th>
    <th>Status</th>


    <th>UPDATE</th>
    <th>DELETE</th>
  </tr>

  <tbody>
    <?php
    // $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment JOIN users on tbl_appointment.u_id = users.id");
    $selectquery = mysqli_query($conn,"SELECT * FROM tbl_request where requestedfor = 'Vaccine'");
    while($row = mysqli_fetch_assoc($selectquery))
    {
    ?>
    <tr>
    <td><?php echo $row['id']?></td>
    <td><?php echo $row['name']?></td>
    <td><?php echo $row['doses']?></td>
    <td><?php echo $row['purpose']?></td>
    <td style="color: blue; font-weight: 600;"><?php echo $row['status']?></td>

   
    <td><a class="c-ubtn" href="parentvrequpdate.php?id=<?php echo $row['id']?>">Update</a></td>
    <td><a class="c-dbtn" href="parentvreqdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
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
