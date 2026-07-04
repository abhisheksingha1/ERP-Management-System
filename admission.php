<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit();
}

if ($_SESSION['usertype'] != 'admin') {
    header("location:login.php");
    exit();
}


$host="localhost";
$user="root";
$password="";
$db="schoolproject";

$data=mysqli_connect($host,$user,$password,$db,3307);

$sql="SELECT * FROM admission";
$result=mysqli_query($data,$sql);

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <?php

    include 'admin_css.php';


    ?>

    

</head>
<body>
    <?php

    include 'admin_sidebar.php';


    ?>
   

    

   
    </header>

    <aside>
       <ul>


       <li>
            <a href="admission.php">Admission</a>

       </li>

       <li>
            <a href="">Add Student</a>

       </li>

       <li>
            <a href="">View Student</a>

       </li>

       <li>
            <a href="">Add Teacher</a>

       </li>

       <li>
            <a href="">View Teacher</a>

       </li>

       <li>
            <a href="">Add Courses</a>

       </li>

       <li>
            <a href="">View Courses</a>

       </li>
       </ul> 
    </aside>

    <div class="content">
        <center>
           
        <h1>Applied For Admission</h1>
         <br></br>

        <table border="1px">
        <tr>
            <th style="padding: 20px; font-size:15px;">Name</th>
            <th style="padding: 20px; font-size:15px;">Email</th>
            <th style="padding: 20px; font-size:15px;">Phone</th>
            <th style="padding: 20px; font-size:15px;">Message</th>
        </tr>


        <?php
        while($info=$result-> fetch_assoc())
        {

        
        ?>
        <tr>
            <td style="padding: 20px;"><?php echo "{$info['name']}"; ?></td>
            <td style="padding: 20px;"><?php echo "{$info['email']}"; ?></td>
            <td style="padding: 20px;"><?php echo "{$info['phone']}"; ?></td>
            <td style="padding: 20px;"><?php echo "{$info['message']}"; ?></td>
        </tr>

        <?php

        }

        ?>
        </table>

    </center>
        
    </div>


</body>
</html>