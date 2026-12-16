<?php
session_start();

require_once("includes/dbConnect.php");
require_once("classes/authors.php");

if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hidden Bookshelf</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body class="container">
    <header>

        <nav> 
            <div>
                <div class="logo">
                    <img src="includes/images/logobook.png" alt="logo book">
                    <div class="logoWords">
                        <p>The<p>
                        <p>Hidden<p>
                        <p>Bookshelf<p>
                    </div>
                </div>
                <div>
            
                    <div class="navLinks">
                        <h3><a href="home.php">Home</a></h3>
                        <h3><a href="shop.php">Shop</a></h3>
                        <h3><a href="contact.php">Contact</a></h3>
                    </div>

                    <div class="loginLink">
                        <h3><a href="adminLogout.php">Logout</a></h3>
                    </div>
                </div>

            </div>


        </nav>

    </header>

    <div class="adminNav">

            <h1>Administrator Page</h1>
            <div class="adminLinks">
                    <h3><a href="insertBooksForm.php">Insert to Table</a></h3>
                    <h3><a href="viewBooksTable.php">View Table</a></h3>                
            </div>
    </div>
<?php
if($_SERVER["REQUEST_METHOD"] === "POST") {
    

$name  = trim($_POST["name"] ?? "");
$biography  = trim($_POST["biography"] ?? "");



$honeypot =  trim($_POST["website"] ?? "");


if ($honeypot !== "") {
    echo "<div class='confirmationstmt'> <h3>Something went wrong.</h3> <h4>Please try again</h4><div class='btn'> <a href='insertBooksForm.php'>Return to Form</a> </div></div>";

    exit;
}


if (hash_equals($_SESSION["token"], $_POST["token"])){

$author = new author($conn);

$errors = $author->addAuthor($name, $biography);

unset($_SESSION["token"]);
$_SESSION["token"] = bin2hex(random_bytes(32));

if(empty($errors)){
    echo "<div class='confirmationstmt'> <h3>The author has been successfully added to the database!</h3>
    <div class='btn'> <a href='insertAuthorsForm.php'>Return to Form</a> </div>
    </div>";
}else{
    echo "<div class='confirmationstmt'> <h3>The author wasn't added to the database. </h3> <h4>Please fix the following errors:</h4><ul>";

    foreach ($errors as $error) {
        
        echo "<li>$error</li>";     
    }
    echo "</ul><div class='btn'> <a href='insertAuthorsForm.php'>Return to Form</a> </div></div>";
}
}else{
    echo "<div class='confirmationstmt'> <h3> An error occurred. Please Try Again. </h3>
    <div class='btn'> <a href='insertAuthorsForm.php'>Return to Form</a> </div>
    </div>";
}
} else{
    echo "<div class='confirmationstmt'> An error occurred. Please Try Again.
    <div class='btn'> <a href='insertAuthorsForm.php'>Return to Form</a> </div>
    </div>";
    // exit("Invalid request.");
}





?>

<footer>
        <div>
            <div class="logo">
                <img src="includes/images/logobook.png" alt="logo book">
                <div class="logoWords">
                        <p>The<p>
                        <p>Hidden<p>
                        <p>Bookshelf<p>
                </div>
            </div>
            
            <div class="footerlinks">
                <div>
                    <h3><a href="home.php">Home</a></h3>
                    <h3><a href="shop.php">Shop</a></h3>
                    <h3><a href="contact.php">Contact</a></h3> 
                </div>
                
                <div>
                    <p>The Hidden Bookshelf © 2026</p>
                </div>
            </div>

            <div class="socialMedia">
                <img src="includes/images/instagram.png" alt="instagram logo" height="30px">
                <img src="includes/images/facebook.png" alt="facebook logo" height="30px">
            </div>
        </div>
    </footer>
</body>
</html>