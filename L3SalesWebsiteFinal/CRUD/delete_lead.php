<?php require_once '../admin/authorisation.php'; ?>
<?php
// deletes lead by id and shows a feedback message
if (isset($_GET['id'])) {
    $id = $_GET['id']; //keeps id as a number
    include '../admin/connect.php';
    $sql = "DELETE FROM leads WHERE id = $id";
    if (mysqli_query($con, $sql)) {
        session_start();
       $_SESSION['delete'] = "Lead deleted successfully.";
       header("Location: ../content/leads.php");
    }
}
?>