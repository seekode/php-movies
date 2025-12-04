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
        if (empty($value)) throw new Exception('title is required');
        if (strlen($value) > 255) throw new Exception('title must be under 255 characters');

        $this->title = htmlspecialchars($value);
    }

    public function getType()
    {
        return $this->type;
    }
    public function setType($value)
    {
        if (empty($value)) throw new Exception('title is required');
        if ($value != 'film') throw new Exception('film');
    }

    public function getGenre()
    {
        return $this->genre;
    }
    public function setGenre($value)
    {
        if (!empty($value)) {

            if ((strlen($value) > 255)) throw new Exception('genre must be under 255 characters');
        } else {
            $value = NULL;
        }
    }

    public function getRating()
    {
        return $this->rating;
    }
    public function setRating($value)
    {
        if (!empty($value)) {

            if (($value <= 1 && $value >= 5)) throw new Exception('choose under 1 - 5');
        }else {
            $value = NULL;
        }
    }

    public function getIsWatched()
    {
        return $this->is_watched;
    }
    public function setIsWatched($value)
    {
        if (($value == '1') || ($value == '-1')) throw new Exception('choose film or serie');
    }
    
    public function getCreateAt()
    {
        return $this->type;
    }
    
    public function getAll()
    {
        $queryExecute = $this->db->prepare("SELECT * FROM `movies` ORDER BY `created_at` DESC");

        $queryExecute->execute();
        return $queryExecute->fetch(PDO::FETCH_OBJ);
    }


    public function registerMovies()
    {
        $queryExecute = $this->db->prepare("INSERT INTO `movies`(`title`, `type`, `genre`, `rating`, `is_watched`) 
			VALUES (:title, :type, :genre, :rating, :is_watched)");

        $queryExecute->bindValue(':title', $this->title, PDO::PARAM_STR);
        $queryExecute->bindValue(':type', $this->type, PDO::PARAM_STR);
        $queryExecute->bindValue(':genre', $this->genre, PDO::PARAM_STR);
        $queryExecute->bindValue(':rating', $this->rating, PDO::PARAM_STR);
        $queryExecute->bindValue(':is_watched', $this->is_watched, PDO::PARAM_STR);

        return $queryExecute->execute();
    }
}
