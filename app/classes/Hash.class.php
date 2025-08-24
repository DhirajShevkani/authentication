<?php

class Hash {
    static public function make(string $plainText):string { //converts simple string to hashed string
        return password_hash($plainText, PASSWORD_BCRYPT);
    }

    static public function verify(string $password, string $hashedPassword): bool { //verify's if the hashed string is equal to the simple string for pw matching
        return password_verify($password, $hashedPassword);
    }

    static public function generateToken(int $userId = 0) { //generates token to pass userId in the link for reset pw
        return hash('sha256', "$userId". random_bytes(10) . getCurrentTimeInMillis() . strrev($userId) . random_bytes(10));
    }
}
?>