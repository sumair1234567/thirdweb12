  <?php 
session_start(); 
 include('connect.php');

 $delete = 'delete from sumair_01 where id = "'.$_GET['delid'].'"';
 $deletequery = mysqli_query($connect,$delete);



 if ($deletequery) {
        // Set session message
        $_SESSION['message'] = "✅ You have deleted the entry successfully.";
        // Redirect to fatch.php
        header('Location: fetch.php');
        exit();
    } else {
        echo "Error deleting record: " . mysqli_error($connect);
    }



 

ob_end_flush();
 ?>