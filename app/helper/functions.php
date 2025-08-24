<?php

function dd($data) {
    die(var_dump($data));
}

function redirect(string $url) {
    header("Location: $url");
}

function old($collection, $key, $default = "") {
    return isset($collection[$key]) ? $collection[$key] : $default;
}

function getCurrentTimeInMillis() {
    return round(microtime(true) * 1000);
}

function accessSecurePage(DatabaseConnection $connection): bool {
    if(isset($_COOKIE['remember_me'])) {
        $remembermeToken = $_COOKIE['remember_me'];
        $tokenData = Token::isValidRememberMeToken($connection, $remembermeToken);
        if($tokenData) {
            $userId = $tokenData['user_id'];
            $user = User::find($connection, $userId);
            Auth::setLoggedInUser($user);
            return true;
        }
    }
    return false;
}
?>