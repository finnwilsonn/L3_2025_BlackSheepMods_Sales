<?php require_once '../admin/authorisation.php'; ?>
<?php

include '../admin/connect.php'; 
// handle the create new lead
if (isset($_POST['create'])) {
    // clean all the lead fields
    $lName = mysqli_real_escape_string($con, $_POST['lead_name']);
    $lEmail = mysqli_real_escape_string($con, $_POST['lead_email']);
    $lPhone = mysqli_real_escape_string($con, $_POST['lead_phone']);
    $lTerritoryID = mysqli_real_escape_string($con, $_POST['territory_id']);
    $lEmployeeID = mysqli_real_escape_string($con, $_POST['employee_id']);
    $lScore = mysqli_real_escape_string($con, $_POST['lead_score']);
    $lNotes = mysqli_real_escape_string($con, $_POST['notes']);

      // // tril the email and phone for uniqueness
$lEmail = trim(isset($_POST['lead_email']) ? $_POST['lead_email'] : '');
$lPhone = trim(isset($_POST['lead_phone']) ? $_POST['lead_phone'] : '');

// // make sure the phone is unique
if ($lPhone !== "") {
    $sql = "
        SELECT id
        FROM customers WHERE phone = ?
        UNION ALL
        SELECT id 
        FROM leads WHERE phone = ?
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $lPhone, $lPhone);
    $stmt->execute();
     if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Phone number already exists.";
            header("Location: ../content/leads.php");
            exit;
        }
        $stmt->close();
}

// make sure the email is unique
if ($lEmail !== "") {

    $sql = "
        SELECT id 
        FROM customers WHERE email = ?
        UNION ALL
        SELECT id 
        FROM leads WHERE email = ?
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $lEmail, $lEmail);
    $stmt->execute();
     if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Email already exists.";
            header("Location: ../content/leads.php");
            exit;
        }
        $stmt->close();
}

// insert the new lead in to the database
    $sql ="INSERT INTO leads (company_name, email, phone, lead_territory_id, lead_assigned_employee_id, lead_score, notes) VALUES ('$lName', '$lEmail', '$lPhone', '$lTerritoryID', '$lEmployeeID', '$lScore', '$lNotes')";
   if(mysqli_query($con, $sql)){
       session_start();
       $_SESSION['create'] = "Lead added successfully.";
       header("Location: ../content/leads.php");
    } else{
        die("Something went wrong");
}

}
// handle the edit lead submissions
if (isset($_POST['edit'])) {
    //clean the posted update data
    $lName = mysqli_real_escape_string($con, $_POST['lead_name']);
    $lEmail = mysqli_real_escape_string($con, $_POST['lead_email']);
    $lPhone = mysqli_real_escape_string($con, $_POST['lead_phone']);
    $lTerritoryID = mysqli_real_escape_string($con, $_POST['territory_id']);
    $lEmployeeID = mysqli_real_escape_string($con, $_POST['employee_id']);
    $lScore = mysqli_real_escape_string($con, $_POST['lead_score']);
    $lNotes = mysqli_real_escape_string($con, $_POST['notes']);
    $id = mysqli_real_escape_string($con, $_POST['id']);

    // make sure phone is still unqiue
    if ($lPhone !== "") {

        $sql = "
            SELECT id 
            FROM customers WHERE phone = ? AND id != ?
            UNION ALL
            SELECT id 
            FROM leads WHERE phone = ?
            LIMIT 1
        ";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sis', $lPhone, $id, $lPhone);
        $stmt->execute();
         if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Phone number already exists.";
            header("Location: ../content/leads.php");
            exit;
        }
        $stmt->close();
    }

    // make sure email is still unique
    if ($lEmail !== "") {

        $sql = "
            SELECT id 
            FROM customers WHERE email = ? AND id != ?
            UNION ALL
            SELECT id 
            FROM leads WHERE email = ?
            LIMIT 1
        ";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sis', $lEmail, $id, $lEmail);
        $stmt->execute();
         if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Email already exists.";
            header("Location: ../content/leads.php");
            exit;
        }
        $stmt->close();
    }

    // update the exisiting customer with the new data
    $sql ="UPDATE leads SET company_name='$lName', email='$lEmail', phone='$lPhone', lead_territory_id='$lTerritoryID', lead_assigned_employee_id='$lEmployeeID', lead_score='$lScore', notes='$lNotes' WHERE id='$id'";
   if(mysqli_query($con, $sql)){
      session_start();
       $_SESSION['edit']= "Lead updated successfully.";
       header("Location: ../content/leads.php");
    } else{
        die("Something went wrong");
}
}

?>
