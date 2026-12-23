<?php
require "connect.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("INSERT INTO books (Title, Author, category, Price) VALUES (?, ?, ?, ?)");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['category'], $_POST['price']]);
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Add Book</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

  <h1>Add Book</h1>

  <form method="post">
    <label>Title</label>
     <input type="text" name="title" required><br><br>
    <label>Author</label> <input type="text" name="author" required><br><br>
    <label>Category</label>
    <select name="category">
      <option>Science</option>
      <option>Arts</option>
      <option>Sports</option>
    </select><br><br>
    <label>Price</label> <input type="number" name="price" required><br><br>
    <button type="submit">Save</button>
  </form>

</body>
</html>