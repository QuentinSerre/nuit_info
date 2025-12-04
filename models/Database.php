<?php

class Database
{
  private $dbHost, $dbName, $dbUser, $dbPasswd;

  public function __construct()
  {
    $this->dbHost = 'localhost';
    $this->dbName = 'db_nuit_info';
    $this->dbUser = 'root';
    $this->dbPasswd = '';
  }

  // connect to database
  public function dbConnect()
  {
    try {
      $db = new PDO('mysql:host=' . $this->dbHost . ';dbname=' . $this->dbName, $this->dbUser, $this->dbPasswd);
      return $db;
    } catch (PDOException $e) {
      echo "Erreur avec la BDD : " . $e->getMessage();
      exit;
    }
  }
}
