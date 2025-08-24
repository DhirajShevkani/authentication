<?php
    require_once("./app/init.php");
    $error = false;
    if(Auth::user()) {
        dd("You are already loggen in");
    }
    if(isset($_POST['reset'])) {
        $email = $_POST['email'];
        $user = User::findByEmail($connection, $email);
        if($user) {
            $token = Token::createForgotPasswordToken($connection, $user['id']);

            if($token) {
                $mail = Mail::getMailer($config->FROM_EMAIL_ADDRESS, $config->APP_NAME);
                $mail->addAddress($user['email']);
                $mail->Subject = "Password Recovery!";
                $mail->Body = <<<MAIL_BODY
                    <p>Use the below link to reset your password!</p>
                    <p><a href='{$config->APP_URL}/reset-password.php?t={$token->token}'>Click Here</a></p>
                MAIL_BODY;
                if($mail->send()) {
                    dd("Please check your inbox for the reset steps!");
                } else {
                    dd("Issue with sending mail!");
                }
            } else {
                dd("Error while creating reset link, please try again in sometime!");
            }
        } else {
            $error = true;
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password</title>
    <link rel="stylesheet" href="styles/general.css">
    <link rel="stylesheet" href="styles/main.css">
    <link rel="stylesheet" href="styles/responsive.css">
</head>
<body>
    <div class="d-flex flex-center forgot-container">
        <div class="forgot-card d-flex flex-center flex-column">
            <img src="/images/Lock.svg" alt="" class="img-responsive">
            <h2 class="form-container__title">Forgot Password ?</h2>
            <p class="text-center forgot-info mt-1">Enter the email address associated with your account, and we'll send you a link to reset your password.</p>

            <!-- FORM CONTAINER STARTS -->
            <div class="forgot-form">
                <!-- FORM STARTS -->
                <form action="<?=$_SERVER['PHP_SELF'];?>" method="POST" class="mt-3">
                    <div class="input-container d-flex flex-column">
                        <label for="email" class="input-label">Email</label>
                        <input type="text" name="email" id="email" class="input-field" placeholder="Enter your email">
                        <?php if($error): ?>
                            <span class="error-message" id="emailError">inavlid email</span>
                        <?php endif; ?>
                    </div>
                    <button type="submit" name="reset" class="btn btn-primary">Send Reset Link</button>
                </form>
                <!-- FORM ENDS -->
                <p class="create-account">Never mind <a href="login.php" class="text-primary">Take me back to login</a></p>
            </div>
            <!-- FORM CONTAINER ENDS -->
        </div>
    </div>
</body>
</html>