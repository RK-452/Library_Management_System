<?php
session_start();
include "../db.php";

if(isset($_SESSION['user_id'])){

    if($_SESSION['role'] == "admin"){

        $search = $_GET['search_book'] ?? '';

        if($search != ""){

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
        else{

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


        $aggregation_sql = "SELECT
                                c.Category_Name,
                                COUNT(b.ID) AS Total_Books
                            FROM categories c
                            LEFT JOIN books b ON c.category_id = b.category_id
                            GROUP BY c.category_id, c.Category_Name";

        $aggregation_result = $conn->query($aggregation_sql);


        $subquery_sql = "SELECT Title, Quantity
                         FROM books
                         WHERE Quantity > (
                             SELECT AVG(Quantity)
                             FROM books
                         )";

        $subquery_result = $conn->query($subquery_sql);


        $cte_sql = "WITH Monthly_Borrow AS (
                        SELECT
                            DATE_FORMAT(issue_date, '%Y-%m') AS Borrow_Month,
                            COUNT(*) AS Total_Borrow
                        FROM transactions
                        GROUP BY DATE_FORMAT(issue_date, '%Y-%m')
                    )
                    SELECT *
                    FROM Monthly_Borrow
                    ORDER BY Borrow_Month";

        $cte_result = $conn->query($cte_sql);


        $window_sql = "SELECT
                            b.ID,
                            b.Title,
                            COUNT(t.ID) AS Total_Borrow,
                            RANK() OVER (
                                ORDER BY COUNT(t.ID) DESC
                            ) AS Book_Rank
                       FROM books b
                       LEFT JOIN transactions t ON b.ID = t.book_id
                       GROUP BY b.ID, b.Title";

        $window_result = $conn->query($window_sql);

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
<html>

<head>
    <title>Admin Dashboard</title>
</head>

<body>

<h1>Admin Dashboard</h1>

<h2>Book Management</h2>

<a href="add_book.php">
    <button>Add New Book</button>
</a>

<br><br>

<form method="GET">

    <input
        type="text"
        name="search_book"
        placeholder="Search Book"
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit">Search</button>

</form>

<br><br>

<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Title</th>
    <th>Author</th>
    <th>Category</th>
    <th>Publisher</th>
    <th>ISBN</th>
    <th>Quantity</th>
    <th>Actions</th>
</tr>

<?php

if($result && $result->num_rows > 0){

    while($row = $result->fetch_assoc()){

        echo "<tr>
            <td>".$row['ID']."</td>
            <td>".$row['Title']."</td>
            <td>".($row['Author'] ?? 'N/A')."</td>
            <td>".($row['Category_Name'] ?? 'N/A')."</td>
            <td>".($row['Publisher_Name'] ?? 'N/A')."</td>
            <td>".$row['isbn']."</td>
            <td>".$row['Quantity']."</td>
            <td>
                <a href='update_book.php?id=".$row['ID']."'>Update</a>
                |
                <a href='delete_book.php?id=".$row['ID']."'>Delete</a>
            </td>
        </tr>";

    }

}
else{

    echo "<tr>
            <td colspan='8'>No Books Found</td>
          </tr>";

}

?>

</table>


<br><br>

<h2>Category-wise Book Count</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Category</th>
    <th>Total Books</th>
</tr>

<?php

if($aggregation_result){

    while($row = $aggregation_result->fetch_assoc()){

        echo "<tr>
                <td>".$row['Category_Name']."</td>
                <td>".$row['Total_Books']."</td>
              </tr>";

    }

}

?>

</table>


<br><br>

<h2>Books Above Average Quantity</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Book Title</th>
    <th>Quantity</th>
</tr>

<?php

if($subquery_result){

    if($subquery_result->num_rows > 0){

        while($row = $subquery_result->fetch_assoc()){

            echo "<tr>
                    <td>".$row['Title']."</td>
                    <td>".$row['Quantity']."</td>
                  </tr>";

        }

    }
    else{
        echo "<tr><td colspan='2'>No Books Found</td></tr>";
    }

}

?>

</table>


<br><br>

<h2>Monthly Borrowing Report</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Month</th>
    <th>Total Borrow</th>
</tr>

<?php

if($cte_result){

    if($cte_result->num_rows > 0){

        while($row = $cte_result->fetch_assoc()){

            echo "<tr>
                    <td>".$row['Borrow_Month']."</td>
                    <td>".$row['Total_Borrow']."</td>
                  </tr>";

        }

    }
    else{
        echo "<tr><td colspan='2'>No Transactions Found</td></tr>";
    }

}
else{
    echo "CTE Error: ".$conn->error;
}

?>

</table>

<br><br>

<h2>Book Borrowing Ranking</h2>

<table border="1" cellpadding="10">

<tr>
    <th>Book ID</th>
    <th>Book Title</th>
    <th>Total Borrow</th>
    <th>Rank</th>
</tr>

<?php

if($window_result){

    while($row = $window_result->fetch_assoc()){

        echo "<tr>
                <td>".$row['ID']."</td>
                <td>".$row['Title']."</td>
                <td>".$row['Total_Borrow']."</td>
                <td>".$row['Book_Rank']."</td>
              </tr>";

    }

}
else{
    echo "Window Function Error: ".$conn->error;
}

?>

</table>


<br><br>

<h2>Other Management Options</h2>

<a href="view_trsnsactions.php">
    <button>View Transactions</button>
</a>

<br><br>

<a href="manage_users.php">
    <button>Manage Users</button>
</a>

<br><br>

<a href="authors/view_author.php">
    <button>Manage Authors</button>
</a>

<br><br>

<a href="categories/view_category.php">
    <button>Manage Categories</button>
</a>

<br><br>

<a href="publishers/view_publisher.php">
    <button>Manage Publishers</button>
</a>

<br><br>

<a href="../logout.php">
    <button>Logout</button>
</a>

</body>
</html>