<?php
ob_start(); ?>
<h1>Ma Collection</h1>
<form method="post" action="/movies">
  <div>
    <label for="title">Titre:</label>
    <input type="text" name="title" id="title">
      <?php if (!empty($error["register"])) { ?>
        <p><?php echo htmlspecialchars($error["register"]); ?></p>
      <?php } ?>
  </div>
  <div>
    <label for="type">Type:</label>
    <select name="type" id="type">
      <option value="film">Film</option>
      <option value="serie">Serie</option>
    </select>
    <div>
      <label for="is_watched">Vu:</label>
      <input type="checkbox" name="is_watched" id="is_watched" value="1">
    </div>
  </div>
  <button type="submit">Ajouter</button>
</form>

<h2>Mes Films</h2>
<div>
<?php if (!empty($allMovies)) { ?>
    <?php foreach ($allMovies as $movie) { ?>
      <p> <?php
      echo htmlspecialchars($movie["title"]) . "/";
      echo htmlspecialchars($movie["type"]);
      if (!empty($movie["genre"])) {
        echo htmlspecialchars($movie["genre"]);
      }
      if ($movie["is_watched"] !== 0) {
        echo "/Vu";
      } else {
        echo "/A voir";
      }
      ?> </p> <?php } ?>

  <?php } ?>
</div>
<?php render("default", true, [
  "title" => "Ma Collection",
  "content" => ob_get_clean(),
]);
?>
