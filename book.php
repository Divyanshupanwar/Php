<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli("localhost", "root", "", "library");

if($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if(isset($_POST['submit'])) {

    $acc = $_POST['accession_no'];
    $title = $_POST['title'];
    $author = $_POST['author'];
    $edition = $_POST['edition'];
    $publisher = $_POST['publisher'];

    if(!empty($acc) && !empty($title)) {

        $sql = "INSERT INTO books (accession_no, title, author, edition, publisher)
                VALUES ('$acc', '$title', '$author', '$edition', '$publisher')";

        if($conn->query($sql)) {
  
            header("Location: ".$_SERVER['PHP_SELF']."?success=1");
            exit();
        } else {
            echo "<p style='color:red;'>Error: ".$conn->error."</p>";
        }
    } else {
        echo "<p style='color:red;'>Please fill required fields!</p>";
    }
}

$result = null;
if(isset($_POST['search'])) {
    $search_title = $_POST['search_title'];
    $result = $conn->query("SELECT * FROM books WHERE title LIKE '%$search_title%'");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Library Management</title>
</head>
<body>

<?php
// if(isset($_GET['success'])) {
//     echo "<p style='color:green;'>Book inserted successfully!</p>";
// }
?>

<h2>Enter Book Details</h2>

<form method="post">
    Accession No: <input type="text" name="accession_no" required><br><br>
    Title: <input type="text" name="title" required><br><br>
    Author: <input type="text" name="author" required><br><br>
    Edition: <input type="text" name="edition"><br><br>
    Publisher: <input type="text" name="publisher"><br><br>
    <input type="submit" name="submit" value="Add Book">
</form>

<hr>

<h2>Search Book by Title</h2>

<form method="post">
    Enter Title: <input type="text" name="search_title" required>
    <input type="submit" name="search" value="Search">
</form>

<hr>

<?php
if($result && $result->num_rows > 0) {
    echo "<h3>Search Result</h3>";
    echo "<table border='1' cellpadding='10'>
            <tr>
                <th>Accession No</th>
                <th>Title</th>
                <th>Author</th>
                <th>Edition</th>
                <th>Publisher</th>
            </tr>";

    while($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>".$row['accession_no']."</td>
                <td>".$row['title']."</td>
                <td>".$row['author']."</td>
                <td>".$row['edition']."</td>
                <td>".$row['publisher']."</td>
              </tr>";
    }

    echo "</table>";
} elseif(isset($_POST['search'])) {
    echo "<p style='color:red;'>No book found!</p>";
}
?>

</body>
</html>