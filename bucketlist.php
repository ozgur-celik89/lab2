<?php
$title = "Bucketlist";
include("includes/header.php");
?>

<h1>Min bucketlist</h1>

<?php
$bucketlist = new Bucketlist();

// Radera sak om radera-knappen har klickats
if (isset($_POST["deleteid"])) {
  if ($bucketlist->deleteItem($_POST["deleteid"])) {
    echo "<p class='success'>Saken är raderad!</p>";
  }
}

// Hämta alla saker
$items = $bucketlist->getItems();

if (count($items) == 0) {
  echo "<p>Din bucketlist är tom.</p>";
}
?>

<?php foreach ($items as $item) : ?>
  <article class="item">
    <h2><?= htmlspecialchars($item["name"]) ?></h2>
    <p><?= htmlspecialchars($item["description"]) ?></p>
    <p class="info">Prioritet: <?= $item["priority"] ?> | Tillagd: <?= $item["created_at"] ?></p>

    <form method="post" action="bucketlist.php">
      <input type="hidden" name="deleteid" value="<?= $item["id"] ?>">
      <button type="submit">Radera</button>
    </form>
  </article>
<?php endforeach; ?>

<?php include("includes/footer.php"); ?>
