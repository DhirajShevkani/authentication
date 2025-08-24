<?php

require_once('./app/init.php');

$error = false;
$errorBox;
if (isset($_POST['login'])) {
    if (Auth::signin($connection, $_POST['username'], $_POST['password'])) {
        if(isset($_POST['rememberme'])) {
            $userToken = Token::createRememberMeToken($connection, Auth::user()['id']);
            setcookie("remember_me", $userToken->token, strtotime(date('Y-m-d H:i:s') . Token::EXPIRY_TIME[Token::TYPES['REMEMBER_ME']]));
        }
        // MINE:
        // if (isset($_POST['rememberme'])) {
        //     setcookie($_POST['username'],$_POST['password'], time() + 120);
        // }
        redirect('secure-page.php');
        $error = false;
    } else {
        // dd('Wrong username/ password');
        // HOMEWORK
        $error = true;
    }
}
if(accessSecurePage($connection)) {
    redirect('secure-page.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auth | Login</title>

    <!-- CUSTOM STYLE -->
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/responsive.css">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

</head>

<body>
    <div class="container">
        <div class="d-grid grid-cols-2 main-container">
            <!-- VISUAL CONTAINER STARTS -->
            <div class="visual-container bg-primary d-flex flex-column flex-center">
                <h2 class="visual-container__title">
                    Step into a visual login experience like never before.
                </h2>
                <p class="visual-container__subtitle">
                    Unlock a world of secure access. Safeguarding your data with our robust authentication system.
                </p>
                <img src="images/login.svg" alt="login image" class="img-responsive visual-container__image">
            </div>
            <!-- VISUAL CONTAINER ENDS -->
            <!-- FORM CONTAINER STARTS -->
            <div class="form-container d-flex flex-column">
                <h2 class="form-container__title">Welcome Back!</h2>
                <p class="form-container__subtitle">
                    Enter your details to access your account
                </p>
                <!-- FORM STARTS -->
                <form action="<?= $_SERVER['PHP_SELF']; ?>" method="POST" class="mt-3">
                    <?php if ($error) : ?>
                        <div class="row display-block">
                            <div class="materialert error">
                                <div class="material-icons">error_outline</div>
                                Wrong Username/ Password
                                <button type="button" class="close-alert">×</button>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="input-container d-flex flex-column">
                        <label for="username" class="input-label">Username</label>
                        <input type="text" name="username" id="username" class="input-field" placeholder="Enter your username" value="<?= old($_POST, 'username'); ?>">
                        <!-- <span class="error-message" id="usernameError">inavlid username</span> -->
                    </div>
                    <div class="input-container d-flex flex-column">
                        <label for="password" class="input-label">Password</label>
                        <input type="password" name="password" id="password" class="input-field" placeholder="Enter your password" value="<?= old($_POST, 'password'); ?>">
                        <!-- <span class="error-message" id="passwordError">inavlid password</span> -->
                    </div>
                    <div class="input-container d-flex flex-space-between">
                        <div class="d-flex items-center">
                            <input type="checkbox" name="rememberme" id="rememberme" class="checkbox">
                            <p class="rememberme-text">Remember me</p>
                        </div>
                        <p class="forgot-password"><a href="forgot-password.php">Forgot Password?</a></p>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary">Login</button>
                </form>
                <!-- FORM ENDS -->
                <p class="create-account">Don't have an account? <a href="register.php" class="text-primary">Create account</a></p>
            </div>
            <!-- FORM CONTAINER ENDS -->
        </div>
    </div>
</body>

</html>