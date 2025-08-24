<?php

class AppConfig {
    private static $instance = null; // iss class ka obj store krne k liye ye singleton class h

    public string $DB_NAME;
    public string $DB_HOST;
    public string $DB_USER;
    public string $APP_NAME;
    public string $APP_URL;
    public string $FROM_EMAIL_ADDRESS;
    public string $DB_PASSWORD;
    public bool $APP_DEBUG = false;

    private function __construct() {}

    public static function getInstance(string $rootPath = "./"): self {
        //this method will return the instance of this class. Factory method (adv java)
        if(self::$instance === null) {
            self::$instance = new self();
        }
        self::loadEnv($rootPath);
        return self::$instance;
    }

    private static function loadEnv(string $rootPath): void {
        try {
            //function to load the .env from the composer and initialize variables for dbConnection
            $dotenv = Dotenv\Dotenv::createUnsafeImmutable($rootPath);
            $dotenv->load();

            $dotenv->required(['APP_DEBUG']);
            // this function makes it compulsory for the given element to be found else error
            self::$instance->APP_DEBUG = getenv('APP_DEBUG') !== "false";

            $dotenv->required(['FROM_EMAIL_ADDRESS', 'APP_URL', 'APP_NAME', 'DB_NAME', 'DB_HOST', 'DB_USER', 'DB_PASSWORD']);
            self::$instance->APP_NAME= getenv('APP_NAME');
            self::$instance->APP_URL= getenv('APP_URL');
            self::$instance->FROM_EMAIL_ADDRESS= getenv('FROM_EMAIL_ADDRESS');
            self::$instance->DB_HOST= getenv('DB_HOST');
            self::$instance->DB_NAME= getenv('DB_NAME');
            self::$instance->DB_USER= getenv('DB_USER');
            self::$instance->DB_PASSWORD= getenv('DB_PASSWORD');
        } catch (Exception $exception) {
            dd(
                self::$instance->APP_DEBUG ? $exception->getMessage() : "Unable to load config properly!"
            );
        }
    }
}
?>