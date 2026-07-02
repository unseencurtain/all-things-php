<?php

require "functions.php";
require "Database.php";

$config = require "config.php";

$id = $_GET["id"];

$db = new Database($config["database"], "root", "root");
$query = "SELECT * FROM `posts` where id = :id ";

$posts = $db->query($query, ["id" => $id])->fetchAll();

dd($posts);
