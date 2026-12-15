<?php 
    require_once("includes/dbConnect.php");
    require_once("classes/books.php");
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

    <div>

        <div class="banner-container">

            <img src="includes/images/booksbackground.jpg" alt="book">

            <div class="img-overlay"></div>

            <div class="text-overlay">
                <div>
                    <p>Welcome to The Hidden Bookshelf! We are an online second hand bookstore that wants to help you find your next book! We have some specific books we recommend below but you can also browse the shop page to learn more about each book! Reach out to us if you have any questions or want a specific recommendation. </p>
                </div>

                <div>
                    <h3><a href="shop.php">Browse</a></h3>
                </div>

            </div>

        </div>

        <div class="featured">
            <div class="newRelease">
                <h3>New Releases</h3>
                <?php 
                $book = new book($conn);

                $fileName = $book->newRelease();

                echo '<img src="includes/imageUploads/' . htmlspecialchars($fileName) . '" alt="Book of the Week">';      
                ?>

                <h3><a href="shop.php">Browse</a></h3>    
            </div>

            <div class="bookOfWeek">
                <h3>Book of the Week</h3>
            <?php 
                // $sql = "SELECT Image_File_Name FROM books
                // WHERE Book_of_the_Week = TRUE 
                // LIMIT 1";
                // $stmt = $conn->prepare($sql);
                // $stmt->execute();
                $book = new book($conn);

                $fileName = $book->bookOfWeek();

                echo '<img src="includes/imageUploads/' . htmlspecialchars($fileName) . '" alt="Book of the Week">';
                
            ?>
                <h3><a href="shop.php">Browse</a></h3>
            </div>
        </div>

        <div class="seasonalSection"> 
            <div class="seasonTitle">
                <h3>Season Favorites</h3>
            </div>
                <div class="seasonFavs">
                    
                    <?php 
                    $seasonFavorites = $book->seasonFavorites(); 

                    if (count($seasonFavorites) == 0) {
                        echo "<div class='error'> No Images Found. Please try again.</div>";
                        
                    } else {
                        foreach ($seasonFavorites as $seasonFavorite){
        
                        echo "<div class='seasonBooks'>
                        <img src='includes/imageUploads/" . $seasonFavorite . "' alt='Season Favorite'>
                        </div>";
                        }
                    }
                     ?>
    
                    
                </div>
            <div class="seasonButton">
                <h3><a href="shop.php">Browse</a></h3>
            </div>
        </div>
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