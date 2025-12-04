<?php
use Models\Movie;

$movie = new Movie;
$result = $movie->getAll();
var_dump($result);

$error = [];

if (!empty($_POST)) {
    $user = new Models\Movie();
    
	try {
        $user->setTitle($_POST['title']);
	} catch (\Exception $e) {
        $error['title'] = $e->getMessage();
	}
	try {
        $user->setType($_POST['type']);
	} catch (\Exception $e) {
        $error['type'] = $e->getMessage();
	}
	try {
        $user->setRating($_POST['rating']);
	} catch (\Exception $e) {
        $error['rating'] = $e->getMessage();
	}
	try {
        $user->setGenre($_POST['genre']);
	} catch (\Exception $e) {
        $error['genre'] = $e->getMessage();
	}
	try {
        $user->setGenre($_POST['is_watched']);
	} catch (\Exception $e) {
        $error['is_watched'] = $e->getMessage();
	}
    
	if (empty($error)) {
        if ($user->registerMovies()) {
            redirectTo('movies');
		} else {
            $error['global'] = 'Echec de l\'enregistrement';
		}
	}
}

render('movies', false, [
    'error' => $error,
]);
