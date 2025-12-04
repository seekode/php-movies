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
  $title = $_POST["title"];
  $type = $_POST["type"];
  $rating = $_POST["rating"];

  try {
    $newMovie->setTitle($title);
    $newMovie->setType($type);
    $newMovie->setRating($rating);
    $newMovie->register();
    header("Location: movies.php");
    exit();
  } catch (Exception $e) {
    $error["register"] = $e->getMessage();
    render("index", false, [
      "error" => $error,
    ]);
  }
  
}
