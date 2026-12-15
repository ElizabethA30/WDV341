 <!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
 </head>

  <?php

    require "includes/functions.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $first_name = trim($_POST["firstName"] ?? "");
            $last_name = trim($_POST["lastName"] ?? "");
            $email = trim($_POST["email"] ?? "");
            $reason = trim($_POST["contactReason"] ?? "");
            $comments = trim($_POST["comments"] ?? "");
            $honeypot = trim($_POST["website"] ?? "");

    $date= date("m-d-Y");


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: contact.php?status=failEmail");
        exit();
    }


    if ($honeypot !== "") {
        header("Location: contact.php?status=failHoneypot");
        exit();
    }


    $to = $email;

    $subject = "The Hidden Bookshelf ". htmlspecialchars($reason) . " Confirmation";

    $body = "<div style='background-color: #d4e2a3; padding:0 10px 0 10px; border:solid 1px #671010; max-width:500px'> <h3 style='color: #322C23;'>Thank you for contacting The Hidden Bookshelf " . htmlspecialchars($first_name) . " " . htmlspecialchars($last_name) . "!</h3>
    <p style='color: black;'> We have recieved your message in regards to a " . htmlspecialchars($reason) . " on " . $date . ".</p> 
    <p style='color: black;'>We will be in contact with you soon. We look forward to talking with you more!</p>
    <p style='color: black;'> Sincerely, <br> The Hidden Bookshelf </p> </div>"        
    ;

    sendEmail($to, $subject, $body);

    

    $subject ="Contact Form for " . htmlspecialchars($first_name) . " " . htmlspecialchars($last_name);

    $body = "<h3> Contact form information: </h3> <p> Name: " . htmlspecialchars($first_name) . " " . htmlspecialchars($last_name) ." </p> <p>Email: " . htmlspecialchars($email) . "</p> <p>Reason for contacting: " . htmlspecialchars($reason) . "</p> <p>Comments: " . htmlspecialchars($comments) . "</p> <p>Date of Contact: " . $date . "</p>";

    sendEmail($to, $subject, $body);

    $buisnessEmail= "achesonelizabeth30@gmail.com";

    $to = $buisnessEmail;

    sendEmail($to, $subject, $body);
    header("Location: contact.php?status=success");
}
    ?>

 <body>
    
 </body>
 </html>
 
   