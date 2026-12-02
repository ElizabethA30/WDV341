<?php
session_start();

require_once 'includes/dbConnect.php';

if(!$_SESSION['validUser']){
    header("Location: login.php?message=Please Login");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"] ?? "";
    $name  = trim($_POST["name"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $presenter  = trim($_POST["presenter"] ?? "");
    $event_date  = $_POST["event_date"] ?? "";
    $event_time  = $_POST["event_time"] ?? ""; 
    $date_updated = date("Y-m-d H:i:s");

    if (hash_equals($_SESSION["token"], $_POST["token"])){
    unset($_SESSION["token"]); 

        try {
            $sql = "UPDATE wdv341_events
                    SET name = :name,
                        description = :description,
                        presenter = :presenter,
                        event_date = :event_date,
                        event_time = :event_time,
                        date_updated = :date_updated
                    WHERE id = :id";

            $stmt = $pdo->prepare($sql);

            $stmt->bindParam(":id", $id);
            $stmt->bindParam(":name", $name);
            $stmt->bindParam(":description", $description);
            $stmt->bindParam(":presenter", $presenter);
            $stmt->bindParam(":event_date", $event_date);
            $stmt->bindParam(":event_time", $event_time);
            $stmt->bindParam(":date_updated", $date_updated);

            $stmt->execute();

            

            if ($stmt-> rowCount()){
                $message = "Successfully Updated Event";              
                header("Location: selectEvents.php?message=$message");
            } else {
                $message = "Unsuccessfully Updated Event";
                header("Location: selectEvents.php?message=$message");
            }
        } catch (PDOException $e){
            $message = "Unsuccessfully Updated Event";
            header("Location: selectEvents.php?message=$message");
        }

}
}


?>