<?php require_once '../admin/authorisation.php'; ?>
<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

        <main>
            <h1>Dashboard</h1>

            <?php
            // checkk for database connection
if (!isset($con)) {
    include_once '../admin/connect.php';
}

//get basic user info from the session
$user_id = $_SESSION['user_id'];
$user_role = $_SESSION['role'];
$user_territory = $_SESSION['territory_id'];

//variable controls which leads each user sees
$lead_filter = "";

// set lead filter based on user role
if ($user_role === 'Employee') {
    $lead_filter = "WHERE lead_assigned_employee_id = $user_id";
} 
else if ($user_role === 'Manager') {
    $lead_filter = "WHERE lead_territory_id = $user_territory";
}

// get top 5 leads based on user role
$top5 = mysqli_query($con, "
    SELECT 
    leads.id AS lead_id,
    leads.company_name,
    leads.lead_score,
    territories.name AS territory_name,
    CONCAT(users.first_name, ' ', users.last_name) AS rep FROM leads
    LEFT JOIN territories ON territories.id = leads.lead_territory_id
    LEFT JOIN users ON users.id = leads.lead_assigned_employee_id
    $lead_filter
    ORDER BY lead_score DESC LIMIT 5
");

// quick stats for employees and managers

if ($user_role === 'Employee' OR $user_role === 'Manager') {

  // count leads
    $res = mysqli_query($con, "
        SELECT COUNT(*) AS c FROM leads 
        WHERE lead_assigned_employee_id = $user_id
    ");
    $row = mysqli_fetch_assoc($res);
    $your_total_leads = (int)$row['c'];

   // count customers
    $res = mysqli_query($con, "
        SELECT COUNT(*) AS c 
        FROM customers 
        WHERE cust_assigned_employee_id = $user_id
    ");
    $row = mysqli_fetch_assoc($res);
    $your_total_customers = (int)$row['c'];
   //total leads and customers in user's territory
    if ($user_territory > 0) {
        $res = mysqli_query($con, "
            SELECT
              (SELECT COUNT(*) FROM leads WHERE lead_territory_id = $user_territory) +
              (SELECT COUNT(*) FROM customers WHERE cust_territory_id = $user_territory) AS c
        ");
        $row = mysqli_fetch_assoc($res);
        $territory_total = (int)$row['c'];
    }
}

?>   <!-- INSIGHTS (displaying quick stats for employees and managers) -->
            <div class="insights">
                <div class="sales">
                    <span class="material-symbols-sharp">analytics</span>
                    <div class="middle">
                        <div class="left">
                            <h3>Your Total Leads</h3>
                            <h1><?php
            if ($_SESSION['role'] === 'Employee') {
                echo $your_total_leads;
            } else {
                echo "None";
            }
          ?>            </h1>
                        </div>
                    </div>
                </div>
              
                <div class="expenses">
                    <span class="material-symbols-sharp">bar_chart</span>
                    <div class="middle">
                        <div class="left">
                            <h3>Your Total Customers</h3>
                            <h1><?php
            if ($_SESSION['role'] === 'Employee') {
                echo $your_total_customers;
            } else {
                echo "None";
            }
          ?>            </h1>
                        </div>
                   </div>
                </div>
              
                <div class="income">
                    <span class="material-symbols-sharp">stacked_line_chart</span>
                    <div class="middle">
                        <div class="left">
                            <h3>Total Leads/Customers in Your Territory</h3>
                            <h1><?php
            if ($_SESSION['role'] === 'Employee' OR $_SESSION['role'] === 'Manager') {
                echo $territory_total;
            } else {
                echo "None";
            }
          ?>            </h1>
                        </div>
                    </div>
                </div>
              
            </div>
            <!----- END OF INSIGHTS ---->
            
            <div class="table-container">
                <h2>Your Top 5 Leads!</h2>
        <table>
            <thead>
                <tr>
                <th>Company</th>
                <th>Score</th>
                <th>Territory</th>
                <th>Assigned Rep</th>
                <th>Action</th>
                </tr>
            </thead>

            <tbody>
                <?php while ($l = mysqli_fetch_assoc($top5)): ?>
                    <tr>
                    <td><?php echo htmlspecialchars($l['company_name']); ?></td>
                    <td><?php echo (int)$l['lead_score']; ?></td>
                    <td><?php echo htmlspecialchars($l['territory_name']); ?></td>
                    <td><?php echo htmlspecialchars($l['rep']); ?></td>
                    <td>
                        <a class="button view-button" 
                        href="../CRUD/view_lead.php?id=<?php echo $l['lead_id']; ?>">
                        View
                        </a>
                    </td>
                    </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
            
            </div>
            </main>


        <div class="right">
            <?php include 'topbar.php'; ?>
        </div>

<?php include 'footer.php'; ?>


 
