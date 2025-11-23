<?php require_once '../admin/authorisation.php'; ?>
<?php include "../content/header.php"; ?>

    <?php include "../content/sidebar.php"; ?>

        <main>
            <!-- create territory form -->
            <div class="form-container">

            <h2>Add a Territory</h2>

            <form action="../CRUD/process_territory.php" method="post">

                <!-- form boxes include name and manager -->
                <input type="text" name="territory_name" id="territory_name" placeholder="Territory Name" required>
                <select name="manager_id" id="manager_id" required>
                    <option value="">-- Select a Manager --</option>
                    <?php
                    if (!isset($con)) include_once '../admin/connect.php';
                    $managers = mysqli_query($con, "SELECT id, first_name, last_name FROM users WHERE role = 'Manager' && department_id = '7'");
                    while ($m = mysqli_fetch_assoc($managers)) {
                    echo "<option value='{$m['id']}'>{$m['first_name']} {$m['last_name']} </option>";
                }
                 ?>
                </select>

                <!-- submit and back buttons -->
                <div class="btn-box">
                    <button type="submit" name="create" id="SubmitBtn">Submit</button>
                    <a href="../content/territory.php" class="sub-btn">Back</a>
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