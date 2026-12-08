<?php
session_start();

// Vide les données, puis détruit la session sur le serveur
$_SESSION = [];
session_destroy();

header('Location: /index.php');
exit;
