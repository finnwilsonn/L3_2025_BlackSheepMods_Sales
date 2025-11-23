<?php require_once '../admin/authorisation.php'; ?>
<?php
session_start();

if (!isset($con)) {
    include '../admin/connect.php';
}

// only Admins and Managers can assign customers
if ($_SESSION['role'] !== 'Admin' && $_SESSION['role'] !== 'Manager') {
    header("Location: ../content/customers.php");
    exit;
}

if (isset($_POST['assign'])) {
    // get the chosen employee and customer Ids, update and then show feedback message
    $employee_id = (int)$_POST['employee_id'];
    $customer_id = (int)$_POST['customer_id'];
    $sql = "
        UPDATE customers 
        SET cust_assigned_employee_id = $employee_id 
        WHERE id = $customer_id
    ";
    if (mysqli_query($con, $sql)) {
        $_SESSION['edit'] = "Customer reassigned successfully.";
    } else {
        $_SESSION['edit'] = "Error reassigning customer.";
    }
}
header("Location: ../content/customers.php");
exit;
