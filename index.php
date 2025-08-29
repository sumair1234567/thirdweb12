  
 <?php

include('connect.php');
include('header.php');



?>
<!doctype html>
<html lang="en">
    <head>
        <title>Form</title>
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
            <main>
        <?php
               
           if(isset($_POST['addbtn'])){
          
            $name = $_POST['name'];
            $email = $_POST['email'];
            $password = $_POST['password'];
            $number = $_POST['number'];


if($name == "" || $email == "" || $password == "" || $number == "" )
{
    echo "Please fill all the fields";
}
else{
   $InsertQuery = 'Insert into sumair_01(name,email,password,number) values
  ("'.$name.'","'.$email.'","'.$password.'","'.$number.'")';
  $query = mysqli_query($connect,$InsertQuery);
    if($query){
        echo "Form Submited Successfully";    
    }
}
           }
        ?><containerpy-3">
            <form method="POST">
 

                <label for="name">Name:</label>
                <input type="text" name="name" placeholder="Enter Your Name"><br><br>

                 <label for="name">Email:</label>
                <input type="text" name="email" placeholder="Enter Your Email"><br><br>

                 <label for="name">Password:</label>
                <input type="password" name="password" placeholder="Enter Your Password"><br><br>

                 <label for="name">Number:</label>
                <input type="text" name="number" placeholder="Enter Your Number"><br><br>

                <input type="submit" name="addbtn" value="Add">

                
            </form>

        </container>
    </main>
        <footer>
            <!-- place footer here -->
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
