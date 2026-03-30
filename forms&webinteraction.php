
<?php
// Handle POST form submission
if ($_SERVER["REQUEST_METHOD"]
    ===
 "POST") {
   $raw = $_POST["username"];
   $safe = htmlspecialchars($raw);
}

 // $_POST
// Form data (POST method)

// $_GET
  // URL query parameters

// Sessions
session_start();
 // $_SESSION["user"] = $safe;
// GET params: page.php?id=5
$id = $_GET["id"] ?? 1;

// $_SESSION
// Persist data across pages

 //$_SERVER
 //Server & request info

 //$_FILES
// Uploaded file data
?>

