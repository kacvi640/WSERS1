<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?t=<?= time(); ?>">
    <style>
        nav a{
            color: rgb(47, 42, 42);
            text-shadow: 1px 1px 2px #630101;
        }
    </style>
</head>
<title>Home</title>
<body>

<?php
   include_once("commonCode.php");
  ?> 
  <h2><?= $translations["HomePageWelcome"] ?></h2>
  <?php
   navigationBar("Home",$lang);
   ?>

</body>
</html>