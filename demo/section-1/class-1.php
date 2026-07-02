<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Demo</title>
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
     <h1>Recommended Books</h1>
    <?php $books = [
        "The Clean Code",
        "Automate The Boring Stuffs With Python",
        "The Three Pieces Operating System",
    ]; ?>
     <ul>
         <?php foreach ($books as $book): ?>
            <li><?= $book ?></li>
         <?php endforeach; ?>
     </ul>
     <p><?= $books[1] ?></p>
  </body>
</html>
