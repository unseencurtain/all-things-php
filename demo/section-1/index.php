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

$filteredBooks = array_filter($books, function ($book) {
    return $book["author"] === "Time Burners Lee";
});

require "index.view.php";
