<?php
require_once("./app/init.php");

//Check if you are landing withour token
if (!isset($_GET['t']) && !isset($_POST['t'])) {
    dd("How the hell you landed on this page?");
}

if (isset($_GET['t'])) {
    $t = $_GET['t'];
} else {
    $t = $_POST['t'];
}

$tokenData = Token::isValidForgotPasswordToken($connection, $t);
if (!$tokenData) {
    dd("Your link has been expired! Please generate a new one!");
}

if (isset($_POST['reset'])) {
    $newPassword = $_POST['newpassword'];
    $confirmPassword = $_POST['confirmpassword'];
    $data['password'] = $newPassword;
    $result = User::updatePassword($connection, $tokenData['user_id'], $data);
    if ($result) {
        Token::deleteForgotPasswordToken($connection, $tokenData['user_id']);
        $user = User::find($connection,  $tokenData['user_id']);
        Auth::setLoggedInUser($user);
        redirect('secure-page.php');
    } else {
        dd("Some issue in updating password");
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth | Reset Password</title>

    <!-- CUSTOM STYLE -->
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/responsive.css">
</head>

<body>
    <div class="container">
        <div class="d-grid grid-cols-2 main-container">
            <!-- VISUAL CONTAINER STARTS -->
            <div class="visual-container bg-primary d-flex flex-column flex-center">
                <img src="images/reset-password.svg" alt="login image" class="img-responsive visual-container__image">
            </div>
            <!-- VISUAL CONTAINER ENDS -->
            <!-- FORM CONTAINER STARTS -->
            <div class="form-container d-flex flex-column">
                <h2 class="form-container__title">Reset Password!</h2>
                <!-- FORM STARTS -->
                <form action="<?= $_SERVER['PHP_SELF']; ?>" method="POST" class="mt-3">
                    <div class="input-container d-flex flex-column">
                        <input type="hidden" name="t" value="<?= $t; ?>">
                        <label for="newpassword" class="input-label">New Password</label>
                        <input type="password" name="newpassword" id="newpassword" class="input-field" placeholder="Enter your new password">
                        <!-- <span class="error-message" id="newPasswordError">inavlid new password</span> -->
                    </div>
                    <div class="input-container d-flex flex-column">
                        <label for="confirmpassword" class="input-label">Confirm Password</label>
                        <input type="password" name="confirmpassword" id="confirmpassword" class="input-field" placeholder="Enter your confirm password">
                        <!-- <span class="error-message" id="newPasswordError">inavlid confirm password</span> -->
                    </div>
                    <button type="submit" name="reset" class="btn btn-primary">Reset Password</button>
                </form>
                <!-- FORM ENDS -->
            </div>
            <!-- FORM CONTAINER ENDS -->
        </div>
    </div>
</body>

</html>