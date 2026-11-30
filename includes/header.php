<?php include("includes/config.php"); ?>


<?php
// Varje sida sätter $title innan header.php inkluderas
$title = $title ?? "Min bucketlist";

// Filnamnet på sidan som visas, används för att markera aktiv länk i menyn
$current_page = basename($_SERVER["PHP_SELF"]);

// Menyns länkar: filnamn => text som visas
$menu = [
  "index.php"      => "Start",
  "bucketlist.php" => "Min bucketlist",
  "add.php"        => "Lägg till",
  "ai.php"         => "AI",
];
?>
<!DOCTYPE html>
<html lang="sv">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?> | Min bucketlist</title>
  <link rel="stylesheet" href="css/stylesheet.css">
</head>
<body>
  <header>
    <a href="index.php" class="logo">Min bucketlist</a>
    <nav>
      <ul>
        <?php foreach ($menu as $file => $label) : ?>
          <li>
            <a href="<?= $file ?>" <?= $file === $current_page ? 'class="active"' : '' ?>><?= $label ?></a>
          </li>
        <?php endforeach; ?>
      </ul>
    </nav>
  </header>

  <!-- main stängs i footer.php -->
  <main>
