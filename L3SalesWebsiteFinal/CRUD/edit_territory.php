<?php require_once '../admin/authorisation.php'; ?>
<?php include "../content/header.php"; ?>

    <?php include "../content/sidebar.php"; ?>
        <!-------------END OF ASIDE----------------->
        <main>
            <div class="form-container">

            <h2>Edit Territory</h2>

            <?php
            // get the id of territory were editing
            if (isset($_GET['id'])) {
                $id = $_GET['id'];
                include '../admin/connect.php';
                $sql = "SELECT * FROM territories WHERE id = $id";
                $result = mysqli_query($con, $sql);
                $row = mysqli_fetch_array($result);
            }

            ?>

            <!-- form to edit a territorys details -->
            <form action="../CRUD/process_territory.php" method="post"> 

                <!-- preselect all of their form details -->
                <input type="text" name="territory_name" value="<?php echo $row['name']; ?>" id="territory_name" placeholder="Territory Name" required>
                <select name="manager_id" id="manager_id" required>
                    <option value="">-- Select a Manager --</option>
                    <?php
                    if (!isset($con)) include_once '../admin/connect.php';
                    $managers = mysqli_query($con, "SELECT id, first_name, last_name FROM users WHERE role = 'Manager' && department_id = '7'");
                    while ($m = mysqli_fetch_assoc($managers)) {
                        $selected = ($m['id'] == $row['manager_id']) ? 'selected' : '';
                    echo "<option value='{$m['id']}' $selected>{$m['first_name']} {$m['last_name']} </option>";
                }
                 ?>
                </select>
 
                 <!-- hidden id so it knows what customer to update --> 
                <input type="hidden" name="id" value='<?php echo $row['id']; ?>'>

                <!-- submit and back buttons -->
                <div class="btn-box">
                    <button type="submit" name="edit" id="SubmitBtn">Submit</button>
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