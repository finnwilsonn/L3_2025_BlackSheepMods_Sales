<?php

// start session
session_start();

// get any errors from the session
$errors = [
    'login' => isset($_SESSION['login_error']) ? $_SESSION['login_error'] : '',
];

// clear session values so errors don't keep showing up
session_unset();

// show error message if there is one
function showError($error) {
    return !empty($error) ? "<p class='error-message'>$error</p>" : '';
}

?>

<?php include '../content/header.php'; ?>
<?php include '../content/footer.php'; ?>

<!-- escape back to home page -->
<button class="back-btn" onclick="window.location.href='../content/home.php'">
    <span class="material-symbols-sharp">arrow_back</span>
    <span>Back to Home</span>
</button>

<login-body>
    <div class="login-container">
        <!-- login form -->
        <div class="form-box active" id="login-form">
            <form action="login_register.php" method="post">
                <h2>Login</h2>
                <?= showError($errors['login']); ?>
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" name="login">Login</button>
            </form>
    </div>
    </div>
</login-body>
