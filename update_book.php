<?php
session_start();
include "../db.php";

if(!isset($_SESSION['user_id']) || $_SESSION['role'] != "admin"){
    header("Location: ../login.php");
    exit();
}

if(!isset($_GET['id'])){
    die("Book ID not found!");
}

$id = (int)$_GET['id'];


// Fetch existing book with author, category and publisher names
$sql = "SELECT
            b.*,
            a.author_name,
            c.Category_Name,
            p.Publisher_Name
        FROM books b
        LEFT JOIN authors a ON b.author_id = a.author_id
        LEFT JOIN categories c ON b.category_id = c.category_id
        LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
        WHERE b.ID='$id'";

$result = $conn->query($sql);
$row = $result->fetch_assoc();

if(!$row){
    die("Book not found!");
}


// Fetch existing names for suggestions
$authors = $conn->query("SELECT * FROM authors");
$categories = $conn->query("SELECT * FROM categories");
$publishers = $conn->query("SELECT * FROM publishers");


if(isset($_POST['update'])){

    $title = $_POST['title'];
    $author = trim($_POST['author']);
    $category = trim($_POST['category']);
    $publisher = trim($_POST['publisher']);
    $isbn = $_POST['isbn'];
    $quantity = $_POST['quantity'];


    // Find or insert Author
    $stmt = $conn->prepare(
        "SELECT author_id FROM authors WHERE author_name=? LIMIT 1"
    );

    $stmt->bind_param("s", $author);
    $stmt->execute();

    $author_result = $stmt->get_result();

    if($data = $author_result->fetch_assoc()){
        $author_id = $data['author_id'];
    }
    else{
        $stmt = $conn->prepare(
            "INSERT INTO authors (author_name) VALUES (?)"
        );

        $stmt->bind_param("s", $author);
        $stmt->execute();

        $author_id = $conn->insert_id;
    }


    // Find or insert Category
    $stmt = $conn->prepare(
        "SELECT category_id FROM categories WHERE Category_Name=? LIMIT 1"
    );

    $stmt->bind_param("s", $category);
    $stmt->execute();

    $category_result = $stmt->get_result();

    if($data = $category_result->fetch_assoc()){
        $category_id = $data['category_id'];
    }
    else{
        $stmt = $conn->prepare(
            "INSERT INTO categories (Category_Name) VALUES (?)"
        );

        $stmt->bind_param("s", $category);
        $stmt->execute();

        $category_id = $conn->insert_id;
    }


    // Find or insert Publisher
    $stmt = $conn->prepare(
        "SELECT publisher_id FROM publishers WHERE Publisher_Name=? LIMIT 1"
    );

    $stmt->bind_param("s", $publisher);
    $stmt->execute();

    $publisher_result = $stmt->get_result();

    if($data = $publisher_result->fetch_assoc()){
        $publisher_id = $data['publisher_id'];
    }
    else{
        $stmt = $conn->prepare(
            "INSERT INTO publishers (Publisher_Name) VALUES (?)"
        );

        $stmt->bind_param("s", $publisher);
        $stmt->execute();

        $publisher_id = $conn->insert_id;
    }


    // Update Book
    $sql = "UPDATE books SET
            Title=?,
            Author=?,
            isbn=?,
            Quantity=?,
            author_id=?,
            category_id=?,
            publisher_id=?
            WHERE ID=?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param(
        "sssiiiii",
        $title,
        $author,
        $isbn,
        $quantity,
        $author_id,
        $category_id,
        $publisher_id,
        $id
    );

    if($stmt->execute()){
        header("Location: ad_dashboard.php");
        exit();
    }
    else{
        echo "Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Book</title>
</head>
<body>

<h2>Update Book</h2>

<form method="POST">

    Title:
    <input type="text" name="title"
    value="<?php echo htmlspecialchars($row['Title']); ?>" required>
    <br><br>


    Author:

    <input type="text" name="author"
    list="author_list"
    value="<?php echo htmlspecialchars($row['author_name'] ?? $row['Author']); ?>"
    required>

    <datalist id="author_list">

        <?php while($data = $authors->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($data['author_name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>


    Category:

    <input type="text" name="category"
    list="category_list"
    value="<?php echo htmlspecialchars($row['Category_Name'] ?? ''); ?>"
    required>

    <datalist id="category_list">

        <?php while($data = $categories->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($data['Category_Name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>


    Publisher:

    <input type="text" name="publisher"
    list="publisher_list"
    value="<?php echo htmlspecialchars($row['Publisher_Name'] ?? ''); ?>"
    required>

    <datalist id="publisher_list">

        <?php while($data = $publishers->fetch_assoc()) { ?>

            <option value="<?php echo htmlspecialchars($data['Publisher_Name']); ?>">

        <?php } ?>

    </datalist>

    <br><br>


    ISBN:
    <input type="text" name="isbn"
    value="<?php echo htmlspecialchars($row['isbn']); ?>" required>

    <br><br>


    Quantity:
    <input type="number" name="quantity"
    value="<?php echo htmlspecialchars($row['Quantity']); ?>" required>

    <br><br>


    <input type="submit" name="update" value="Update Book">

</form>

</body>
</html>