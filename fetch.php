 

 <?php

include('connect.php');
include('header.php');



session_start();

if (isset($_SESSION['message'])) {
    echo "<div style='color: green; background-color: #d4edda; padding: 10px; border: 1px solid #c3e6cb; margin-bottom: 15px;'>
        {$_SESSION['message']}
    </div>";

    // Remove message after showing it once
    unset($_SESSION['message']);
}

 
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
        <table class = "table">
            
            <tr>
                <th>id</th>
                <th>name</th>
                <th>email</th>
                <th>password</th>
                <th>number</th>
                <th>action</th>
            </tr>
            <?php
            $select = 'select * from sumair_01' ;
            $query = mysqli_query($connect,$select) ;

            while($r = mysqli_fetch_array($query))
            {
                ?>
                <tr>
                <td><?php echo $r['id'];?></td>
                <td><?php echo $r['name'];?></td>
                <td><?php echo $r['email'];?></td>
                <td><?php echo $r['password'];?></td>
                <td><?php echo $r['number'];?></td>
                <td>
                    <a href="delete.php?delid=<?php echo $r['id']; ?>">delete</a>
                    <a href="update.php?updid=<?php echo $r['id']; ?>">update</a>
                </td>
                </tr>
                <?php           
                }
            ?>
            </table>
        <header>
            <!-- place navbar here -->
        </header>
        <main></main>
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
 