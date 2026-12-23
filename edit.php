<?php
require "connect.php";
$id = $_GET['id'] ?? 0;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $conn->prepare("UPDATE books SET Title = ?, Author = ?, category = ?, Price = ? WHERE bookID = ?");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['category'], $_POST['price'], $id]);
    header("Location: index.php");
    exit;
}

$stmt = $conn->prepare("SELECT * FROM books WHERE bookID = ?");
$stmt->execute([$id]);
$book = $stmt->fetch();
if (!$book) { exit("Book not found"); }
?>
<link rel="stylesheet" href="style.css">
<h1>Edit Book</h1>
<form method="post">
  <input type="text" name="title" value="<?= htmlspecialchars($book['Title'] ?? '') ?>" required>
  <input type="text" name="author" value="<?= htmlspecialchars($book['Author'] ?? '') ?>" required>
  <input type="text" name="category" value="<?= htmlspecialchars($book['category'] ?? '') ?>" required>
  <input type="number" name="price" value="<?= htmlspecialchars($book['Price'] ?? '') ?>" required>
  <button type="submit">Update</button>
</form>