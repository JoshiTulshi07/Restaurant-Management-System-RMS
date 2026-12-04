<?php
/* ------------------------------------------------------------
   File Name   : edit_food.php
   Project     : Restaurant Management System
   Developed By: Aaditya Joshi
   Description : Allows admin to update food details and image.
-------------------------------------------------------------*/

session_start();
if (!isset($_SESSION['aid'])) {
    header("location:admin_index.php");
    exit();
}

include "connect.php";
include "header.php";

// Get ID from URL
$id = $_GET['id'];

// Fetch food details
$sql = mysqli_query($con, "SELECT * FROM menu WHERE id='$id'");
$row = mysqli_fetch_assoc($sql);
?>

<link rel="stylesheet" href="style.css">

<div class="content" style="padding: 40px;">
<h2 style="text-align:center; color:#3b0878;">✏ Edit Food Item</h2>

<form action="" method="post" enctype="multipart/form-data">
<table border="0" align="center" bgcolor="white" width="60%" 
       style="box-shadow: 1px 3px 15px 2px rgba(0,0,0,0.3);" cellpadding="10" cellspacing="15">

    <tr align="center">
        <td>Category</td>
        <td>
            <input type="text" name="cat" value="<?php echo $row['category']; ?>" class="text" required>
        </td>
    </tr>

    <tr align="center">
        <td>Sub Category</td>
        <td>
            <input type="text" name="scat" value="<?php echo $row['sub_cat']; ?>" class="text" required>
        </td>
    </tr>

    <tr align="center">
        <td>Title</td>
        <td>
            <input type="text" name="title" value="<?php echo $row['title']; ?>" class="text" required>
        </td>
    </tr>

    <tr align="center">
        <td>Description</td>
        <td>
            <textarea rows="4" name="detail" cols="40" class="ar" 
                      style="background-color:black; color:white; padding:10px;"><?php echo $row['description']; ?></textarea>
        </td>
    </tr>

    <tr align="center">
        <td>Price (₹)</td>
        <td><input type="number" name="price" value="<?php echo $row['price']; ?>" class="text" required></td>
    </tr>

    <tr align="center">
        <td>Current Image</td>
        <td>
            <img src="<?php echo $row['image']; ?>" width="120" height="120" style="border-radius:10px;">
        </td>
    </tr>

    <tr align="center">
        <td>Upload New Image</td>
        <td><input type="file" name="img" accept="image/*" class="text"></td>
    </tr>

    <tr align="center">
        <td colspan="2"><input type="submit" name="update" value="Update Now" class="btn"></td>
    </tr>

</table>
</form>

<?php
if (isset($_POST['update'])) {
    $cat = mysqli_real_escape_string($con, $_POST['cat']);
    $scat = mysqli_real_escape_string($con, $_POST['scat']);
    $title = mysqli_real_escape_string($con, $_POST['title']);
    $detail = mysqli_real_escape_string($con, $_POST['detail']);
    $price = mysqli_real_escape_string($con, $_POST['price']);

    // Check if new image uploaded
    if (!empty($_FILES['img']['name'])) {
        $targetDir = "mimg/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $imageName = basename($_FILES['img']['name']);
        $targetPath = $targetDir . $imageName;
        move_uploaded_file($_FILES['img']['tmp_name'], $targetPath);

        // Delete old image if exists
        if (file_exists($row['image'])) {
            unlink($row['image']);
        }

        // Update including image
        $q = "UPDATE menu SET 
                category='$cat', 
                sub_cat='$scat', 
                title='$title', 
                description='$detail', 
                price='$price', 
                image='$targetPath' 
              WHERE id='$id'";
    } else {
        // Update without image
        $q = "UPDATE menu SET 
                category='$cat', 
                sub_cat='$scat', 
                title='$title', 
                description='$detail', 
                price='$price'
              WHERE id='$id'";
    }

    mysqli_query($con, $q) or die(mysqli_error($con));

    echo "<script>
        alert('Food Item Updated Successfully!');
        window.location.href='view_food.php';
    </script>";
}
?>

</div>

<?php include "footer.php"; ?>
