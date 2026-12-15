<?php 
    require_once("includes/dbConnect.php");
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

    <div id="contactContent">

    <div class="contentheader">
        <h1>Contact Us</h1>
        <p>Fill out the form below to get in contact with us! If you have a question or you want a recommendation we will be happy to help. We will respond within a couple of buisness days. Please provide any additional information for your question or request. We look forward to hearing from you!</p>
    </div>
        <form action="formHandler.php" method="post">

        <div class="submissionMessage full">
                <?php
                if (isset($_GET['status']) && $_GET['status'] == 'success') {
                    echo "<p> We have successfully recieved your submission! <br> We will be in touch soon. </p>";
                }

                if (isset($_GET['status']) && $_GET['status'] == 'failEmail') {
                    echo "<p> Your email was not valid. Please Try Again. </p>";
                }

                if (isset($_GET['status']) && $_GET['status'] == 'failHoneypot') {
                    echo "<p> Your submission was not valid. Please Try Again.</p>";
                }
                ?>
        </div>

        <div class="first name">
            <input  type="text" name="firstName" placeholder="First Name">
        </div>

        <div class="last name">
            <input  type="text" name="lastName" placeholder="Last Name">
        </div>  

        <div class="email">
            <input  type="email" name="email" placeholder="example@email.com">
        </div>

            <div class="contactReason">
            <h4>Reason for Contacting Us</h4>
            <label>
            <input type="radio" name="contactReason" value="Book Recomendation">Book Recomendation
            </label><br>

            <label>
            <input type="radio" name="contactReason" Value="Book Request">Book Request
            </label><br>   

            <label>
            <input type="radio" name="contactReason" value="Book Donation">Book Donation
            </label><br>
            </div> 

            <div class="comments">
            <textarea id="comment" name="comments" rows="8" cols="60"> Additional Comments
            </textarea>
            </div> 

            <div class="contactButtons">
                <input type="submit" name="submit">
                <input type="reset" name="reset">
            </div>

            <div style="display:none;">
                <label for="">Website</label>
                <input type="text" name="website" id="website" value="">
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