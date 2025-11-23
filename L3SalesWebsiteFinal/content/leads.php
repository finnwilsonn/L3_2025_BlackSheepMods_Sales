<?php require_once '../admin/authorisation.php'; ?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<main>
    <h1>Leads</h1>

    <!-- main leads table and actions -->
    <div class="table-container">
        <h2>All Leads</h2> 
        <a href="../CRUD/create_lead.php" class="button add-button">Add Leads</a>
        <?php 

  // display messages when actions are performed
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
    // check connection
if (!isset($con)) { include_once '../admin/connect.php'; }

// get user info from session
$user_id = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;
$user_role_unprocess= isset($_SESSION['role']) ? $_SESSION['role'] : '';
$user_role = strtolower(trim($user_role_unprocess));
$user_territory = isset($_SESSION['territory_id']) ? (int)$_SESSION['territory_id'] : 0;

//limit leads shown based on role
$lead_role_filter = "";

if ($user_role === 'employee') {
    $lead_role_filter = " AND leads.lead_assigned_employee_id = $user_id ";
}

if ($user_role === 'manager') {
    $lead_role_filter = " AND leads.lead_territory_id = $user_territory ";
}

// search logic
if (isset($_POST['submit-search'])) {

    // clean up the search input a bit
    $search = mysqli_real_escape_string($con, $_POST['search']);

    // add base query and then search filter later
    $sql = "
        SELECT
        leads.id AS lead_id,
        leads.company_name,
        leads.lead_territory_id,
        leads.lead_assigned_employee_id,
        leads.lead_score,
        territories.name AS territory_name,
        CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM leads
        LEFT JOIN territories ON leads.lead_territory_id = territories.id
        LEFT JOIN users ON leads.lead_assigned_employee_id = users.id
        WHERE (leads.company_name LIKE '%$search%'
        OR leads.email LIKE '%$search%'
        OR leads.phone LIKE '%$search%')
        $lead_role_filter
        ORDER BY leads.company_name ASC
    ";
    $result = mysqli_query($con, $sql);

    // count and display number of results
    $queryResult = mysqli_num_rows($result);
    echo "<div class='success-message'>There are $queryResult results!</div>";
}

// filter query
else if ( isset($_GET['lead_territory_filter']) || isset($_GET['lead_assigned_rep_filter']) || isset($_GET['lead_min_score']) || isset($_GET['lead_max_score']) ) {

    $sql = "
    SELECT
    leads.id AS lead_id,
    leads.company_name,
    leads.lead_territory_id,
    leads.lead_assigned_employee_id,
    leads.lead_score,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM leads
    LEFT JOIN territories ON leads.lead_territory_id = territories.id
    LEFT JOIN users ON leads.lead_assigned_employee_id = users.id
    WHERE 1=1
    ";

    // filter by territory if chosen
    if (!empty($_GET['lead_territory_filter'])) {
        $tid = (int)$_GET['lead_territory_filter'];
        $sql .= " AND leads.lead_territory_id = $tid";
    }

    // filter by assigned rep if chosen
    if (!empty($_GET['lead_assigned_rep_filter'])) {
        $rid = (int)$_GET['lead_assigned_rep_filter'];
        $sql .= " AND leads.lead_assigned_employee_id = $rid";
    }

    //filter by lead score range if given
    if (!empty($_GET['lead_min_score'])) {
        $min_s = (int)$_GET['lead_min_score'];
        $sql .= " AND leads.lead_score >= $min_s";
    }

    if (!empty($_GET['lead_max_score'])) {
        $max_s = (int)$_GET['lead_max_score'];
        $sql .= " AND leads.lead_score <= $max_s";
    }

    // apply role-based filter
    $sql .=$lead_role_filter;
    $sql .= " ORDER BY leads.company_name ASC";
    $result = mysqli_query($con, $sql);

    // count and display number of results
    $queryResult = mysqli_num_rows($result);
    echo "<div class='success-message'>There are $queryResult filtered results!</div>";
}

