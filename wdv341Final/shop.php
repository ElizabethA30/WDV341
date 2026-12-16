<?php 
    require_once("includes/dbConnect.php");
    require_once ("classes/books.php");
    require_once ("classes/authors.php");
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



        <?php

    $book = new book($conn);

    $books = $book->getAllBooks();

    if (count($books) == 0) {
        echo "<div class='error'> No Event Found. Please try again.</div>";
    } else {
         foreach ($books as $bookRecord){
            echo "<div class='bookListing'>";

            echo "<div class='bookimage'> <img  src='includes/imageUploads/" . htmlspecialchars($bookRecord["Image_File_Name"]) . "'height='225px' width='146px'></div>";

            echo "<div class='bookDetails'>";

            echo "<div class='title'>" . htmlspecialchars($bookRecord["Title"]) . "</div>";

            $author = new author($conn);

            $authors = $author->getAllAuthors();

                $AuthorID = $bookRecord["Author_ID"];
                
                 foreach ($authors as $author){
                    if($AuthorID === $author["Author_ID"]){               
                    echo "<div class='authorName'> by " . htmlspecialchars($author["Name"]) . "</div>";}
                }

                echo "<div class='price'>$" . htmlspecialchars($bookRecord["Price"]) . "</div>";

                echo "<div class='genre'>" . htmlspecialchars($bookRecord["Genre"]) . "</div>";

            echo "</div>";

                
        
echo "<div class='summarySection'>";

            $fullSummary = htmlspecialchars($bookRecord["Summary"]);
            
            $preview = mb_strimwidth($fullSummary, 0, 378);

            echo "<div class='summary'>" . $preview . "...</div> 

             <span class='more-text' style='display: none;'>" . nl2br(mb_substr($fullSummary, 378)) . "</span> 
             
             <a class='readMoreBtn' onclick='toggleText(this)'>Read More</a></div></div>";
   
        }
          
    }

        ?>
        
    <script>
        function toggleText(btn) {
            const moreText = btn.previousElementSibling;
            const isHidden = moreText.style.display === 'none';
            moreText.style.display = isHidden ? 'inline' : 'none';
            btn.textContent = isHidden ? 'Read Less' : 'Read More';
        }
    </script>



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
                    <p>The Hidden Bookshelf © 
                        <?php echo date("Y")?>
                    </p>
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