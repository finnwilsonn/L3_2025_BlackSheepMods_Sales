<?php require_once '../admin/authorisation.php'; ?>
<?php include "../content/header.php"; ?>

    <?php include "../content/sidebar.php"; ?>
        <!-------------END OF ASIDE----------------->
        <main>
            <div class="form-container">

            <h2>Edit Lead</h2>

            <?php
            // get the id of lead were editing
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                include '../admin/connect.php';
                $sql = "SELECT * FROM leads WHERE id = $id";
                $result = mysqli_query($con, $sql);
                $row = mysqli_fetch_array($result);
            }

            ?>

             <!-- form to edit a leads details -->
            <form action="../CRUD/process_lead.php" method="post">

                <!-- preselect all of their form details -->
                <input type="text" name="lead_name" value="<?php echo $row['company_name']; ?>" id="lead_name" placeholder="Lead Name" required>
                <input type="email" name="lead_email" value="<?php echo $row['email']; ?>" id="lead_email" placeholder="Email Address (abc@...)">
                <input type="text" name="lead_phone" id="lead_phone" value="<?php echo $row['phone']; ?>" placeholder="Phone Number (123 456 7890)" pattern="\d{3} \d{3} \d{4}" title="Use format: 123 456 7890">
                <select name="territory_id" id="territory_id" required>
                <option value="">-- Select a Territory --</option>
                <?php
                if (!isset($con)) include_once '../admin/connect.php';
                $territories = mysqli_query($con, "SELECT id, name FROM territories");
                while ($t = mysqli_fetch_assoc($territories)) {
                    $selected = ($t['id'] == $row['lead_territory_id']) ? 'selected' : '';
                    echo "<option value='{$t['id']}' $selected>{$t['name']}</option>";
                }
                ?>
                </select>

                <select name="employee_id" value="<?php echo $row['cust_assigned_employee_id']; ?>" id="employee_id">
                    <option value="">-- Select an Employee --</option>
                    <?php
                    if (!isset($con)) include_once '../admin/connect.php';
                    $employees = mysqli_query($con, "SELECT id, first_name, last_name FROM users WHERE (role = 'Employee' OR role = 'Manager') AND department_id = '7'");
                    while ($e = mysqli_fetch_assoc($employees)) {
                        $selected = ($e['id'] == $row['lead_assigned_employee_id']) ? 'selected' : '';
                        echo "<option value='{$e['id']}' $selected>{$e['first_name']} {$e['last_name']}</option>";
                    }
                    ?>
                </select>
                <input type="number" name="lead_score" min="0" max="100" step="1" value="<?php echo $row['lead_score']; ?>" placeholder="Lead Score (0–100)">
                <input type="text" name="notes" value="<?php echo $row['notes']; ?>" id="notes" placeholder="Notes">
                <!-- hidden id so it knows what customer to update --> 
                <input type="hidden" name="id" value='<?php echo $row['id']; ?>'>

                <!-- submit and back buttons -->
                <div class="btn-box">
                    <button type="submit" name="edit" id="SubmitBtn">Submit</button>
                    <a href="../content/leads.php" class="sub-btn">Back</a>
                </div>

            </form>
          
        </main>
        <!-------------END OF MAIN----------------->
  <div class="right">
    <?php include "../content/topbar.php"; ?>
  </div>

<script src="index.js"></script>

</body>
</html>