<?php

// Database class manages connection to MySQL
class Database{

    // database server
    private $host = "localhost";

    // database name
    private $dbname = "local_store";

    // database username
    private $username = "root";

    // database password (xampp default empty)
    private $password = "";

    // variable to hold connection
    public $conn;

    // function that creates the connection
    public function connect(){

        // create PDO connection
        $this->conn = new PDO(
            "mysql:host=".$this->host.";dbname=".$this->dbname,
            $this->username,
            $this->password
        );

        // return connection
        return $this->conn;

    }

}

?>