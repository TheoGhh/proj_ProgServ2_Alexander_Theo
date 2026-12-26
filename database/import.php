<?php

require_once __DIR__ . '/../src/autoloader.php';

use Database\Database;
use Tmdb\TmdbClient;
use Tmdb\TmdbImporter;

$importer = new TmdbImporter(new Database(), new TmdbClient());
$count = $importer->importMovies(150);

echo "$count films importés.\n";
