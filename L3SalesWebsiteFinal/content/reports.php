<?php require_once '../admin/authorisation.php'; ?>
<?php

// only allow managers or admins to see reports
$role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';
;

if (!in_array($role, ['manager', 'admin'])) {
// send anyone else back to 
header('Location: ../content/home.php');
exit;
}

?>

<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
include '../admin/connect.php';

// array for customer chart labels and data
$customerDates = [];
$customerCounts = [];
$customerData = [];

// get the data
$sqlCustomers = "
    SELECT 
    DATE(customer_created_at) AS day,
    COUNT(*) AS total_customers FROM customers
    GROUP BY DATE(customer_created_at)
    ORDER BY day
";
$resultCustomers= mysqli_query($con, $sqlCustomers);

// store each row so you can add up later
while ($row = mysqli_fetch_assoc($resultCustomers)) {
    $customerData[] = $row;
}

// calculate increasing totals
$increasing = 0;
foreach ($customerData as $row) {
    $increasing += (int)$row['total_customers'];
    $customerDates[] = $row['day'];
    $customerCounts[] = $increasing;
}

// array for lead chart labels and data
$leadDates = [];
$leadCounts = [];
$leadData = [];

// get the lead data
$sqlLeads = "
    SELECT 
    DATE(lead_created_at) AS day,
    COUNT(*) AS total_leads FROM leads
    GROUP BY DATE(lead_created_at)
    ORDER BY day
";

$resultLeads = mysqli_query($con, $sqlLeads);

while ($row = mysqli_fetch_assoc($resultLeads)) {
    $leadData[] = $row;
}

foreach ($leadData as $row) {
    $leadDates[] = $row['day'];
    $leadCounts[] = (int)$row['total_leads'];
}
?>

<main>
    <h1>Reports</h1>

    <!-- card for customers over time chart -->
    <div class="card">
        <h2>Customers Over Time</h2>
        <canvas id="customersChart"></canvas>
    </div>

    <div class="card">
        <p>This graph shows the total number of customers created over time.</p>
        <button id="downloadCustomersChart" class="filter-button">
            Download Customers Chart
        </button>
    </div>

    <!-- card for leads over time chart -->
    <div class="card">
        <h2>Leads Over Time</h2>
        <canvas id="leadsChart"></canvas>
    </div>

    <div class="card">
        <p>This graph shows the number of leads created per day.</p>
        <button id="downloadLeadsChart" class="filter-button">
            Download Leads Chart
        </button>
    </div>
    </main>

<div class="right">
  <?php include 'topbar.php'; ?>
</div>

<script>
// create line chart for increasing customers
const customersChartCanvas = document.getElementById('customersChart');

new Chart(customersChartCanvas, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($customerDates); ?>,
        datasets: [{
            label: 'Black Sheep Mods Customers Over Time',
            data: <?php echo json_encode($customerCounts); ?>,
            borderWidth: 2,
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            tension: 0.3,
            pointRadius: 0
            }]
        },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            },
            x: {
                ticks: {
                    maxTicksLimit: 10
                }
                }
            }
    }
});

// create line chart for leads created per day
const leadsChartCanvas = document.getElementById('leadsChart');

new Chart(leadsChartCanvas, {
    type: 'line',
    data: {
        labels: <?php echo json_encode($leadDates); ?>,
        datasets: [{
            label: 'Leads Created Per Day',
            data: <?php echo json_encode($leadCounts); ?>,
            borderWidth: 2,
            borderColor: 'rgba(255, 99, 132, 1)',
            backgroundColor: 'rgba(255, 99, 132, 0.2)',
            tension: 0.3,
            pointRadius: 0
            }]
        },
    options: {
        responsive: true,
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            },
            x: {
                ticks: {
                    maxTicksLimit: 10
                }
                }
            }
        }
}); 

// download scripts
document.getElementById('downloadCustomersChart').addEventListener('click', function() {
    const canvas = document.getElementById('customersChart');
    const a = document.createElement('a');
    a.download = 'customers_over_time.png';
    a.href = canvas.toDataURL('image/png');
    a.click();
});

document.getElementById('downloadLeadsChart').addEventListener('click', function() {
    const canvas = document.getElementById('leadsChart');
    const a = document.createElement('a');
    a.download = 'leads_over_time.png';
    a.href = canvas.toDataURL('image/png');
    a.click();
});
</script>
<?php include 'footer.php'; ?>
