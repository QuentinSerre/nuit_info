<?php
//######################################
//  BDD
//  Connexion a la base de donnees
//######################################

// import la class Database
require_once "./models/Database.php";
// instancier la classe database pour pouvoir l'utiliser
$database = new Database;
// se connecter a la bdd
$database->dbConnect();
?>

<!-- 
  //######################################
  //  TEMPLATE
  //  Structure minimale
  //######################################
-->
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- titre de votre page -->
  <title>Document</title>
  <!-- importation feuille de style -->
  <link rel="stylesheet" href="../stylesheets/stylesheet.css"> <!-- NE PAS ENLEVER -->
  <link rel="stylesheet" href="../stylesheets/layout.css">
  <!-- importation font (police d'ecriture) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>

<!-- corps de la page -->

<body>
  <!-- en-tete -->
  <header>
  </header>

  <!-- contenu -->
  <main>
    <section>
      <h1>Layout</h1>
      <p>Template d'une page php.</p>
    </section>
  </main>

  <!-- pied de page -->
  <footer>
  </footer>
</body>
<!-- importation javascript -->
<script src="../javascript/layout.js"></script>

</html>