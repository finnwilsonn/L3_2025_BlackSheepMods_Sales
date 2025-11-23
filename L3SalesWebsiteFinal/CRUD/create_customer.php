<?php require_once '../admin/authorisation.php'; ?>
<?php include "../content/header.php"; ?>

    <?php include "../content/sidebar.php"; ?>

        <main>
            <div class="form-container">

            <h2>Add a Customer</h2>

            <!-- form to create a new customer -->
            <form action="../CRUD/process_customer.php" method="post">
                
                <!-- form boxes like name, email, territory, employee and status -->
                <input type="text" name="customer_name" id="customer_name" placeholder="Customer Name" required>
                <input type="email" name="customer_email" id="customer_email" placeholder="Email Address (abc@...)">
                <input type="text" name="customer_phone" id="customer_phone" placeholder="Phone Number (123 456 7890)" pattern="\d{3} \d{3} \d{4}" title="Use format: 123 456 7890">


                
                <select name="territory_id" id="territory_id" required>
                    <option value="">-- Select a Territory --</option>
                    <?php
                    if (!isset($con)) include_once '../admin/connect.php';
                    $territories = mysqli_query($con, "SELECT id, name FROM territories");
                    while ($t = mysqli_fetch_assoc($territories)) {
                    echo "<option value='{$t['id']}'>{$t['name']}</option>";
                }
                 ?>
                </select>
                <select name="employee_id" id="employee_id">
                    <option value="">-- Select an Employee --</option>
                    <?php
                    if (!isset($con)) include_once '../admin/connect.php';
                    $employees = mysqli_query($con, "SELECT id, first_name, last_name FROM users WHERE (role = 'Employee' OR role = 'Manager') AND department_id = '7'");
                    while ($e = mysqli_fetch_assoc($employees)) {
                        echo "<option value='{$e['id']}'>{$e['first_name']} {$e['last_name']}</option>";
                    }
                    ?>
                </select>
                <select name="status" id="status" required>
                    <option value="">-- Select Status --</option>
                    <option value="Active">Active</option>
                    <option value="Inactive">Inactive</option>
                </select>
                <input type="text" name="notes" id="notes" placeholder="Notes">

                
                <!-- submit and back buttons -->
                <div class="btn-box">
                    <button type="submit" name="create" id="SubmitBtn">Submit</button>
                    <a href="../content/customers.php" class="sub-btn">Back</a>
                </div>
                   

            </form>
        </div>
          
        </main>
        <!-------------END OF MAIN----------------->
  <div class="right">
    <?php include "../content/topbar.php"; ?>
  </div>

<script src="index.js"></script>

</body>
</html>