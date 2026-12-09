<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['role']=="admin"){

        $authors = $conn->query("SELECT * FROM authors");
        $categories = $conn->query("SELECT * FROM categories");
        $publishers = $conn->query("SELECT * FROM publishers");

        if ($_SERVER["REQUEST_METHOD"] == "POST") {

            $Title = $_POST['title'];
            $Author = trim($_POST['author']);
            $Category = trim($_POST['category']);
            $Publisher = trim($_POST['publisher']);
            $ISBN = $_POST['isbn'];
            $Quantity = $_POST['quantity'];

            $stmt = $conn->prepare(
                "SELECT author_id FROM authors WHERE author_name=? LIMIT 1"
            );
            $stmt->bind_param("s", $Author);
            $stmt->execute();
            $result = $stmt->get_result();

            if($row = $result->fetch_assoc()){
                $author_id = $row['author_id'];
            }
            else{
                $stmt = $conn->prepare(
                    "INSERT INTO authors (author_name) VALUES (?)"
                );
                $stmt->bind_param("s", $Author);
                $stmt->execute();
                $author_id = $conn->insert_id;
            }

           
            $stmt = $conn->prepare(
                "SELECT category_id FROM categories WHERE Category_Name=? LIMIT 1"
            );
            $stmt->bind_param("s", $Category);
            $stmt->execute();
            $result = $stmt->get_result();

            if($row = $result->fetch_assoc()){
                $category_id = $row['category_id'];
            }
            else{
                $stmt = $conn->prepare(
                    "INSERT INTO categories (Category_Name) VALUES (?)"
                );
                $stmt->bind_param("s", $Category);
                $stmt->execute();
                $category_id = $conn->insert_id;
            }

           
            $stmt = $conn->prepare(
                "SELECT publisher_id FROM publishers WHERE Publisher_Name=? LIMIT 1"
            );
            $stmt->bind_param("s", $Publisher);
            $stmt->execute();
            $result = $stmt->get_result();

            if($row = $result->fetch_assoc()){
                $publisher_id = $row['publisher_id'];
            }
            else{
                $stmt = $conn->prepare(
                    "INSERT INTO publishers (Publisher_Name) VALUES (?)"
                );
                $stmt->bind_param("s", $Publisher);
                $stmt->execute();
                $publisher_id = $conn->insert_id;
            }

            
            $stmt = $conn->prepare(
                "INSERT INTO books
                (Title, Author, isbn, Quantity,
                author_id, category_id, publisher_id)
                VALUES (?, ?, ?, ?, ?, ?, ?)"
            );

            $stmt->bind_param(
                "sssiiii",
                $Title,
                $Author,
                $ISBN,
                $Quantity,
                $author_id,
                $category_id,
                $publisher_id
            );

            if($stmt->execute()){
                echo "Book added successfully!";
            }
            else{
                echo "SQL Error: " . $stmt->error;
            }

        }

    }
    else{
        header("Location: ../dashboard.php");
        exit();
    }

}
else{
    header("Location: ../login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">

<body>

<form action="" method="post">

    Title:
    <input type="text" name="title" required>

    <br><br>

    Author:

    <input type="text" name="author" list="author_list" required>

    <datalist id="author_list">

        <?php while($row = $authors->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($row['author_name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>

    Category:

    <input type="text" name="category" list="category_list" required>

    <datalist id="category_list">

        <?php while($row = $categories->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($row['Category_Name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>

    Publisher:

    <input type="text" name="publisher" list="publisher_list" required>

    <datalist id="publisher_list">

        <?php while($row = $publishers->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($row['Publisher_Name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>

    ISBN:
    <input type="text" name="isbn" required>

    <br><br>

    Quantity:
    <input type="number" name="quantity" required>

    <br><br>

    <button type="submit">Add Book</button>

</form>

</body>
</html>