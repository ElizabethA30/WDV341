<?php 
    session_start();
        if (empty($_SESSION["token"])) {
            $_SESSION["token"] = bin2hex(random_bytes(32));
        }

    require_once("includes/dbConnect.php");
    require_once("includes/upload.php");
    require_once ("classes/authors.php");

    $message = $_GET['message'] ?? '';

    if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }

    $Author_ID = $_GET['Author_ID'] ?? '';

    $author = new author($conn);

    $authorRecord = $author-> getAuthorToUpdate($Author_ID);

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
            if($message){
                echo "<h2 class='messageBookForm'>$message</h2>";
            }
        ?>

<div class=insertTabLinks>
    <a class="booksTab" href="insertBooksForm.php">Books</a>
    <a class="authorsTab" href="insertAuthorsForm.php">Authors</a>
</div>

<div class="insertForm authorForm">    
    <form class="formLayout" action="processUpdateAuthor.php" method="post">
        <div class="Author_ID" >
            <input type="hidden" name="Author_ID" value="<?php echo $authorRecord["Author_ID"] ?>">
        </div>

        <div class="author_name">
            <label>Author Name: </label>
            <input type="text" name="name" value="<?php echo $authorRecord["Name"] ?>">
        </div>

        <div class="biography">
            <label>Biography:</label>
            <textarea  name="biography" rows="5" cols="20"><?php echo $authorRecord["Biography"] ?></textarea>
        </div>


        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

        <div style="display:none;">
            <label for="">Website</label>
            <input type="text" name="website" id="website">
        </div>

        <button type="submit" class="addAuthorBtn"> Update Author</button>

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