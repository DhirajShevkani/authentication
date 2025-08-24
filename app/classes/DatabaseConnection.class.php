<?php
// var_dump($config);
class DatabaseConnection {
    private ?PDO $pdo = null; //it is nullable toh isilie ?
    // private string $host;
    // private string $username;
    // private string $password;
    // private string $db;
    public function __construct(private AppConfig $config) 
    {
        // $config = parse_ini_file('config.ini');
        // $this->host = $config['host'];
        // $this->username = $config['username'];
        // $this->password = $config['password'];
        // $this->db = $config['database'];
        $this->connect();
    }

    private function connect(): void {
        try {
            // $dsn = "mysql:host={$this->host};dbname={$this->db}";
            // $this->pdo = new PDO($dsn, $this->username, $this->password);
            // if(Environment::inDebugMode()) { 
            //     $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // }
        // } catch(PDOException $e) {
        //     die(Environment::inDebugMode() ? $e->getMessage() : "Some error while connectiong to database!");
        // }

            $dsn = "mysql:host={$this->config->DB_HOST};dbname={$this->config->DB_NAME}";
            $this->pdo = new PDO($dsn, $this->config->DB_USER, $this->config->DB_PASSWORD);
            if($this->config->APP_DEBUG) {  //checks if production mode or dev mode
                $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); //makes the pdo set to errormode to listen to errors
            }
        } catch(PDOException $e) {
            die($this->config->APP_DEBUG ? $e->getMessage() : "Some error while connectiong to database!");
        }
    }

    public function getPdo():PDO {
        return $this->pdo;
    }

}
?>