<!DOCTYPE html>
<?php 
    session_start();

    require_once("includes/dbConnect.php");
    require_once("includes/upload.php");
    require_once ("classes/books.php");

    if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }

        $message = $_GET['message'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>The Hidden Bookshelf</title>

    <link rel="stylesheet" href="css/style.css">
</head>
<body class="tableContainer">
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
                    <h3><a href="">View Table</a></h3>                
            </div>
</div>

<div class=viewTabLinksBooks>
    <a class="booksTab" href="viewBooksTable.php">Books</a>
    <a class="authorsTab" href="viewAuthorsTable.php">Authors</a>
</div>


<div class="viewBooksTable">    
    
    <?php 
            if($message){
                echo "<h2 class='messageTables'>$message</h2>";
            }
        ?>

    <?php

    
    $book = new book($conn);

    $books = $book->getAllBooks();

    if (count($books) == 0) {
        echo "<div class='messageTables'><h2> No Books Found. Please try again.</h2></div>";
    } else {
    ?>

        
        <div class="booksTableContainer">
            <table class="booksTable">
                <colgroup>
                    <col style="width: 10%;">
                    <col style="width: 8%;"> <!-- Larger column -->
                    <col style="width: 5%;">
                    <col style="width: 6%;">
                    <col style="width: 8%;">
                    <col style="width: 25%;">

                    <col style="width: 8%;">
                    <col style="width: 8%;">
                    <col style="width: 8%;">
                    <col style="width: 10%;">
                    <col style="width: 15%;">
                    <col style="width: 10%;">
                    <col style="width: 10%;">
                </colgroup>
                <thead>
                   <tr>
                        <th>ISBN</th>
                        <th>Title</th>
                        <th>Price</th>
                        <th>Genre</th>
                        <th>Publish_Date</th>
                        <th>Summary</th>
                        <th>Author_ID</th>
                        <th>Season_Favorite</th>
                        <th>Book_of_the_Week</th>
                        <th>Image_File_Name</th>
                        <th>date_inserted</th>
                        <th>date_updated</th>
                        <th>Actions</th>

                   </tr> 
                </thead>
            

        <tbody>

        <?php
        foreach ($books as $bookRecord) {
            echo "<tr class='table'>";

            echo "<td class='ISBN'>" . $bookRecord["ISBN"] . "</td>";

            echo "<td class='Title'>" . $bookRecord["Title"] . "</td>";

            echo "<td class='Price'>" . $bookRecord["Price"] . "</td>";

            echo "<td class='Genre'>" . $bookRecord["Genre"] . "</td>";

            echo "<td class='Publish_Date'>" . $bookRecord["Publish_Date"] . "</td>";

            echo "<td ><div class='Summary'>" . $bookRecord["Summary"] . "</div></td>";

            echo "<td class='Author_ID'>" . $bookRecord["Author_ID"] . "</td>";

            echo "<td class='Season_Favorite'>" . $bookRecord["Season_Favorite"] . "</td>";

            echo "<td class='Book_of_the_Week'>" . $bookRecord["Book_of_the_Week"] . "</td>";

            echo "<td class='Image_File_Name'>" . $bookRecord["Image_File_Name"] . "</td>";
            

            echo "<td class='date_insertedAuthor'>" . date("m/d/Y g:i a", strtotime($bookRecord["date_inserted"])) . "</td>";

            echo "<td class='date_updatedAuthor'>" . date("m/d/Y g:i a", strtotime($bookRecord["date_updated"])) . "</td>";


            echo "<td > <div class='actions'>
            <a class='actionBtn updateBtn' href= 'updateBook.php?ISBN=" . $bookRecord["ISBN"] . " '>Update</a> 
            <a class='actionBtn deleteBtn' href= '#' data-id=" . $bookRecord["ISBN"] . ">Delete</a></div></td>";

            // <a class='actionBtn' href='deleteEvent.php?id=" . $row["id"] ."'>Delete</a></div>";

            echo "</tr>";
        }
    }

        ?>
        </tbody>
        </table>
        </div>

              
</div>

<script>
    const deleteLinks = document.querySelectorAll('.deleteBtn');

    deleteLinks.forEach(function(deleteLink){
        deleteLink.addEventListener("click", function(author) {
            author.preventDefault();
            if(confirm("Are you sure you want to delete this record?")) {
                window.location.href = `deleteBook.php?id=${deleteLink.dataset.id}`;
            }
        });
    });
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