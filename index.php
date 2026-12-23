<?php
require "connect.php";
$books = $conn->query("SELECT * FROM books")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Library Book Manager</title>
  <link rel="stylesheet" href="style.css">
  <a href="delete.php?id=<?= $book['bookID'] ?>" onclick="return confirm('Delete?')">Delete</a>
  <td><a href="edit.php?id=<?= $book['bookID'] ?>">Edit</a></td>

</head>
<body>

  <h1>Library Book Manager</h1>
  <a href="add.php">Add Book</a>

  <table border="1" cellpadding="8">
    <tr>
      <th>bookID</th>
      <th>Title</th>
      <th>Author</th>
      <th>Category</th>
      <th>Price</th>
    </tr>

    <?php foreach ($books as $book): ?>
    <tr>
      <td><?= $book['bookID'] ?></td>
      <td><?= htmlspecialchars($book['Title'] ?? '') ?></td>
      <td><?= htmlspecialchars($book['Author'] ?? '') ?></td>
      <td><?= htmlspecialchars($book['category'] ?? '') ?></td>
      <td><?= htmlspecialchars($book['Price'] ?? '') ?></td>
    </tr>
    <?php endforeach; ?>
  </table>

</body>
</html>
