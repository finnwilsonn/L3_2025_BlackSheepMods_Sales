<?php require_once '../admin/authorisation.php'; ?>
<?php include 'header.php'; ?> 
<?php include 'sidebar.php'; ?>

<main>
    <h1>Customers</h1>

   <!-- Customers Table -->
<div class="table-container">
  <h2>All Customers</h2>
  <a href="../CRUD/create_customer.php" class="button add-button">Add Customer</a>

  <!-- Show create, not unique, edit, delete messages then hide them -->
  <?php 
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
if (isset($_SESSION['not_unique'])) { ?>
    <div class="fail-message">
        <?php 
            echo $_SESSION['not_unique'];
            unset($_SESSION['not_unique']);
        ?>
    </div>
<?php } ?>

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
   //include database connection
if (!isset($con)) { include_once '../admin/connect.php'; }

// get user info from session
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;
$user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
$user_territory = isset($_SESSION['territory_id']) ? $_SESSION['territory_id'] : 0;

$customer_role_filter = "";
if ($user_role === 'Employee') {
    // employees only see THEIR assigned customers
    $customer_role_filter = " AND customers.cust_assigned_employee_id = $user_id ";
}

if ($user_role === 'Manager') {
    // managers only see customers in THEIR territory
    $customer_role_filter = " AND customers.cust_territory_id = $user_territory ";
}

// search logic
if (isset($_POST['submit-search'])) {

    // clean up the search input a bit
    $search = mysqli_real_escape_string($con, $_POST['search']);

    // add base query than search bit after
    $sql = "
        SELECT
        customers.id AS customer_id,
        customers.company_name,
        customers.cust_territory_id,
        customers.cust_assigned_employee_id,
        customers.status,
        territories.name AS territory_name,
        CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM customers
        LEFT JOIN territories ON customers.cust_territory_id = territories.id
        LEFT JOIN users ON customers.cust_assigned_employee_id = users.id
        WHERE (customers.company_name LIKE '%$search%'
        OR customers.email LIKE '%$search%'
        OR customers.phone LIKE '%$search%')
        $customer_role_filter
        ORDER BY customers.company_name ASC
    ";
 
    $result = mysqli_query($con, $sql);
    // displays number of results found
    $queryResult = mysqli_num_rows($result);
    echo "<div class='success-message'>There are $queryResult results!</div>";
}

// filter queries
else if (isset($_GET['customer_territory_filter']) || isset($_GET['customer_assigned_rep_filter'])) {
    $sql = "
    SELECT
    customers.id AS customer_id,
    customers.company_name,
    customers.cust_territory_id,
    customers.cust_assigned_employee_id,
    customers.status,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM customers
    LEFT JOIN territories ON customers.cust_territory_id = territories.id
    LEFT JOIN users ON customers.cust_assigned_employee_id = users.id
    WHERE 1 = 1
    ";

    // if the territory is selected, filter by it
    if (!empty($_GET['customer_territory_filter'])) {
        $territory_id = (int)$_GET['customer_territory_filter'];
        $sql .= " AND customers.cust_territory_id = $territory_id";
    }

    // if the rep is selected, filter by it
    if (!empty($_GET['customer_assigned_rep_filter'])) {
        $rep_id = (int)$_GET['customer_assigned_rep_filter'];
        $sql .= " AND customers.cust_assigned_employee_id = $rep_id";
    }

    // if the status is selected, filter by it as well
     if (!empty($_GET['customer_status_filter'])) {
        $status= $_GET['customer_status_filter'];
        $sql .= " AND customers.status = '$status'";
    }
    // apply role-based filter
    $sql .= $customer_role_filter;
$sql .= " ORDER BY customers.company_name ASC";
    $result = mysqli_query($con, $sql);

    // displays number of results found
    $queryResult = mysqli_num_rows($result);
    echo "<div class='success-message'>There are $queryResult filtered results!</div>";
}


