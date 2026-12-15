<?php 
    session_start();

    require_once("includes/dbConnect.php");
    require_once("includes/functions.php");

    $message = $_GET['message'] ?? '';

    if($_SERVER["REQUEST_METHOD"] === "POST") {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
    if(log_in($username, $password)){
        header("Location: insertBooksForm.php?message=Welcome Back");
        exit;
    }else {
        header("Location: adminLogin.php?message=Invalid Login. Please Try Again.");
    };
    }

    if(!empty($_SESSION['validUser'])){
            header("Location: insertBooksForm.php");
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
                        <h3><a href="adminLogin.php">Login</a></h3>
                    </div>
                </div>

            </div>
        </nav>

    </header>

<div class="adminLogin">
<h3>Administrator Login</h3>

<form action="adminLogin.php" method="post">
        <div class="username">
            <input  type="text" name="username" placeholder="USERNAME">
        </div>

        <div class="password">
            <input  type="password" name="password" placeholder="PASSWORD">
        </div>

        <?php 
            if($message){
                echo "<h4 class='messageTables'>$message</h4>";
            }
        ?>

        <div class="loginButton">
                <input type="submit" name="Login">
        </div>
</form>
</div>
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