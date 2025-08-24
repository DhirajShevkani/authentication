<?php
define("USER_KEY", "logged_in_user"); //macro
class Auth {
    public static function signin(DatabaseConnection $connection, string $username, string $password): bool {
        $user = User::findByUsername($connection, $username);//get user
        // dd($user);
        if($user) { //agr user hai toh match pw
            $dbPassword = $user['password'];
            if(Hash::verify($password, $dbPassword)) {
                self::setLoggedInUser($user); //user ko loggedIn set kr rhe h
                return true;
            }
        }
        return false;
    }

    public static function setLoggedInUser(array $dbUser) {
        $_SESSION[USER_KEY] = $dbUser; //jo logged in user h uski details
    }

    public static function user(): mixed {
        if(isset($_SESSION[USER_KEY])) { //checks if user is still logged on every page for the session
            return $_SESSION[USER_KEY];
        }
        return null;
    }

    public static function logout(): void {
        setcookie('remember_me', "", time() - 120);
        unset($_SESSION[USER_KEY]);
    }
}
?>