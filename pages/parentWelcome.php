<?php

@include 'config.php';

session_start();

if(!isset($_SESSION['parent_name'])){
   header('location: login.php');
}

if(isset($_POST['btninsert']))
{
    $cname = $_POST['c-name'];
    $cage = $_POST['c-age'];
    $cgender = $_POST['c-gender'];
    $cdob = $_POST['c-dob'];
    $cbg = $_POST['c-bg'];
    $cweight = $_POST['c-weight'];

    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);

    $select = " SELECT * FROM tbl_child WHERE name = '$cname' AND parentid='".$r['id']."' ";

    $result = mysqli_query($conn, $select);
 
    if(mysqli_num_rows($result) > 0){
 
       echo "<script>alert('child already registered')</script>";
 
    }else{

    $selectid = "select id from user_form where user_type ='Parent' AND name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);
    $query = mysqli_query($conn,"INSERT INTO tbl_child(`name`, `age`, `gender`, `dob`, `bloodgroup`, `weight`,`parentid`) VALUES ('$cname','$cage','$cgender','$cdob','$cbg','$cweight','".$r['id']."')");
    if($query)
    {
        echo "<script>alert('Data Inserted')
        window.location.href='parentWelcome.php';
        </script>";
       
    }
    else
    {
        echo "<script>alert('Data Cannot Be Inserted');
        </script>";;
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
    
    <title>Add Child</title> 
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
  <a style="navtext" href="#"><i style="color: #16a085" class="fas fa-chevron-right"></i> Home</a>
  <a style="navtext" href="parentappointment.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Book Appointments</a>
  <a style="navtext" href="parenttodayapp.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Today's Appointments</a>
  <a style="navtext" href="parentrequest.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Hospital</a>
  <a style="navtext" href="parentrequestv.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Request Vaccine</a>
  <a style="navtext" href="logout.php"><i style="color: #16a085" class="fas fa-chevron-right"></i> Logout</a>
</div>

<span style="font-size:30px;cursor:pointer; margin: 25px; color: #16a085" onclick="openNav()">&#9776;</span>


<!---form--->
<section class="f-home" style="background: #f5f5f5; margin-top: -100px;">
<div class="container">
        <header>Child Registration</header>

        <form method="POST">
            <div class="form first">
                <div class="details personal">
                    <span class="title">Child Details</span>

                    <div class="fields">
                        <div class="input-field">
                            <label>Child's Name</label>
                            <input type="text" placeholder="Enter Name" name="c-name" pattern="[a-zA-Z]{1,25}" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Age In Years</label>
                            <input type="number" placeholder="Enter Age" min="0" name="c-age" required>
                        </div>
                        
                        <div class="input-field">
                            <label>Gender</label>
                            <select required name="c-gender">
                                <option disabled selected>Select gender</option>
                                <option>Male</option>
                                <option>Female</option>
                                <option>Others</option>
                            </select>
                        </div>

                        <div class="input-field">
                            <label>Date of Birth</label>
                            <input type="date" placeholder="Enter birth date" max="17-09-2022" name="c-dob" required>
                        </div>

     
                        <div class="input-field">
                            <label>Blood Group</label>
                            <select required name="c-bg">
                                <option disabled selected>Select Group</option>
                                <option>A+ve</option>
                                <option>B+ve</option>
                                <option>O+ve</option>
                                <option>A-ve</option>
                                <option>B-ve</option>
                                <option>O-ve</option>
                            </select>
                        </div>

                        <div class="input-field">
                            <label>Weight In Kg</label>
                            <input type="number" placeholder="Enter Weight" min="0" name="c-weight" required>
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

 <Center><h1 class="t-heading"> <span>"</span> Child Details <span>"</span></h1>
<div style="overflow-x:auto;">
<table id="customers">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>AGE</th>
    <th>GENDER</th>
    <th>DoB</th>
    <th>B.GROUP</th>
    <th>WEIGHT</th>

    <th>UPDATE</th>
    <th>DELETE</th>
  </tr>

  <tbody>
    <?php
    $selectid = "select id from user_form where name ='".$_SESSION['parent_name']."'";
    $selectidconnect = mysqli_query($conn,$selectid);
    $r = mysqli_fetch_array($selectidconnect);
    // $selectquery = mysqli_query($conn,"SELECT * FROM tbl_appointment JOIN users on tbl_appointment.u_id = users.id");
    $selectquery = mysqli_query($conn,"SELECT * FROM tbl_child WHERE parentid= '".$r['id']."'");
    while($row = mysqli_fetch_assoc($selectquery))
    {
    ?>
    <tr>
    <td><?php echo $row['id']?></td>
    <td><?php echo $row['name']?></td>
    <td><?php echo $row['age']?></td>
    <td><?php echo $row['gender']?></td>
    <td><?php echo $row['dob']?></td>
    <td><?php echo $row['bloodgroup']?></td>
    <td><?php echo $row['weight']?></td>
   
    <td><a class="c-ubtn" href="updatechild.php?id=<?php echo $row['id']?>">Update</a></td>
    <td><a class="c-dbtn" href="childdelete.php?id=<?php echo $row['id']?>">Delete</a></td>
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
