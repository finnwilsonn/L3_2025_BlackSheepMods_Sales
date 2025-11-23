<?php require_once '../admin/authorisation.php'; ?>
<?php
session_start();

if (!isset($con)) {
    include '../admin/connect.php';
}

// only Admins and Managers can assign leads
if ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Manager') {
    header("Location: ../content/leads.php");
    exit;
}
if (isset($_POST['assign'])) {
    // get the chosen employee and lead Ids, update and then show feedback message
    $employee_id = (int)$_POST['employee_id'];
    $lead_id = (int)$_POST['lead_id'];
    $sql = "
        UPDATE leads 
        SET lead_assigned_employee_id = $employee_id 
        WHERE id = $lead_id
    ";

    if (mysqli_query($con, $sql)) {
        $_SESSION['edit'] = "Lead reassigned successfully.";
    } else {
        $_SESSION['edit'] = "Error reassigning lead.";
    }
}
header("Location: ../content/leads.php");
exit;
