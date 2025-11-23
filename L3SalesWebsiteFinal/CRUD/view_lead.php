<?php require_once '../admin/authorisation.php'; ?>
<?php 
include '../content/header.php';
include '../content/sidebar.php';
?>

<main> 

 <h1>Lead Details</h1>
   
<?php
if(isset($_GET['id'])) {
    $id = $_GET['id'];
    include '../admin/connect.php';
    //get the full lead information from the database
    $sql = "SELECT
    leads.id AS lead_id,
    leads.company_name,
    leads.email,
    leads.phone,
    leads.notes,
    leads.lead_territory_id,
    leads.lead_assigned_employee_id,
    leads.lead_score,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name
    FROM leads
    LEFT JOIN territories
    ON leads.lead_territory_id = territories.id
    LEFT JOIN users
    ON leads.lead_assigned_employee_id = users.id
    WHERE leads.id = $id";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_array($result);
}
?>
<!-- display selected leads information -->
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

<h2>Lead Score:</h2>
<p><?php echo ($row['lead_score']); ?></p>

<h2>Notes:</h2>
<p><?php echo !empty($row['notes']) ? ($row['notes']) : 'No Notes'; ?></p>

</div>

</div>

<div class="btn-box">
    <a href="../content/leads.php" class="sub-btn">Back</a>
</div>

</main>

<div class="right">
<?php include '../content/topbar.php'; ?>
</div>
