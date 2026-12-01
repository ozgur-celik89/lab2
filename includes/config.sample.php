<?php
// Mall för config.php
// Kopiera filen till config.php och fyll i dina egna databasuppgifter

$devoMode = true;

if ($devoMode) {
// Aktivera felmeddelanden
error_reporting(-1);
ini_set("display_errors", 1);
}

//Aktivera stöd för klassfiler
spl_autoload_register(function ($class_name) {
    include 'includes/classes/' . $class_name . '.class.php';
});

// Databasinställningar
if ($devoMode) {
  // Lokalt i XAMPP
  define("DBHOST", "localhost");
  define("DBUSER", "root");
  define("DBPASS", "");
  define("DBDATABASE", "labb2");
} else {
  // Vid publicering
  define("DBHOST", "localhost");
  define("DBUSER", "ditt_anvandarnamn");
  define("DBPASS", "ditt_losenord");
  define("DBDATABASE", "din_databas");
}
