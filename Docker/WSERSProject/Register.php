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
            $userisOkToBeCreated = true;
            $fileUsers = fopen("users.csv", "r");

            while(!feof($fileUsers)){
                $anotherUser = fgets($fileUsers);
                $userDataArrays = explode(";", $anotherUser);
            
            if(count($userDataArrays) == 5){
                print($userDataArrays[0] . "<br>");
                if($_POST["username"] == $userDataArrays[0]){
                    $userisOkToBeCreated = false;
                    break;
                }
            }
        }
        if($userisOkToBeCreated){
            $fileUsers = fopen("users.csv","a");
            $NewUserData = $_POST["username"].";".$_POST["emailaddress"].";".$_POST["fullName"].";".$_POST["age"].";".$_POST["gender"]."\n";
            fputs($fileUsers, $NewUserData);
            print ("Done! We saved your data.");
        }
        else{
            print("Sorry. Username is already taken!");
            }
        }
        else{
        ?>
        <h1><?= $translations['RegistrationForm'] ?></h1>
        <form method="POST" id="registrationForm">
            <div><?= $translations['Username'] ?><input type="text" name="userName"></div>
            <div><?= $translations['YourEmailAddress'] ?> <input type="text" name= ""emailAddress></div>
            <div><?= $translations['FullName'] ?><input type="text" name="fullName"></div>
            <div><?= $translations['YourAge'] ?><input type="number" name="age"></div>
            <div><?= $translations['Password'] ?><input type="password" name="password"></div>
            <div><?= $translations['RepeatPassword'] ?><input type="password" name="repeatPassword"></div>
            <div><?= $translations['Gender'] ?><select name="gender">
                        <option><?= $translations['Male'] ?></option>
                        <option><?= $translations['Female'] ?></option>
                        </select><br></div> 
        <button type="submit"> <?= $translations['Register'] ?> </button>
        </form>
        <?php
        }
        ?>
       
</body>

</html>