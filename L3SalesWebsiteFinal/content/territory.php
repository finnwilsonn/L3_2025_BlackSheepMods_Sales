<?php require_once '../admin/authorisation.php'; ?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>


<main>

<?php
// check if connection exists
if (!isset($con)) include_once '../admin/connect.php';
// get users territory id
$tid =isset($_SESSION['territory_id']) ? $_SESSION['territory_id'] : 0;

// get territory info
$t_userdata= mysqli_query($con, "
  SELECT 
  t.name,
  CONCAT(u.first_name, ' ', u.last_name) AS manager_name
  FROM territories t LEFT JOIN users u 
  ON u.id = t.manager_id
  WHERE t.id = $tid
  LIMIT 1
");

$territory_info = mysqli_fetch_assoc($t_userdata);

?>
    <h1>Territories</h1>
<?php 
// get user info from session
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$user_territory = isset($_SESSION['territory_id']) ? $_SESSION['territory_id'] : 0;

// employees see how many assigned leads 
if ($user_role === 'Employee') {
    $assigned_leads = mysqli_query($con, "
        SELECT leads.*
        FROM leads WHERE leads.lead_assigned_employee_id = $user_id
    ");
}
// eemployees see how many assigned customers 
if ($user_role === 'Employee') {
    $assigned_customers = mysqli_query($con, "
        SELECT customers.*
        FROM customers WHERE customers.cust_assigned_employee_id = $user_id
    ");
} 
?>

    <h2>My Territory - <?php echo htmlspecialchars(isset($territory_info['name']) ? $territory_info['name'] : 'Territory Not Assigned'); ?></h2>

    <!-- quick stats for the users territory -->
    <div class="insights">
        <div class="card">
            <h3>Manager</h3>
            <h1><?php echo htmlspecialchars(isset($territory_info['manager_name']) ? $territory_info['manager_name'] : 'Manager Not Assigned'); ?></h1>
        </div>
        <div class="card">
            <h3>Assigned Leads/Customers</h3>
            <h1><?php
            if ($_SESSION['role'] === 'Employee') {
                $count_leads = mysqli_num_rows($assigned_leads);
                $count_customers = mysqli_num_rows($assigned_customers);
                echo $count_leads + $count_customers;
            } else {
                echo "None";
            }
          ?></h1>
        </div>
    </div>

    <!-- Territory Table -->
<div class="table-container">
  <h2>All Territories</h2>
  <?php if ($_SESSION['role'] === 'Admin'): ?>
  <a href="../CRUD/create_territory.php" class="button add-button">Add Territory</a>
  <?php endif; ?>

  <?php
  // display message based on action taken
   if (isset($_SESSION['create'])) {
    ?>
    <div class="success-message">
        <?php 
            echo $_SESSION['create']; 
            unset($_SESSION['create']);
        ?>
    </div>
    <?php
  }
  ?>

   <?php 

  if (isset($_SESSION['edit'])) {
    ?>
    <div class="success-message">
        <?php 
            echo $_SESSION['edit']; 
            unset($_SESSION['edit']);
        ?>
    </div>
    <?php
  }
  ?>

   <?php 
  if (isset($_SESSION['delete'])) {
    ?>
    <div class="success-message">
        <?php 
            echo $_SESSION['delete']; 
            unset($_SESSION['delete']);
        ?>
    </div>
    <?php
  }
  ?>

  <?php
 
  if (!isset($con)) { include_once '../admin/connect.php'; }

// query all territories with manager names
  $result = mysqli_query($con, "
  SELECT 
  t.id, 
  t.name, 
  t.manager_id,
  CONCAT(u.first_name, ' ', u.last_name ) AS manager_name
  FROM territories t LEFT JOIN users u
  ON t.manager_id = u.id
  ORDER BY t.name ASC
  ");
  ?>

  <table>
    <thead>
      <tr>
        <th>Territory Name</th>
        <th>Manager</th>
        <th>Actions</th>
        </tr>
    </thead>
        <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo htmlspecialchars($row['manager_name']); ?></td>
          <td>
            <?php if ($_SESSION['role'] === 'Admin'): ?>
            <a href="../CRUD/edit_territory.php?id=<?php echo $row['id']; ?>" class="button edit-button">Edit</a>
            <a href="../CRUD/delete_territory.php?id=<?php echo $row['id']; ?>" class="button delete-button">Delete</a>
            <?php endif; ?>
          </td>

        </tr>
        <?php endwhile; ?>
    </tbody>
  </table>
</div>
</main>

<!-- Right panel with topbar -->
<div class="right">
    <?php include 'topbar.php'; ?>
</div>

<?php include 'footer.php'; ?>
