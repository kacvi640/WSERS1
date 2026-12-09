<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css?t=<?= time(); ?>">
</head>

<body>

    <div id="mainPage">
        <?php
        include_once("commonCode.php");
        ?><h1><?= $translations["ContactBtn"] ?></h1>
        <?php
        navigationBar("Contact",$lang);
        ?>
        <div class="mainPageContent">

        <h3 ><?= $translations["ContactEmail"] ?> NailShop@gmai.com</h3>
        <h3 ><?= $translations["ContactPhone"] ?> +352 661 761 865</h3>
        <h3><?= $translations["ContactAddress"] ?> 27 Rue du Luxembourg, L-4323 Luxembourg</h3>
        </div>  
    </div>
</body>

</html>