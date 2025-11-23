<?php require_once '../admin/authorisation.php'; ?>
<?php

include '../admin/connect.php'; 

// handle the create new customer
if (isset($_POST['create'])) {
    // clean all the customer fields
    $cName = mysqli_real_escape_string($con, $_POST['customer_name']);
    $cEmail = mysqli_real_escape_string($con, $_POST['customer_email']);
    $cPhone = mysqli_real_escape_string($con, $_POST['customer_phone']);
    $cTerritoryID = mysqli_real_escape_string($con, $_POST['territory_id']);
    $cEmployeeID = mysqli_real_escape_string($con, $_POST['employee_id']);
    $cStatus = mysqli_real_escape_string($con, $_POST['status']);
    $cNotes = mysqli_real_escape_string($con, $_POST['notes']);

    // tril the email and phone for uniqueness
$cEmail = trim(isset($_POST['customer_email']) ? $_POST['customer_email'] : '');
$cPhone = trim(isset($_POST['customer_phone']) ? $_POST['customer_phone'] : '');

// make sure the phone is unique
if ($cPhone !== "") {

    $sql = "
        SELECT id 
        FROM customers WHERE phone = ?
        UNION ALL
        SELECT id 
        FROM leads WHERE phone = ?
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $cPhone, $cPhone);
    $stmt->execute();
     if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Phone number already exists.";
            header("Location: ../content/customers.php");
            exit;
        }
    $stmt->close();
}

// make sure the email is unique
if ($cEmail !== "") {

    $sql = "
        SELECT id 
        FROM customers WHERE email = ?
        UNION ALL
        SELECT id 
        FROM leads WHERE email = ?
        LIMIT 1
    ";
    $stmt = $con->prepare($sql);
    $stmt->bind_param('ss', $cEmail, $cEmail);
    $stmt->execute();
     if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Email already exists.";
            header("Location: ../content/customers.php");
            exit;
        }
    $stmt->close();
}


// insert the new customer in to the database
    $sql ="INSERT INTO customers (company_name, email, phone, cust_territory_id, cust_assigned_employee_id, status, notes) VALUES ('$cName', '$cEmail', '$cPhone', '$cTerritoryID', '$cEmployeeID', '$cStatus', '$cNotes')";
   if(mysqli_query($con, $sql)){
       session_start();
       $_SESSION['create'] = "Customer added successfully.";
       header("Location: ../content/customers.php");
    } else{
        die("Something went wrong");
}

}

// handle the edit customer submissions
if (isset($_POST['edit'])) {
    //clean the posted update data
    $cName = mysqli_real_escape_string($con, $_POST['customer_name']);
    $cEmail = mysqli_real_escape_string($con, $_POST['customer_email']);
    $cPhone = mysqli_real_escape_string($con, $_POST['customer_phone']);
    $cTerritoryID = mysqli_real_escape_string($con, $_POST['territory_id']);
    $cEmployeeID = mysqli_real_escape_string($con, $_POST['employee_id']);
    $cStatus = mysqli_real_escape_string($con, $_POST['status']);
    $cNotes = mysqli_real_escape_string($con, $_POST['notes']);
    $id = mysqli_real_escape_string($con, $_POST['id']);

   // make sure phone is still unqiue
    if ($cPhone !== "") {

        $sql = "
            SELECT id 
            FROM customers WHERE phone = ? AND id != ?
            UNION ALL
            SELECT id 
            FROM leads WHERE phone = ?
            LIMIT 1
        ";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sis', $cPhone, $id, $cPhone);
        $stmt->execute();
         if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Phone number already exists.";
            header("Location: ../content/customers.php");
            exit;
        }
    $stmt->close();
    }

    // make sure email is still unique
    if ($cEmail !== "") {

        $sql = "
            SELECT id 
            FROM customers WHERE email = ? AND id != ?
            UNION ALL
            SELECT id 
            FROM leads WHERE email = ?
            LIMIT 1
        ";
        $stmt = $con->prepare($sql);
        $stmt->bind_param('sis', $cEmail, $id, $cEmail);
        $stmt->execute();
         if ($stmt->get_result()->num_rows > 0) {
            session_start();
            $_SESSION['not_unique'] = "Email already exists.";
            header("Location: ../content/customers.php");
            exit;
        }
    $stmt->close();
    }


// update the exisiting customer with the new data
    $sql ="UPDATE customers SET company_name='$cName', email='$cEmail', phone='$cPhone', cust_territory_id='$cTerritoryID', cust_assigned_employee_id='$cEmployeeID', status='$cStatus', notes='$cNotes' WHERE id='$id'";
   if(mysqli_query($con, $sql)){
      session_start();
       $_SESSION['edit'] = "Customer updated successfully.";
       header("Location: ../content/customers.php");
    } else{
        die("Something went wrong");
}
}

?>
