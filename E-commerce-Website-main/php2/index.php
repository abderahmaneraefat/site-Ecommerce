<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>home</title>
</head>
<body>
    
<?php
//////////////////////////////////////////////////////////////////////////////////////////////////
if (isset($_POST['login'])) {
    // Start output buffering
    ob_start();
    
    // Redirect to login page
    header('Location: user/login.php');
    
    // End output buffering and flush the buffer
    ob_end_flush();
    exit(); // Ensure script execution stops after redirection
} elseif (isset($_POST['signup'])) {
    // Start output buffering
    ob_start();
    
    // Redirect to signup page
    header('Location: user/signup.php');
    
    // End output buffering and flush the buffer
    ob_end_flush();
    exit(); // Ensure script execution stops after redirection
}
?>
<fieldset>
    <legend>user</legend>
    <form method="post">
        <button type="submit" name="login">Login</button>
        <button type="submit" name="signup">Signup</button>
    </form>
</fieldset>
<?php
//////////////////////////////////////////////////////////////////////////////////////////////////
if (isset($_POST['adm'])) {
    // Start output buffering
    ob_start();
    
    // Redirect to login page
    header('Location: admin/index.php');
    
    // End output buffering and flush the buffer
    ob_end_flush();
    exit(); // Ensure script execution stops after redirection
} elseif (isset($_POST['d-from-bd'])) {
    // Start output buffering
    ob_start();
    
    // Redirect to login page
    header('Location: admin/datafrombd.php');
    
    // End output buffering and flush the buffer
    ob_end_flush();
    exit(); // Ensure script execution stops after redirection
} 
?>
<fieldset>
    <legend>admin</legend>
    <form method="post">
        <button type="submit" name="adm">Page admin</button>
        <button type="submit" name="d-from-bd">data frm bd</button>
    </form>
</fieldset>

</body>
</html>