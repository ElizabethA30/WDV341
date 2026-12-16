<?php

require_once("includes/dbConnect.php");
require_once("classes/authors.php");

$id = $_GET["id"] ?? " ";

$author = new author($conn);

$success = $author->deleteAuthor($id);

if($success) {
    $message = "Author Deleted Successfully";
    header("Location: viewAuthorsTable.php?message=$message");
} else {
    $message = "Author Deleted Unsuccessfully";
    header("Location: viewAuthorsTable.php?message=$message");
}


// $sql = "DELETE
//         FROM wdv341_events
//         WHERE id = :id";
// $message = "Successfully Deleted Event";
// try{
//     $stmt = $pdo->prepare($sql);
//     $stmt->bindParam(':id', $id);
//     $stmt->execute();

//     if($stmt->rowCount() == 0){
//         $message = "Unsuccessfully Deleted Event";
//     }
//     header("Location: selectEvents.php?message=$message");
// } catch (Exception $e){
//     $message = "Unable to delete";
//     header("Location: selectEvents.php?message=$message");
// }
?>