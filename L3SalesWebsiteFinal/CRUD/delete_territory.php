<?php require_once '../admin/authorisation.php'; ?>
<?php
// deletes territory by id 
if (isset($_GET['id'])) {
    $id = $_GET['id']; // keeps the id as a number
    include '../admin/connect.php';
    $sql = "DELETE FROM territories WHERE id = $id";
    if (mysqli_query($con, $sql)) {
        session_start();
       $_SESSION['delete'] = "Territory deleted successfully.";
       header("Location: ../content/territory.php");
    }
}
?>