// base query for showing all results
else {

    $result= mysqli_query($con, "
    SELECT
    customers.id AS customer_id,
    customers.company_name,
    customers.cust_territory_id,
    customers.cust_assigned_employee_id,
    customers.status,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM customers
    LEFT JOIN territories ON customers.cust_territory_id = territories.id
    LEFT JOIN users ON customers.cust_assigned_employee_id = users.id
    WHERE 1=1
    $customer_role_filter
    ORDER BY customers.company_name ASC
");

}
?>

<!-- main customer table -->
  <table>
    <thead>
      <tr>
      <th>Name</th>
      <th>Territory</th>
      <th>Assigned Employee</th>
      <th>Status</th>
      <th>Actions</th>
      </tr>
      </thead>
       <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
        <td><?php echo htmlspecialchars($row['company_name']); ?></td>
        <td><?php echo htmlspecialchars($row['territory_name']); ?></td>
        <td><?php echo htmlspecialchars($row['assigned_employee_name']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>

          <td>
          <a href="../CRUD/view_customer.php?id=<?php echo $row['customer_id']; ?>" class="button view-button">View More</a>
          <a href="../CRUD/edit_customer.php?id=<?php echo $row['customer_id']; ?>" class="button edit-button">Edit</a>
          <?php if ($_SESSION['role'] !== 'Employee'): ?>
          <a href="../CRUD/delete_customer.php?id=<?php echo $row['customer_id']; ?>" class="button delete-button">Delete</a>
          <?php endif; ?>
          </td>
        </tr>
        <?php endwhile; ?>
      </tbody>
      </table>
</div>
</main>

<div class = "right" >
<?php include 'topbar.php'; ?>

<div class="right-content">

<!-- Customer Assignment -->

<?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Manager'): ?>
<h2>Assign/Re-assign Customers</h2>

<div class="card">
    <form action="../CRUD/assign_customer.php" method="post">

        <!-- pick which employee gets the customer -->
        <h3>Employee</h3>
        <div class="dropdown">
            <select name="employee_id" required>
                <option value="">Select an Employee</option>
                <?php if (!isset($con)) include_once '../admin/connect.php';
                $employees = mysqli_query(
                    $con,
                    "SELECT id, first_name, last_name 
                     FROM users WHERE role = 'Employee' AND department_id = '7'
                     ORDER BY first_name ASC"
                );
                while ($e = mysqli_fetch_assoc($employees)) {
                    echo "<option value='{$e['id']}'>{$e['first_name']} {$e['last_name']}</option>";
                }
                ?>
            </select>
            <span class="material-symbols-sharp">keyboard_arrow_down</span>
        </div>

        <br>

        <!-- pick which customer gets assigned -->
        <h3>Select Customer</h3>
        <div class="dropdown">
            <select name="customer_id" required>
                <option value="">Select a Customer</option>
                <?php
                $user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
                $user_territory = isset($_SESSION['territory_id']) ? $_SESSION['territory_id'] : 0;

                if ($user_role === 'Manager') {
                    $customers_list = mysqli_query(
                        $con,
                        "SELECT id, company_name FROM customers WHERE cust_territory_id = $user_territory
                         ORDER BY company_name ASC"
                    );
                } else {
                  // Admin sees all customers
                    $customers_list = mysqli_query(
                        $con,
                        "SELECT id, company_name FROM customers 
                         ORDER BY company_name ASC"
                    );
                }

                while ($c = mysqli_fetch_assoc($customers_list)) {
                    echo "<option value='{$c['id']}'>{$c['company_name']}</option>";
                }
                ?>
            </select>
            <span class="material-symbols-sharp">keyboard_arrow_down</span>
        </div>

        <!-- Assign Button-->
        <button type="submit" name="assign" class="filter-button">Assign</button>

    </form>
</div>
<?php endif; ?>



<!-- Search bar -->

    <h2>Search Customers</h2>
    
    <div class="card">

          <!-- Search All -->
           
           <div class="searchbar">
            <form action="customers.php" method="POST">
        <input type="text" name="search" id="search" placeholder="Search Customer/Email/Phone">
            </div>
            <button type="submit" name="submit-search" class="filter-button">Search</button>
      </div>
    </div>
      </form>

      <!-- Customer Filter -->

    <h2> Filter Customers.. </h2>

    <div class="card">
          <form action="customers.php" method="GET">
      <!-- Filter by Territory with this dropdown -->
            <h3>Territory</h3>
            <div class="dropdown">
            <select name="customer_territory_filter">
              <option value="">Select Territory</option>
                <?php
                include_once '../admin/connect.php';
                $categories= mysqli_query($con, "SELECT id, name FROM territories");
                while ($cat = mysqli_fetch_array($categories)) {
                ?>
              <option value="<?php echo $cat['id']; ?>"
              <?= (isset($_GET['customer_territory_filter']) && $_GET['customer_territory_filter'] == $cat['id']) ? 'selected' : '' ?>>
              <?php echo $cat['name']; ?>
              </option>
            <?php } ?>

            </select>

          <span class="material-symbols-sharp">keyboard_arrow_down</span>
        </div>

            <br></br>

        <!-- Filter by Assigned Rep with this dropdown -->
            <h3>Assigned Rep</h3>
            <div class="dropdown">
                <select name="customer_assigned_rep_filter">
                    <option value="">Select Rep</option>
                    <?php
                    include_once '../admin/connect.php';
                    $categories =mysqli_query($con,"SELECT id, first_name, last_name FROM users WHERE role = 'Employee' AND department_id = 7 ORDER BY first_name ASC");
                    while ($cat = mysqli_fetch_array($categories)) {
                    ?>

                    <option value="<?php echo $cat['id']; ?>"
                    <?= (isset($_GET['customer_assigned_rep_filter']) && $_GET['customer_assigned_rep_filter'] == $cat['id']) ? 'selected' : '' ?>>
                    <?php echo $cat['first_name'] . ' ' . $cat['last_name']; ?>
                    </option>
                    <?php } ?>    
                </select>
                <span class="material-symbols-sharp">keyboard_arrow_down</span>
            </div>


             <br></br>

        <!-- Filter customers by active or inactive status -->
            <h3>Status</h3>
            <div class="dropdown">
            <select name="customer_status_filter">
                <option value="">Select Status</option>
                <option value="active" <?= (isset($_GET['customer_status_filter']) && $_GET['customer_status_filter']=='active') ? 'selected' : '' ?>>Active</option>
                <option value="inactive"<?= (isset($_GET['customer_status_filter']) && $_GET['customer_status_filter']=='inactive') ? 'selected' : '' ?>>Inactive</option>
            </select>
            <span class="material-symbols-sharp">keyboard_arrow_down</span>
            </div>

        <!-- Apply Filter Button-->
            <button type="submit" class="filter-button">Apply Filters</button>

            </form>
            
</div>

</div>
<?php include 'footer.php'; ?>
