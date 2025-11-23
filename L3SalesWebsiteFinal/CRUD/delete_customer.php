<?php require_once '../admin/authorisation.php'; ?>
<?php
// deletes customer by id and shows a feedback message
if (isset($_GET['id'])) {
    $id = $_GET['id']; //keep the id as a number
    include '../admin/connect.php';
    $sql = "DELETE FROM customers WHERE id = $id";
    if (mysqli_query($con, $sql)) {
        session_start();
       $_SESSION['delete'] = "Customer deleted successfully.";
       header("Location: ../content/customers.php");
    }
}
?>