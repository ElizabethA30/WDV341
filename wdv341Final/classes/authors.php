<?php

class author
{
    private $conn;

    public $id;
    public $name;
    public $biography;

    // Constructor
    public function __construct($conn)
    {
        $this->conn = $conn;
    }


    public function getAllAuthors()
    {
        try {
            $sql = "SELECT * FROM authors";
            $stmt1 = $this->conn->prepare($sql);
            $stmt1->execute();

            return $stmt1->fetchAll(PDO::FETCH_ASSOC);
            }catch (Exception $e){
            error_log("Failed to get authors: " . $e->getMessage());
            return [];
        }
    }

    // Add a new event
    public function addAuthor($name, $biography)
    {

    $errors = [];


    if ($name === "") {
        $errors[] = "Authors name is required.";
    }


    if ($biography === "") {
        $errors[] = "Authors biography is required.";
    }

    if (!empty($errors)){
        return $errors;
    }


        try {$sql = "
            INSERT INTO authors
            (
                name,
                biography
            )
            VALUES
            (
                :name,
                :biography
            )";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":biography", $biography);

        $stmt->execute();
        return $errors;
        }catch (Exception $e) {
            error_log("Failed to add Author: " . $e->getMessage());
            return $errors[] = "Something went wrong. Please Try again";
        }
    }

//     // Update an existing event
//     public function updateEvent($id, $eventName, $description, $eventDate)
//     {
//         $sql = "UPDATE wdv341_events
//                 SET name = :name,
//                     description = :description,
//                     event_date = :event_date
//                 WHERE id = :id";

//         $stmt = $this->pdo->prepare($sql);

//         return $stmt->execute([
//             ':id' => $id,
//             ':name' => $eventName,
//             ':description' => $description,
//             ':event_date' => $eventDate
//         ]);
//     }

    // Delete an event
    public function deleteAuthor($id)
    {
        try {
            $sql = "DELETE FROM authors WHERE Author_ID = :id";

            $stmt = $this->conn->prepare($sql);
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $success = true;
            return $success;
        }catch (Exception $e) {
            $success = false;
            return $success;
        }
    }

}
