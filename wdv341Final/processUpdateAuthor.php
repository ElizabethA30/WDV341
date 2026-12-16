<?php
session_start();

    require_once("includes/dbConnect.php");
    require_once ("classes/authors.php");


        if (empty($_SESSION["token"])) {
            $_SESSION["token"] = bin2hex(random_bytes(32));
        }

        if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }


if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $Author_ID = trim($_POST["Author_ID"] ?? "");
        $name  = trim($_POST["name"] ?? "");
        $biography = trim($_POST["biography"] ?? "");

        $honeypot =  trim($_POST["website"] ?? "");


if ($honeypot !== "") {

header("Location: updateAuthor.php?Author_ID=" . urlencode($Author_ID) . " &message=Something went wrong. Please try again.");
}


if (hash_equals($_SESSION["token"], $_POST["token"])){

$author = new author($conn);

$success = $author -> updateAuthor($Author_ID, $name, $biography);

if($success){
    header("Location: updateAuthor.php?Author_ID=" . urlencode($Author_ID) . " &message=Author Updated Successfully");
    
}else {
    header("Location: updateAuthor.php?Author_ID=" . urlencode($Author_ID) . " &message=Author Updated Unsuccessfully");
    
}
    }
}
?>