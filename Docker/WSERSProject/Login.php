<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link rel="stylesheet" href="style.css?t=<?= time(); ?>">
</head>

<body>
        <?php
        include_once("commonCode.php");
        ?><h1><?= $translations["LoginBtn"] ?></h1>
        <?php
        navigationBar("Login",$lang);
        ?>
         <?php
        if (isset($_GET["username"])) {
            print "Hello " . $_GET["username"];
        } else {
        ?>
            <form method="GET">
                <?= $translations["ContactBtnAsk"] ?> <input type="text" name="username">
                <?= $translations["ContactBtnPasw"] ?> <input type="password" name="psw">
                <button type="submit"><?= $translations["ContactBtnData"] ?></button>
            </form>
        <?php
        }
        ?>
</body>

</html>