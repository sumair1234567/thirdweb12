
 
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
    <?php
       if(isset($_POST['addbtn']))
        {
            $username = $_POST['name'];
            $usergender = $_POST['gender'];
            $usercity = $_POST['city'];

            $userprofile = $_FILES['profile_image']['name'];
            $stmpname = $_FILES['profile_image']['tmp_name'];
            $location = 'images/';
            $saveimage = $location.$userprofile;

            if(move_uploaded_file($stmpname,$saveimage))
            {
                $insert = 'insert into studentprofile(name,gender,city,file)values
                ("'.$username.'","'.$usergender.'","'.$usercity.'","'.$saveimage.'")'; 
                $query = mysqli_query($connect,$insert);
                     
         
            }
        } 
      ?>
      <div class="w-50 mx-auto">
        <form method="post" enctype="multipart/form-data">
            <label for="name"></label>
            <input type="text" name="name" placeholder="enter your name" class="form-control">
            <label for="">gender</label>
            <input type="radio" name="gender" value="male">male
            <input type="radio" name="gender" value="female">female
            <select name="city" class="form-control0">
                <option disabled selected>select city</option>
                <option value="karachi">karachi</option>
                <option value="lahore">lahore</option>
                <option value="islamabad">islamabad</option>
                <option value="quetta">quetta</option>
            </select>
            <input type="file" name="profile_image" class= "form_control">
            <button name="addbtn" class= "btn btn_sucess">insert</button>
        </form>
      </div>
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
 