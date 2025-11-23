<?php require_once '../admin/authorisation.php'; ?>
<?php

include '../admin/connect.php'; 
// handle the create new territory
if (isset($_POST['create'])) {
    // clean all the territory fields
    $tName = mysqli_real_escape_string($con, $_POST['territory_name']);
    $tManagerID = mysqli_real_escape_string($con, $_POST['manager_id']);
    // insert the new territory in to the database
    $sql ="INSERT INTO territories (name, manager_id) VALUES ('$tName', '$tManagerID')";
   if(mysqli_query($con, $sql)){
       session_start();
       $_SESSION['create'] = "Territory added successfully.";
       header("Location: ../content/territory.php");
    } else{
        die("Something went wrong");
}
}

// handle the edit territory submissions
if (isset($_POST['edit'])) {
    //clean the posted update data
    $tName = mysqli_real_escape_string($con, $_POST['territory_name']);
    $tManagerID = mysqli_real_escape_string($con, $_POST['manager_id']);
    $id = mysqli_real_escape_string($con, $_POST['id']);
// update the new territory in the database
    $sql ="UPDATE territories SET name='$tName', manager_id='$tManagerID' WHERE id='$id'";
   if(mysqli_query($con, $sql)){
      session_start();
       $_SESSION['edit'] = "Territory updated successfully.";
       header("Location: ../content/territory.php");
    } else{
        die("Something went wrong");
}
}

?>