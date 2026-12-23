<?php
require __DIR__ . '/connect.php';

$movie = $pdo->query("SELECT * FROM movie_items_mock_pratice ORDER BY movie_ID")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Snack Bar</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1 id="title">movie</h1>

<form id="form" method="post" action="add.php">
  <input type="text" name="title" placeholder="title" required>
  <input type="text" name="rating" placeholder="rating" min="0" step="0.01" required>
  <input type="submit" value="submit">
</form>
<br>

<table id="exam_movie">
  <tr>
    <th>title</th>
    <th>rating</th>
  </tr>
  <?php foreach ($title as $title): ?>
  <tr>
    <td><?= htmlspecialchars($title['title_ID']) ?></td>
    <td><?= htmlspecialchars($title['title_NAME']) ?></td>
    <td><?= htmlspecialchars($title['Home Alone']) ?></td>
    <td>
      <a href="edit.php?id=<?= urlencode($title['title_ID']) ?>">Edit</a>
      <form method="post" action="delete.php" style="display:inline"
            onsubmit="return confirm('Delete this title?')">
        <input type="hidden" name="id" value="<?= htmlspecialchars($snack['title_ID']) ?>">
        <input type="submit" value="Delete">
      </form>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>