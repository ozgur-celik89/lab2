<?php
$title = "Lägg till";
include("includes/header.php");
?>

<h1>Lägg till i bucketlistan</h1>

<?php
// Standardvärden
$name = "";
$description = "";
$priority = "";

if (isset($_POST["name"])) {
  // Läs in formulärdata, trim tar bort mellanslag i början och slutet
  $name = trim($_POST["name"]);
  $description = trim($_POST["description"]);
  $priority = $_POST["priority"];

  // Kontrollera input
  $errors = [];

  if ($name == "") {
    array_push($errors, "Ange ett namn");
  }
  if ($description == "") {
    array_push($errors, "Ange en beskrivning");
  }
  if ($priority == "") {
    array_push($errors, "Välj en prioritet");
  }

  if (count($errors) == 0) {
    // Inga fel
    echo "<p class='success'>Allt ok!</p>";

    // Töm formuläret igen
    $name = "";
    $description = "";
    $priority = "";
  } else {
    // Skriv ut felen
    echo "<ul class='error'>";
    foreach ($errors as $error) {
      echo "<li>$error</li>";
    }
    echo "</ul>";
  }
}
?>

<form method="post" action="add.php">
  <label for="name">Namn</label>
  <input type="text" id="name" name="name" value="<?= htmlspecialchars($name) ?>">

  <label for="description">Beskrivning</label>
  <textarea id="description" name="description" rows="4"><?= htmlspecialchars($description) ?></textarea>

  <label for="priority">Prioritet (1 = högst, 5 = lägst)</label>
  <select id="priority" name="priority">
    <option value="">Välj prioritet</option>
    <?php for ($i = 1; $i <= 5; $i++) : ?>
      <option value="<?= $i ?>" <?php if ($priority == $i) echo "selected"; ?>><?= $i ?></option>
    <?php endfor; ?>
  </select>

  <button type="submit">Lägg till</button>
</form>

<?php include("includes/footer.php"); ?>
