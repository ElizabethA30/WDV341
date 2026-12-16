<?php
session_start();

    require_once("includes/dbConnect.php");
    require_once ("classes/books.php");

    $message = $_GET['message'] ?? '';

        if (empty($_SESSION["token"])) {
            $_SESSION["token"] = bin2hex(random_bytes(32));
        }

        if(!$_SESSION['validUser']){
            header("Location: adminLogin.php?message=Please Login");
        }


if ($_SERVER["REQUEST_METHOD"] == "POST") {

        $ISBN  = trim($_POST["ISBN"] ?? "");
        $title = trim($_POST["title"] ?? "");
        $price  = trim($_POST["price"] ?? "");
        $genre  = trim($_POST["genre"] ?? "");
        $publish_date  = $_POST["publish_date"] ?? "";
        $summary  = trim($_POST["summary"] ?? "");
        $season_favorite = trim($_POST["season_favorite"] ?? "");
        $book_of_the_week = trim($_POST["book_of_the_week"] ?? "");
        $author_ID = trim($_POST["author_ID"] ?? "");
        $image_file_name = trim($_POST["image_file_name"] ?? "");  

$honeypot =  trim($_POST["website"] ?? "");


if ($honeypot !== "") {

    header("Location: updateBook.php?ISBN=" . urlencode($ISBN) . " &message=Something went wrong. Please try again.");

}


if (hash_equals($_SESSION["token"], $_POST["token"])){

$book = new book($conn);

$success = $book -> updateBook($ISBN, $title, $price, $genre, $publish_date, $summary, $season_favorite, $book_of_the_week, $author_ID, $image_file_name);

if($success){
    header("Location: updateBook.php?ISBN=" . urlencode($ISBN) . " &message=Book Updated Successfully");
    
}else {
    header("Location: updateBook.php?ISBN=" . urlencode($ISBN) . " &message=Book Updated Unsuccessfully");
    
}
    }
}
?>
