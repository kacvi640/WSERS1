<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css?t=<?= time(); ?>">
</head>

<body>
   
        <?php
        include_once("commonCode.php");
        ?><h1><?= $translations["RegisterBtn"] ?></h1>
        <?php
        navigationBar("Register",$lang);
        ?>
        <?php
        
        if (isset($_POST["username"],$_POST["emailaddress"],$_POST["fullName"],$_POST["age"],$_POST["gender"])){
            print("We are processing your request!");
            $fielUsers = fopen("users.csv", "r");

            $NewUserData = $_POST["username"].";".$_POST["emailaddress"].";".$_POST["fullName"].";".$_POST["age"].";".$_POST["gender"]."\n";
            fputs($fielUsers, $NewUserData);
            print ("Done! We saved your data.");
        }
        else{
        ?>
        <h1>Registration form</h1>
        <form method="POST" id="registrationForm">
            <div>Username: <input type="text" name="emailAddress"></div>
            <div>Your email address: <input type="text" name= ""emailAddress></div>
            <div>Your full name: <input type="text" name="fullName"></div>
            <div>Your age: <input type="number" name="age"></div>
            <div>Genger: <select name="gender">
                        <option>Male</option>
                        <option>Female</option>
                    </select><br></div> 
        <button type="submit"> Register </button>
        </form>
        <?php
        }
        ?>
       
</body>

</html>