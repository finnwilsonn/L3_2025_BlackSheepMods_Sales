<?php require_once '../admin/authorisation.php'; ?>
<?php
session_start();

if (!isset($con)) {
    include '../admin/connect.php';
}
// if theres no id, take back to leads page
if (empty($_GET['id'])) {
    header('Location: ../content/leads.php');
    exit;
}

$id = (int)$_GET['id'];

// get the lead info
$leadq = mysqli_query($con, "SELECT * FROM leads WHERE id = $id");
$lead= mysqli_fetch_assoc($leadq);

// if no lead found, go back to leads page
if (!$lead) {
    header('Location: ../content/leads.php');
    exit;
}

// create the customer from the lead info
$company = mysqli_real_escape_string($con, $lead['company_name']);
$email   = mysqli_real_escape_string($con, $lead['email']);
$phone   = mysqli_real_escape_string($con, $lead['phone']);
$lead_territory_id     = (int)$lead['lead_territory_id'];
$lead_assigned_employee_id     = (int)$lead['lead_assigned_employee_id'];
$notes = isset($lead['notes']) ? $lead['notes'] : '';
$notes = "Converted from lead #" . $id . ". " . $notes;
$notes = mysqli_real_escape_string($con, $notes);
$sql = "
  INSERT INTO customers (company_name, email, phone, cust_territory_id, cust_assigned_employee_id, status, notes) 
  VALUES ('$company', '$email', '$phone', $lead_territory_id, $lead_assigned_employee_id, 'Active', '$notes')
";

// if it inserts properly, delte the lead and go to customer page
if (mysqli_query($con, $sql)) {
    mysqli_query($con, "DELETE FROM leads WHERE id = $id");
    $_SESSION['create'] = "Lead converted to customer.";
    header('Location: ../content/customers.php');
    exit;
}
die("Conversion failed.");
