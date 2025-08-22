<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['parent_name'])){
   header('location: login.php');
}

if(isset($_POST['btninsert']))
{
    $hname = $_POST['h-rname'];
    $hloc = $_POST['h-rloc'];
    $hphone = $_POST['h-rphone'];

    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);

    $query = mysqli_query($conn,"INSERT INTO `tbl_request`(`parentid`, `name`, `location`, `phone`, `status`, `requestedfor`) VALUES ('".$r['id']."','$hname','$hloc','$hphone','Requested','Hospital')");
    if($query)
    {
        echo "<script>alert('Request Sent')
        window.location.href='parentrequest.php';
        </script>";
       
    }
    else
    {
        echo "<script>alert('Data Cannot Be Inserted');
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
    
    <!----======== CSS ======== -->
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="../css/form.css">
    
    <!----===== Boxicons CSS ===== -->
    <link href='https://unpkg.com/boxicons@2.1.2/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.2/css/all.min.css" integrity="sha512-1sCRPdkRXhBV2PBLUdRb4tMg1w2YPf37qatUFeS7zlBy7jJI8Lf4VHwWfZZfpXtYSLy85pkm9GaYVYMfw5BC1A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Hospital Request</title> 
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
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Hospital</a>
  <a style="navtext" href="parentrequestv.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Vaccine</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>


<!---form--->
<section class="f-home" style="background-color: #f5f5f5; margin-top: -130px;">
<div class="container" style="max-width: 700px;">
        <header>Request For Hospital</header>

        <form method="POST" style="min-height: 190px;">
            <div class="form first">
                <div class="details personal">
                    <span class="title">Hospital Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Hospital Name</label>
                            <input type="text" placeholder="Enter Name" pattern="[a-zA-Z]{1,50}" name="h-rname" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Location</label>
                            <input type="text" placeholder="Enter Location" name="h-rloc" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Phone</label>
                            <input type="text" placeholder="(Optional)" name="h-rphone">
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

 <Center><h1 class="t-heading" style="margin-top: -50px;"> <span>"</span> Hospital Details <span>"</span></h1>
<div style="overflow-x:auto;">
<table id="customers">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Location</th>
    <th>Phone</th>
    <th>Status</th>


    <th>UPDATE</th>
    <th>DELETE</th>
  </tr>

  <tbody>
    <?php
    // $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment JOIN users on tbl_appointment.u_id = users.id");
    $selectquery = mysqli_query($conn,"SELECT * FROM tbl_request where requestedfor = 'Hospital'");
    while($row = mysqli_fetch_assoc($selectquery))
    {
    ?>
    <tr>
    <td><?php echo $row['id']?></td>
    <td><?php echo $row['name']?></td>
    <td><?php echo $row['location']?></td>
    <td><?php echo $row['phone']?></td>
    <td style="color: blue; font-weight: 600;"><?php echo $row['status']?></td>

   
    <td><a class="c-ubtn" href="parentrequpdate.php?id=<?php echo $row['id']?>">Update</a></td>
    <td><a class="c-dbtn" href="parentreqdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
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
