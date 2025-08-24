<?php
session_start();
$app = __DIR__; //ye humare pc pr current jo folder h main uska path dega. absolute path

require_once "{$app}/helper/functions.php";
require_once("{$app}/../vendor/autoload.php");
require_once("{$app}/classes/Mail.class.php");
require_once("{$app}/classes/Hash.class.php");
require_once("{$app}/classes/AppConfig.class.php");
require_once("{$app}/classes/ErrorHandler.class.php");
require_once("{$app}/classes/Environment.class.php");
require_once("{$app}/classes/DatabaseConnection.class.php");
require_once("{$app}/classes/QueryBuilder.class.php");
require_once("{$app}/classes/Validator.class.php");
require_once("{$app}/classes/User.class.php");
require_once("{$app}/classes/Auth.class.php");
require_once("{$app}/classes/Token.class.php");

$config = AppConfig::getInstance();
$connection = new DatabaseConnection($config);
$validator = new Validator($connection, $config->APP_DEBUG);
User::migrate($connection, $config->APP_DEBUG);
Token::migrate($connection, $config->APP_DEBUG);
