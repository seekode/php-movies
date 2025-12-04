<?php

namespace Models;

use Exception;
use PDO;

class Movie extends Database
{
  private $id;
  private $title;
  private $type;
  private $genre;
  private $rating;
  private $is_watched;

  public function getTitle()
  {
    return $this->title;
  }

  public function setTitle($value)
  {
    if (empty($value)) {
      throw new Exception("Title is required");
    }
    if (strlen($value) > 255) {
      throw new Exception("Title must be under 255 characters");
    }

    $this->title = htmlspecialchars($value);
  }

  public function getType()
  {
    return $this->type;
  }

  public function setType($value)
  {
    if (empty($value)) {
      throw new Exception("Type is required");
    }
    if ($value !== "film" && $value !== "serie") {
      throw new Exception("Type must be film or serie");
    }

    $this->type = htmlspecialchars($value);
  }

  public function getRating()
  {
    return $this->rating;
  }

  public function setRating($value)
  {
    if ($value === null) {
      $this->rating = $value;
      return;
    }
    if ($value < 1 || $value > 5) {
      throw new Exception("Rating must be between 1 and 5");
    }

    $this->rating = $value;
  }

  public function getAll()
  {
    $queryExecute = $this->db->prepare(
      "SELECT title, type, genre, rating, is_watched, created_at FROM movies ORDER BY created_at DESC",
    );
    $queryExecute->execute();
    return $queryExecute->fetchAll(\PDO::FETCH_ASSOC);
  }

  public function getIs_watched()
  {
    return $this->is_watched;
  }

  public function setIs_watched($value)
  {
    $this->is_watched = $value;
  }

  public function register()
  {
    $queryExecute = $this->db
      ->prepare("INSERT INTO `movies`(`title`, `type`, `genre`, `rating`, `is_watched`)
			VALUES (:title, :type, :genre, :rating, :is_watched)");

    $queryExecute->bindValue(":title", $this->title, PDO::PARAM_STR);
    $queryExecute->bindValue(":type", $this->type, PDO::PARAM_STR);
    $queryExecute->bindValue(":genre", $this->genre, PDO::PARAM_STR);
    $queryExecute->bindValue(":rating", $this->rating, PDO::PARAM_INT);
    $queryExecute->bindValue(":is_watched", $this->is_watched, PDO::PARAM_INT);

    return $queryExecute->execute();
  }
}
