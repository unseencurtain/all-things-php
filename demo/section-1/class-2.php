<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Demo</title>
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <?php $books = [
        [
            "name" => "The Clean Code",
            "author" => "Time Burners Lee",
            "purchase_url" => "https://theCleanCode.com",
        ],
        [
            "name" => "Automate The Boring Stuffs With Python",
            "author" => "Kathrin MacLee",
            "purchase_url" => "https://pythonforall.com",
        ],
        [
            "name" => "The Three Pieces Operating System",
            "author" => "Andrea C",
            "purchase_url" => "https://thethreepiecs.com",
        ],
    ]; ?>
    <ul>
        <?php foreach ($books as $book): ?>
            <li><a href="<?= $book["purchase_url"] ?>">
                <?= $book["name"] ?>
            </a></li>
        <?php endforeach; ?>
    </ul>
  </body>
</html>
