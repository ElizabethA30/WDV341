<?php 
    session_start();

    require_once("includes/dbConnect.php");
    require_once("includes/upload.php");
    require_once ("classes/authors.php");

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
        
<div class=viewTabLinksAuthors>
    <a class="booksTab" href="viewBooksTable.php">Books</a>
    <a class="authorsTab" href="viewAuthorsTable.php">Authors</a>
</div>


<div class="viewAuthorTable">    
    
   <?php 
            if($message){
                echo "<h2 class='messageTables'>$message</h2>";
            }
        ?>

    <?php

    
    $author = new author($conn);

    $authors = $author->getAllAuthors();

    if (count($authors) == 0) {
        echo "<div class='messageTables'> No Authors Found. Please try again.</div>";
    } else {
    ?>

        
        <div class="authorsTableContainer">
            <table class="authorTable">
                <colgroup>
                    <col style="width: 10%;">
                    <col style="width: 15%;"> <!-- Larger column -->
                    <col style="width: 35%;">
                    <col style="width: 15%;">
                    <col style="width: 15%;">
                    <col style="width: 10%;">
                </colgroup>
                <thead>
                   <tr>
                        <th>Author_ID</th>
                        <th>Name</th>
                        <th>Biography</th>
                        <th>date_inserted</th>
                        <th>date_updated</th>
                        <th>Actions</th>

                   </tr> 
                </thead>
            

        <tbody>

        <?php
        foreach ($authors as $author) {
            echo "<tr class='table'>";

            echo "<td class='Author_ID'>" . $author["Author_ID"] . "</td>";

            echo "<td class='name'>" . $author["Name"] . "</td>";

            echo "<td ><div class='biography'>" . $author["Biography"] . "</div></td>";

            

            echo "<td class='date_insertedAuthor'>" . date("m/d/Y g:i a", strtotime($author["date_inserted"])) . "</td>";

            echo "<td class='date_updatedAuthor'>" . date("m/d/Y g:i a", strtotime($author["date_updated"])) . "</td>";


            echo "<td ><div class='actions'>
            <a class='actionBtn updateBtn' href= 'updateAuthor.php?Author_ID=" . $author["Author_ID"] . " '>Update</a> 
            <a class='actionBtn deleteBtn' href= '#' data-id=" . $author["Author_ID"] . ">Delete</a> </div> </td>";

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
                window.location.href = `deleteAuthor.php?id=${deleteLink.dataset.id}`;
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