<?php
class Environment {
    private static string $environment = 'development';
    // public function __contruct(){
    //     $config = parse_ini_file('config.ini');
    //     $environment = $config['environment'];
    // }
     
    public static function inDebugMode(): bool {
        return self::$environment === 'development';
    }
}

// ye file check krega ki humara jo product h voh konse mode pr h dev ki production. agr dev pr h toh voh hume jo detailed sql error btayega nhi toh simple words me btayega