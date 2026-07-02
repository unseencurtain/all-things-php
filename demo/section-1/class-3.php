<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Demo</title>
    <link href="css/style.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
  </head>
  <body>
    <?php
    $books = [
        [
            "name" => "The Clean Code",
            "author" => "Time Burners Lee",
            "release_year" => 1968,
            "purchase_url" => "https://theCleanCode.com",
        ],
        [
            "name" => "Automate The Boring Stuffs With Python",
            "author" => "Time Burners Lee",
            "release_year" => 2021,
            "purchase_url" => "https://pythonforall.com",
        ],
        [
            "name" => "The Three Pieces Operating System",
            "author" => "Andrea C",
            "release_year" => 2011,
            "purchase_url" => "https://thethreepiecs.com",
        ],
    ];

    function filterByAuthor($books, $author)
    {
        $filteredBooks = [];
        foreach ($books as $book) {
            if ($book["author"] === $author) {
                $filteredBooks[] = $book;
            }
        }
        return $filteredBooks;
    }
    ?>
    <ul>
        <?php foreach (filterByAuthor($books, "Time Burners Lee") as $book): ?>
            <li>
                <a href="<?= $book["purchase_url"] ?>">
                    <?= $book["name"] ?> (<?= $book["release_year"] ?>)
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
  </body>
</html>
