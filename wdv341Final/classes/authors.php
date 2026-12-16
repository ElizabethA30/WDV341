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

    public function getAuthorToUpdate ($Author_ID) {

    try {
        $sql = "SELECT * 
                FROM authors
                WHERE Author_ID = :Author_ID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':Author_ID', $Author_ID);
        $stmt->execute();

        if($stmt->rowCount() == 0){
            $message = "Author not found";
            return $message; 
        }
        $authorRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        return $authorRecord;
    } catch (Exception $e){
        $message = "Unable to Update";
        header("Location: selectEvents.php?message=$message");
    }

    }

public function updateAuthor($Author_ID, $name, $biography)
    {   
        date_default_timezone_set('America/Chicago');
        $date_updated = date("Y-m-d H:i:s");
                try{
                $sql = "UPDATE authors
                        SET 
                            Name = :Name,
                            Biography = :Biography,
                            date_updated = :date_updated

                        WHERE Author_ID = :Author_ID";

                    $stmt = $this->conn->prepare($sql);

                    $stmt->bindParam(":Author_ID", $Author_ID);
                    $stmt->bindParam(":Name", $name);
                    $stmt->bindParam(":Biography", $biography);
                    $stmt->bindParam(":date_updated", $date_updated);

                    $stmt->execute();
                    return true;
                    }catch (Exception $e) {
                        error_log("Failed to update author: " . $e->getMessage());
                        return false;
                    };
        
    }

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
