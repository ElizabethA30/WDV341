<?php 
    session_start();

    require_once("includes/dbConnect.php");
    require_once("includes/upload.php");
    require_once ("classes/books.php");

    $message = $_GET['message'] ?? '';

        if (empty($_SESSION["token"])) {
            $_SESSION["token"] = bin2hex(random_bytes(32));
        }

        if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }

    $ISBN = $_GET['ISBN'] ?? '';

    $book = new book($conn);

    $bookRecord = $book-> getBookToUpdate($ISBN);


    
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

<div class="insertForm">    
    <form class="formInsertLayout" action="processUpdateBook.php" method="post">
        <div class="ISBN">
            <label for="ISBN">ISBN: </label>
            <input type="text" name="ISBN" id="ISBN" value="<?php echo $bookRecord["ISBN"] ?>">
        </div>

        <div class="title">
            <label for="title">Title: </label>
            <input type="text" name="title" id="title" value="<?php echo $bookRecord["Title"] ?>">
        </div>

        <div class="price">
            <label for="price">Price:</label>
            <input type="number" step="any" name="price" id="price" value="<?php echo $bookRecord["Price"] ?>">
        </div>

        <div class="genre">
            <label for="genre">Genre: </label>
            <input type="text" name="genre" id="genre" value="<?php echo $bookRecord["Genre"] ?>">
        </div>

        <div class="publish_date">
            <label for="publish_date">Publish_Date: </label>
            <input type="date" name="publish_date" id="publish_date" value="<?php echo $bookRecord["Publish_Date"] ?>">
        </div>

        <div class="summary">
            <label for="summary">Summary: </label>   
            <textarea  name="summary" rows="5" cols="20" id="summary"><?php echo $bookRecord["Summary"] ?></textarea>
        </div>

        <div class="season_favorite">
            <label for="season_favorite">Season_Favorite: </label>
            <input type="number" name="season_favorite" id="season_favorite" value="<?php echo $bookRecord["Season_Favorite"] ?>">
        </div>

        <div class="book_of_the_week">
            <label for="book_of_the_week">Book_of_the_Week: </label>
            <input type="number" name="book_of_the_week" id="book_of_the_week" value="<?php echo $bookRecord["Book_of_the_Week"] ?>"> 
        </div>

        <div class="author_ID">
            <label for="author_ID">Author_ID: </label>
            <input type="number" name="author_ID" id="author_ID" value="<?php echo $bookRecord["Author_ID"] ?>">
        </div>

        <div class="image_file_name">
            <label for="image_file_name">Image_File_Name:</label>
            <input type="text" name="image_file_name" id="image_file_name" value="<?php echo $bookRecord["Image_File_Name"] ?>">
        </div>

        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

        <div style="display:none;">
            <label for="">Website</label>
            <input type="text" name="website" id="website">
        </div>

        <button class="addBookBtn" type="submit"> Update Book Record</button>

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