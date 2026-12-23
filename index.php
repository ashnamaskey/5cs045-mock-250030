<?php
require 'connect.php';
$exam_books = $pdo->query('SELECT * FROM exam_books')->fetchAll();


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title  = trim($_POST['title'] ?? '');
    $pages = (int) ($_POST['pages'] ?? 0);


    if ($title === '' ||  $pages === '') {
        $error = 'All fields are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO exam_books (title, pages) VALUES (?, ?, ?, ?, ?)');
        $stmt->execute([$title, $pages]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <h1>Books</h1>
</header>
   <form>
  <label for="title">Book Title:</label><br>
  <input type="text" id="title" name="title"><br>

  <label for="page">Pages:</label><br>
  <input type="number" id="page" name="page">

  <button type="submit">submit</button>
       
</form>


<div class="container">
  <?php while ($row = mysqli_fetch_assoc($result)): ?>
    <div class="card">
      <h3><?= htmlspecialchars($row['title']) ?></h3>
      <p><?= htmlspecialchars($row['pages']) ?></p>
    </div>
  <?php endwhile; ?>
</div>


<div class='card'>
</body>
</html>




