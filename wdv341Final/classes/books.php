<?php

class book
{
    private $conn;

    public $id;
    public $ISBN;
    public $title;
    public $price;
    public $genre;
    public $publish_date;
    public $summary;
    public $season_favorite;
    public $book_of_the_week;
    public $author_ID;
    public $image_file_name;

    // Constructor
    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    // Retrieve all events
    public function getAllBooks()
    {
        try{
            $sql = "SELECT * FROM books";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }catch (Exception $e) {
                error_log("Failed to fetch book: " . $e->getMessage());
                return [];
            }
    }


    // Add a new event
    public function addBook($ISBN, $title, $price, $genre, $publish_date, $summary, $season_favorite, $book_of_the_week, $author_ID, $image_file_name)
    {
        
        $errors = [];

        $ISBNLength = strlen($ISBN);
        if ($ISBNLength < 10 || $ISBNLength > 13) {
            $errors[] = "ISBN must be 10-13 characters";
        }

        if ($title === "") {
            $errors[] = "Title is required.";
        }

        if ($price === "") {
            $errors[] = "Price is required.";
        }

        if ($genre === "") {
            $errors[] = "Genre is required.";
        }

        if ($publish_date === "") {
            $errors[] = "Please select a publish date.";
        }

        if ($summary === "") {
            $errors[] = "Book summary is required.";
        }


        if ($season_favorite !== "0" && $season_favorite !== "1") {
            $errors[] = "Season Favorite must be a 0 for false or 1 for true.";
        }


        if ($book_of_the_week !== "0" && $book_of_the_week !== "1") {
            $errors[] = "Book of the week must be a 0 for false or 1 for true.";
        }


        if ($author_ID === "") {
            $errors[] = "An Author ID is required.";
        }

        if ($image_file_name === "") {
            $errors[] = "An image file name is required.";
        }
        
        if (!empty($errors)){
            return $errors;
        } else {
            try{
                $sql = "
                    INSERT INTO books
                    (
                        ISBN,
                        title,
                        price,
                        genre,
                        publish_date,
                        summary,
                        season_favorite,
                        book_of_the_week,
                        author_ID,
                        image_file_name
                    )
                    VALUES
                    (
                        :ISBN,
                        :title,
                        :price,
                        :genre,
                        :publish_date,
                        :summary,
                        :season_favorite,
                        :book_of_the_week,
                        :author_ID,
                        :image_file_name
                    )";

                    $stmt = $this->conn->prepare($sql);

                    $stmt->bindParam(":ISBN", $ISBN);
                    $stmt->bindParam(":title", $title);
                    $stmt->bindParam(":price", $price);
                    $stmt->bindParam(":genre", $genre);
                    $stmt->bindParam(":publish_date", $publish_date);
                    $stmt->bindParam(":summary", $summary);
                    $stmt->bindParam(":season_favorite", $season_favorite);
                    $stmt->bindParam(":book_of_the_week", $book_of_the_week);
                    $stmt->bindParam(":author_ID", $author_ID);
                    $stmt->bindParam(":image_file_name", $image_file_name);

                    $stmt->execute();
                    return $errors;
                    }catch (Exception $e) {
                        error_log("Failed to add Author: " . $e->getMessage());
                        $errors[] = "Something went wrong. Please Try again";
                        return $errors;
                    }
            }
    }

        

    public function bookOfWeek (){
        try{
            $sql = "SELECT books.Image_File_Name
                    FROM books
                    WHERE books.Book_of_the_Week = 1
                    LIMIT 1";

                    $stmt = $this->conn->prepare($sql);
                    $stmt->execute();
                    $fileName = $stmt->fetchColumn();
                    return $fileName;
        }catch (Exception $e) {
                error_log("Failed to get book of the week: " . $e->getMessage());
                return "nocover.jpg";
            }
    }

    public function newRelease (){


       try{ $sql = "SELECT books.Image_File_Name
                FROM books
                WHERE books.Publish_Date <= CURDATE()
                ORDER BY books.Publish_Date DESC
                LIMIT 1";

                $stmt = $this->conn->prepare($sql);
                 $stmt->execute();
                 $fileName = $stmt->fetchColumn();
                return $fileName;
        } catch (Exception $e) {
                error_log("Failed to get new release: " . $e->getMessage());
                return "nocover.jpg";
            }
    }

    public function seasonFavorites (){


       try{ $sql = "SELECT books.Image_File_Name
                FROM books
                WHERE books.Publish_Date <= CURDATE() AND Season_Favorite = 1
                ORDER BY books.Publish_Date DESC
                LIMIT 5";

                $stmt = $this->conn->prepare($sql);
                $stmt->execute();
                $seasonBooks = $stmt->fetchAll(PDO::FETCH_COLUMN);
                return $seasonBooks;
        } catch (Exception $e) {
                error_log("Failed to get season favorites: " . $e->getMessage());
                return ["nocover.jpg", "nocover.jpg","nocover.jpg","nocover.jpg","nocover.jpg"];
            }   
    }

    public function getBookToUpdate ($ISBN) {

    try {
        $sql = "SELECT * 
                FROM books
                WHERE ISBN = :ISBN";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':ISBN', $ISBN);
        $stmt->execute();

        if($stmt->rowCount() == 0){
            $message = "Book not found";
            return $message; 
        }
        $bookRecord = $stmt->fetch(PDO::FETCH_ASSOC);

        return $bookRecord;
    } catch (Exception $e){
        $message = "Unable to Update";
        header("Location: selectEvents.php?message=$message");
    }

    }
//     // Update an existing event
    public function updateBook($ISBN, $title, $price, $genre, $publish_date, $summary, $season_favorite, $book_of_the_week, $author_ID, $image_file_name)
    {   
        date_default_timezone_set('America/Chicago');
        $date_updated = date("Y-m-d H:i:s");
                try{
                $sql = "UPDATE books
                        SET 
                            title = :title,
                            price = :price,
                            genre = :genre,
                            publish_date = :publish_date,
                            summary = :summary,
                            season_favorite = :season_favorite,
                            book_of_the_week = :book_of_the_week,
                            author_ID = :author_ID,
                            image_file_name = :image_file_name,
                            date_updated = :date_updated

                        WHERE ISBN = :ISBN";

                    $stmt = $this->conn->prepare($sql);

                    $stmt->bindParam(":ISBN", $ISBN);
                    $stmt->bindParam(":title", $title);
                    $stmt->bindParam(":price", $price);
                    $stmt->bindParam(":genre", $genre);
                    $stmt->bindParam(":publish_date", $publish_date);
                    $stmt->bindParam(":summary", $summary);
                    $stmt->bindParam(":season_favorite", $season_favorite);
                    $stmt->bindParam(":book_of_the_week", $book_of_the_week);
                    $stmt->bindParam(":author_ID", $author_ID);
                    $stmt->bindParam(":image_file_name", $image_file_name);
                    $stmt->bindParam(":date_updated", $date_updated);

                    $stmt->execute();
                    return true;
                    }catch (Exception $e) {
                        error_log("Failed to update book: " . $e->getMessage());
                        return false;
                    };
        
    }

//     public function deleteAuthor($id)
    public function deleteBook($id){
        try {
            $sql = "DELETE FROM books WHERE ISBN = :id";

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
