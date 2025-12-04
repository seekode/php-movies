<?php

use Models\Movie;

$error = [];
$movie = new Models\Movie();

try {
  $allMovies = $movie->getAll();
} catch (Exception $e) {
  $error["getAll"] = $e->getMessage();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $newMovie = new Movie();
  $title = htmlspecialchars(trim($_POST["title"]));
  $type = $_POST["type"];
  $is_watched = isset($_POST["is_watched"]);

  try {
    $newMovie->setTitle($title);
    $newMovie->setType($type);
    $newMovie->setIs_watched($is_watched);
    $newMovie->register();
    header("Location: /movies");
    exit();
  } catch (Exception $e) {
    $error["register"] = $e->getMessage();
  }
}

render("movies", false, [
  "allMovies" => $allMovies,
  "error" => $error,
]);