// base query for leads
else {
    $result = mysqli_query($con, "
    SELECT
    leads.id AS lead_id,
    leads.company_name,
    leads.lead_territory_id,
    leads.lead_assigned_employee_id,
    leads.lead_score,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS assigned_employee_name FROM leads
    LEFT JOIN territories ON leads.lead_territory_id = territories.id
    LEFT JOIN users ON leads.lead_assigned_employee_id = users.id
    WHERE 1=1
    $lead_role_filter
    ORDER BY leads.company_name ASC
    ");
}
?>

<!-- leads table -->

  <table>
    <thead>
      <tr>
        <th>Company Name</th>
        <th>Territory</th>
        <th>Assigned Employee</th>
        <th>Lead Score</th>
        <th>Actions</th>
      </tr>
    </thead>
        <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo ($row['company_name']); ?></td>
          <td><?php echo ($row['territory_name']); ?></td>
          <td><?php echo ($row['assigned_employee_name']); ?></td>
          <td><?php echo (int)$row['lead_score']; ?></td>
          <td>
            <a href="../CRUD/view_lead.php?id=<?php echo $row['lead_id']; ?>" class="button view-button">View More</a>
            <a href="../CRUD/edit_lead.php?id=<?php echo $row['lead_id']; ?>" class="button edit-button">Edit</a>
            <?php if ($_SESSION['role'] !== 'Employee'): ?>
            <a href="../CRUD/delete_lead.php?id=<?php echo $row['lead_id']; ?>" class="button delete-button">Delete</a>
            <?php endif; ?>
            <a href="../CRUD/convert_lead.php?id=<?php echo $row['lead_id']; ?>" class="button convert-button">Convert</a>
          </td>
        </tr>
    <?php endwhile; ?>
    </tbody>
  </table>
</main>

<div class = "right" >
<?php include 'topbar.php'; ?>

 <div class="right-content">

 <!-- Lead Assignment -->

<?php if ($_SESSION['role'] === 'Admin' || $_SESSION['role'] === 'Manager'): ?>
<h2>Assign/Re-assign Leads</h2>

<div class="card">
    <form action="../CRUD/assign_lead.php" method="post">
        <!-- choose which employee gets the lead -->
        <h3>Employee</h3>
        <div class="dropdown">
            <select name="employee_id" required>
                <option value="">Select an Employee</option>
                <?php
                if (!isset($con)) include_once '../admin/connect.php';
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

        <!-- choose which lead gets assigned -->
        <h3>Select Lead</h3>
        <div class="dropdown">
            <select name="lead_id" required>
                <option value="">Select a Lead</option>
                <?php
                $user_role = isset($_SESSION['role']) ? $_SESSION['role'] : '';
                $user_territory = isset($_SESSION['territory_id']) ? $_SESSION['territory_id'] : 0;
                // managers only assign in their territory
                if ($user_role === 'Manager') {
                    $leads_list = mysqli_query(
                        $con,
                        "SELECT id, company_name 
                         FROM leads WHERE lead_territory_id = $user_territory
                         ORDER BY company_name ASC"
                    );
                } else {
                  // admins can assign any lead
                    $leads_list = mysqli_query(
                        $con,
                        "SELECT id, company_name 
                         FROM leads 
                         ORDER BY company_name ASC"
                    );
                }
                while ($c = mysqli_fetch_assoc($leads_list)) {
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

<!-- Lead Filter -->
 
    <h2>Search Leads</h2>
    <div class="card">

          <!-- Search All -->
           <div class="searchbar">
            <form action="leads.php" method="POST">
        <input type="text" name="search" id="search" placeholder="Search Lead/Email/Phone">
            </div>
            <button type="submit" name="submit-search" class="filter-button">Search</button>
      </div>
    </div>
      </form>

        <h2> Filter Leads.. </h2>

    <div class="card">
        <form action="leads.php" method="GET">

        <!-- Lead Score -->
            <h3>Lead Score</h3>
            <div class="score-inputs">
                <input type="number" name="lead_min_score" placeholder="Min"
                value="<?= isset($_GET['lead_min_score']) ? $_GET['lead_min_score'] : '' ?>"> 
                <input type="number" name="lead_max_score" placeholder="Max"
                value="<?= isset($_GET['lead_max_score']) ? $_GET['lead_max_score'] : '' ?>">
            </div>

        <br></br>

        <!-- Territory -->
            <h3>Territory</h3>
            <div class="dropdown">
            <select name="lead_territory_filter">
                <option value="">Select territory</option>

                <?php

                if (!isset($con)) { include_once '../admin/connect.php'; }
                $lead_territories= mysqli_query($con,"SELECT id,name FROM territories ORDER BY name ASC");
                while ($leadt = mysqli_fetch_array($lead_territories)) {
                ?>
                    <option value="<?php echo $leadt['id']; ?>"
                    <?= (isset($_GET['lead_territory_filter']) && $_GET['lead_territory_filter'] == $leadt['id']) ? 'selected' : '' ?>>
                        <?php echo $leadt['name']; ?>
                    </option>
                <?php } ?>

            </select>
            <span class="material-symbols-sharp">keyboard_arrow_down</span>
            </div>

        <br></br>

        <!-- Assigned Rep -->
            <h3>Assigned Rep</h3>
            <div class="dropdown">
            <select name="lead_assigned_rep_filter">
                <option value="">Select Rep</option>
                <?php
                $lead_reps = mysqli_query($con,"SELECT id,first_name,last_name FROM users WHERE role='Employee' AND department_id=7 ORDER BY first_name ASC");
                while ($leadr = mysqli_fetch_array($lead_reps)) {
                ?>
                    <option value="<?php echo $leadr['id']; ?>"
                    <?= (isset($_GET['lead_assigned_rep_filter']) && $_GET['lead_assigned_rep_filter'] == $leadr['id']) ? 'selected' : '' ?>>
                        <?php echo $leadr['first_name'].' '.$leadr['last_name']; ?>
                    </option>
                <?php } ?>

            </select>
            <span class="material-symbols-sharp">keyboard_arrow_down</span>
            </div>

        <!-- Apply Filter Button-->
            <button type="submit" class="filter-button">Apply Filters</button>

        </form>
    </div>
</div>
</div>  

</div>
</div>

<?php include 'footer.php'; ?>
