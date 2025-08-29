  <?php 
include('connect.php');
 ?>
 
 <!doctype html>
 <html lang="en">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta
            name="viewport"
            content="width=device-width, initial-scale=1, shrink-to-fit=no"
        />
 
        <!-- Bootstrap CSS v5.2.1 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN"
            crossorigin="anonymous"
        />
    </head>
 
    <body>

    <h4>update record</h4>
       <?php
        //fatch
        $select = 'select * from sumair_01 where id = "'.$_GET['updid'].'"';
        $query = mysqli_query($connect, $select);
        $queryfetch = mysqli_fetch_array($query);

        if(isset($_POST['updatebtn']))
        {
            $username = $_POST['name'];
            $useremail = $_POST['email'];
            $userpassword = $_POST['password'];
            $usernumber = $_POST['number'];
            
            $userid = $_GET['updid'];
            $update = 'update sumair_01 SET name = "'.$username.'",email ="'.$useremail.'",password ="'.$userpassword.'",number = "'.$usernumber.'" where id = "'.$userid.'"';
            $updatequery = mysqli_query($connect, $update);
             
            if($updatequery)
            {
                header('location:fetch.php');
            }
        }
        ?>

          <form method="POST">
 

                <label for="name">Name:</label>
                <input type="text" name="name" placeholder="Enter Your Name" value="<?php echo $queryfetch['name']?>"><br><br>

                 <label for="name">Email:</label>
                <input type="text" name="email" placeholder="Enter Your Email" value="<?php echo $queryfetch['email']?>"><br><br>

                 <label for="name">Password:</label>
                <input type="password" name="password" placeholder="Enter Your Password" value="<?php echo $queryfetch['password']?>"><br><br>

                 <label for="name">Number:</label>
                <input type="text" name="number" placeholder="Enter Your Number" value="<?php echo $queryfetch['number']?>"><br><br>

                <button name="updatebtn">add</button>

                
            </form>
        </footer>
        <!-- Bootstrap JavaScript Libraries -->
        <script
            src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
            integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r"
            crossorigin="anonymous"
        ></script>
 
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.min.js"
            integrity="sha384-BBtl+eGJRgqQAUMxJ7pMwbEyER4l1g+O15P+16Ep7Q9Q+zqX6gSbd85u4mG4QzX+"
            crossorigin="anonymous"
        ></script>
    </body>
 </html>
 