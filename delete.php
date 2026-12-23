<?php
require "connect.php";
$stmt = $conn->prepare("DELETE FROM books WHERE bookID = ?");
$stmt->execute([$_GET['id'] ?? 0]);
header("Location: index.php");
exit;   