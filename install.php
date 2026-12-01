<?php
include("includes/config.php");

$db = new mysqli(DBHOST, DBUSER, DBPASS, DBDATABASE);

if ($db->connect_error) {
  die("Connection failed: " . $db->connect_error);
}


// Skapa tabell
$sql = "
DROP TABLE IF EXISTS bucketlist;
CREATE TABLE bucketlist(
  id INT(11) PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  description TEXT NOT NULL,
  priority TINYINT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT current_timestamp()
);";

// Lägg till data
$sql .= "INSERT INTO bucketlist(name, description, priority) VALUES('Se norrsken', 'Åka till Abisko och se norrskenet.', 1);";

// Skicka SQL-frågan till servern
if ($db->multi_query($sql)) {
  echo "Tabell skapad ok!";
} else {
  echo "Fel vid skapande av tabell!";
}
