<?php

class Database
{
    private $host = "db.3wa.io";
    private $dbname = "alidahmany_transport";
    private $username = "alidahmany";
    private $password = "c83bfa96087d706e61ae364bfa3d4d83";
    public $conn;

    public function connect()
    {
        try {
            $pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->username,
                $this->password
            );

            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            return $pdo;

        } catch (PDOException $e) {
            die("Erreur de connexion : " . $e->getMessage());
        }
    }
}
?>