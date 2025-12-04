<?php

require_once "./models/Database.php";

// connect database
$db = new Database;
$database = $db->dbConnect();

$sqlQuery = 'SELECT * FROM test';
$recipesStatement = $database->prepare($sqlQuery);
$recipesStatement->execute();
$customers = $recipesStatement->fetchAll();

var_dump($customers);

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Index</title>
  <!-- import stylesheets-->
  <link rel="stylesheet" href="./stylesheets/stylesheet.css">
  <!-- import google font -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
  <!-- & symbols -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" />
</head>

<body>
  <!-- header -->
  <header>
  </header>

  <!-- content -->
  <main>

  </main>

  <!-- footer -->
  <footer>
  </footer>
</body>
<!-- import jquery -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

</html>