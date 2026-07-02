<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Demo</title>
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <ul>
        <?php foreach ($filteredBooks as $book): ?>
            <li>
                <a href="<?= $book["purchase_url"] ?>">
                    <?= $book["name"] ?> (<?= $book["release_year"] ?>)
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
  </body>
</html>
