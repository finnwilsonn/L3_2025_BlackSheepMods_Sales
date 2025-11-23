<?php require_once '../admin/authorisation.php'; ?>
<?php 
include '../content/header.php';
include '../content/sidebar.php';
?>

<main> 

 <h1>Customer Details</h1>
   
<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../admin/connect.php';
    // get the full customer info with LEFT JOINS
    $sql = "SELECT
    customers.id AS customer_id,
    customers.company_name,
    customers.cust_territory_id,
    customers.cust_assigned_employee_id,
    customers.status,
    customers.email,
    customers.phone,
    customers.notes,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name
    FROM customers
    LEFT JOIN territories
    ON customers.cust_territory_id = territories.id
    LEFT JOIN users
    ON customers.cust_assigned_employee_id = users.id
    WHERE customers.id = $id";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($result);
}
?>
<!-- display all the customer information -->
<div class="view-card">
  <div class="view-field">

<h2>Name:</h2>
<p><?php echo ($row['company_name']); ?></p>

<h2>Email:</h2>
<p><?php echo !empty($row['email']) ? ($row['email']) : 'No Email Address'; ?></p>

<h2>Phone:</h2>
<p><?php echo !empty($row['phone']) ? ($row['phone']) : 'No Phone Number'; ?></p>

<h2>Territory:</h2>
<p><?php echo ($row['territory_name']); ?></p>

<h2>Assigned Employee:</h2>
<p><?php echo ($row['assigned_employee_name']); ?></p>

<h2>Status:</h2>
<p><?php echo ($row['status']); ?></p>

<h2>Notes:</h2>
<p><?php echo !empty($row['notes']) ? ($row['notes']) : 'No Notes'; ?></p>

</div>

</div>

<div class="btn-box">
    <a href="../content/customers.php" class="sub-btn">Back</a>
</div>

</main>

<div class="right">
<?php include '../content/topbar.php'; ?>
</div>
