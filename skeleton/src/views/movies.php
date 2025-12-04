<?php ob_start() ?>

<h1>Ma collection</h1>

<form method="POST">
    <label for="title">titre of the movie</label>
    <input id="title" type="text" name="title" placeholder="title" required>
    <?php if (!empty($error) && !empty($error['title'])) {
    ?><small><?= $error['title'] ?></small> <?php
                                            } ?>

    <label for="type">type</label>
    <input id="type" type="text" name="type" placeholder="Film or serie" required>
    <?php if (!empty($error) && !empty($error['type'])) {
    ?><small><?= $error['type'] ?></small> <?php
                                            } ?>


    <label for="genre">Genre</label>
    <input id="genre" type="text" name="genre" placeholder="genre">
    <?php if (!empty($error) && !empty($error['genre'])) {
    ?><small><?= $error['genre'] ?></small> <?php
                                        } ?>
    <label for="rating">Rating</label>
    <input id="rating" type="text" name="rating" placeholder="rating 1-5">
    <?php if (!empty($error) && !empty($error['rating'])) {
    ?><small><?= $error['rating'] ?></small> <?php
                                            } ?>

    <label for="is_watched">Wached</label>
    <input id="is_watched" type="text" name="is_watched" placeholder="Yes : 1 or No: -1">
    <?php if (!empty($error) && !empty($error['is_watched'])) {
    ?><small><?= $error['is_watched'] ?></small> <?php
                                            } ?>
    <button type="submit" name="soumission">Sousmettre</button>

    <?php
    render('default', true, [
        'title' => 'Acceuil',
        'css' => 'index',
        'content' => ob_get_clean(),
    ]);
    ?>