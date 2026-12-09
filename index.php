<?php
include "db.php";

$search = "";

if(isset($_GET['search_book'])) {

    $search = $_GET['search_book'];

    $sql = "SELECT
                b.ID,
                b.Title,
                a.author_name AS Author,
                c.Category_Name,
                p.Publisher_Name,
                b.isbn,
                b.Quantity
            FROM books b
            LEFT JOIN authors a ON b.author_id = a.author_id
            LEFT JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
            WHERE b.Title LIKE '%$search%'
            ORDER BY b.ID ASC";

}
else {

    $sql = "SELECT
                b.ID,
                b.Title,
                a.author_name AS Author,
                c.Category_Name,
                p.Publisher_Name,
                b.isbn,
                b.Quantity
            FROM books b
            LEFT JOIN authors a ON b.author_id = a.author_id
            LEFT JOIN categories c ON b.category_id = c.category_id
            LEFT JOIN publishers p ON b.publisher_id = p.publisher_id
            ORDER BY b.ID ASC";

}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>

<style>
.borrow-btn {
    background-color: green;
    color: white;
    padding: 8px 15px;
    text-decoration: none;
    border-radius: 5px;
}

.borrow-btn:hover {
    background-color: darkgreen;
}

button {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    margin: 5px;
    font-size: 16px;
}

button:hover {
    background-color: #0056b3;
}
</style>

</head>

<body>

<h2>Search Book</h2>

<form method="GET" action="">
    <input type="text" name="search_book"
           placeholder="Enter book name"
           value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<header>
    <div style="display: flex; justify-content: space-between; align-items: center;">

        <h1>Library Homepage</h1>

        <a href="dashboard.php">
            <button>Dashboard</button>
        </a>

    </div>
</header>

<div>
    <a href="login.php">
        <button>Login</button>
    </a>

    <a href="register.php">
        <button>Registration</button>
    </a>
</div>

<table border="1" cellpadding="10" cellspacing="0">

    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Author</th>
        <th>Category</th>
        <th>Publisher</th>
        <th>ISBN</th>
        <th>Quantity</th>
        <th>Action</th>
    </tr>

    <?php

    if($result && $result->num_rows > 0) {

        while ($row = mysqli_fetch_assoc($result)) {

    ?>

    <tr>
        <td><?php echo htmlspecialchars($row['ID']); ?></td>

        <td><?php echo htmlspecialchars($row['Title']); ?></td>

        <td><?php echo htmlspecialchars($row['Author'] ?? 'N/A'); ?></td>

        <td><?php echo htmlspecialchars($row['Category_Name'] ?? 'N/A'); ?></td>

        <td><?php echo htmlspecialchars($row['Publisher_Name'] ?? 'N/A'); ?></td>

        <td><?php echo htmlspecialchars($row['isbn']); ?></td>

        <td><?php echo htmlspecialchars($row['Quantity']); ?></td>

        <td>
            <a href="borrow.php?book_id=<?php echo $row['ID']; ?>" class="borrow-btn">
                Borrow
            </a>
        </td>
    </tr>

    <?php
        }

    }
    else {
        echo "<tr><td colspan='8'>No Books Found</td></tr>";
    }

    ?>

</table>

</body>
</html>