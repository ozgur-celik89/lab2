<?php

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
}

