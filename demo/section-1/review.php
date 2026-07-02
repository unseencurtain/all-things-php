<?php

$businesses = [
    [
        "investment" => 1000,
        "name" => "dior",
        "launched" => 1966,
        "web_url" => "https://dior.com",
    ],
    [
        "investment" => 10000,
        "name" => "disney",
        "launched" => 1920,
        "web_url" => "https://disney.com",
    ],
    [
        "investment" => 5000,
        "name" => "Pizzahut",
        "launched" => 2005,
        "web_url" => "https://pizzahut.com",
    ],
    [
        "investment" => 7000,
        "name" => "openai",
        "launched" => 2015,
        "web_url" => "https://openai.com",
    ],
];

$canPay = 6000;

// function filter($list, $fn)
// {
//     $filteredList = [];
//     foreach ($list as $item) {
//         if ($fn($item)) {
//             $filteredList[] = $item;
//         }
//     }
//     return $filteredList;
// }

$filteredByAge = array_filter($businesses, function ($business) {
    return $business["launched"] > 2000;
});

require "review.view.php";
