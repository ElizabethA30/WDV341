<?php
$message = "";
$fileName = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($_FILES["imageFile"]["error"] == 0) {
        $fileName = $_FILES["imageFile"]["name"];
        $temporaryFile = $_FILES["imageFile"]["tmp_name"];
        $destination = "includes/imageUploads/" . $fileName;
        $fileSize = $_FILES["imageFile"]["size"];
        $maxSize = 500000;
        $fileExtension = strtolower(
            pathinfo($fileName, PATHINFO_EXTENSION)
        );

        $allowedTypes = ["jpg", "jpeg", "png", "gif"];


        $honeypot =  trim($_POST["website"] ?? "");

        if ($honeypot !== "") {
            $message = "Submission was incorrect";
        } else {
            if (in_array($fileExtension, $allowedTypes)) {
                if ($fileSize <= 500000) {

                    if (move_uploaded_file($temporaryFile, $destination)) {
                        $message = "File uploaded successfully.";
                    } else {
                        $message = "Unable to save file.";
                    }
                } else {
                    $message = "File too Large.";
                }
            } else {
                $message = "Only image files are allowed.";
            }
        }
    } else {
        $fileName = "Error";
        $message = "There was an error uploading the file.";
    }

    // if (file_exists("includes/imageUploads/$fileName")) {
    //     echo "<img src='includes/imageUploads/$fileName' alt='image' >";
    //     echo "<br>" . $message;
    // } else {
    //     echo "Please Try Again. <br>";
    //     echo $message;
    // }
}



?>
