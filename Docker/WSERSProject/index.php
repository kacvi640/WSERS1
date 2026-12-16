<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css?t=<?= time(); ?>">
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
   <img src="images/welcome.png" width="500" height="300" id="welcome">

</body>
</html>