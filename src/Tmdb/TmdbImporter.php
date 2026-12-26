<?php

namespace Tmdb;

use Database\Database;

class TmdbImporter {
    const IMAGE_URL = 'https://image.tmdb.org/t/p/w500';
    const MAX_ACTORS = 10;

    private \PDO $pdo;
    private TmdbClient $client;

    public function __construct(Database $database, TmdbClient $client) {
        $this->pdo = $database->getPdo();
        $this->client = $client;
    }

    public function importMovies(int $pages): int {
        $count = 0;

        for ($page = 1; $page <= $pages; $page++) {
            foreach ($this->client->getMovies($page) as $movie) {
                $workId = $this->saveMovie($movie);
                $cast = $this->client->getMovieCast($movie['id']);

                foreach (array_slice($cast, 0, self::MAX_ACTORS) as $actor) {
                    // Le personnage est obligatoire dans notre table roles
                    if (empty($actor['character'])) {
                        continue;
                    }

                    // La colonne personnage est limitée à 255 caractères
                    $character = mb_substr($actor['character'], 0, 255);

                    $actorId = $this->saveActor($actor);
                    $this->saveRole($character, $workId, $actorId);
                }

                $count++;
            }

            echo "Page $page/$pages terminée\n";
        }

        return $count;
    }

    private function saveMovie(array $movie): int {
        $sql = "INSERT INTO oeuvres (id_tmdb, titre, date_sortie, synopsis, type, affiche, saison)
            VALUES (:idTmdb, :title, :releaseDate, :synopsis, 'film', :poster, 0)
            ON DUPLICATE KEY UPDATE
                titre = VALUES(titre),
                date_sortie = VALUES(date_sortie),
                synopsis = VALUES(synopsis),
                affiche = VALUES(affiche)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idTmdb', $movie['id']);
        $stmt->bindValue(':title', $movie['title']);
        $stmt->bindValue(':releaseDate', $movie['release_date'] ?: null);
        $stmt->bindValue(':synopsis', $movie['overview'] ?: null);
        $stmt->bindValue(':poster', $this->getImageUrl($movie['poster_path']));
        $stmt->execute();

        $stmt = $this->pdo->prepare("SELECT id FROM oeuvres WHERE id_tmdb = :idTmdb AND type = 'film' AND saison = 0");
        $stmt->bindValue(':idTmdb', $movie['id']);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    private function saveActor(array $actor): int {
        $sql = "INSERT INTO acteurs (id_tmdb, nom, photo)
            VALUES (:idTmdb, :name, :photo)
            ON DUPLICATE KEY UPDATE
                nom = VALUES(nom),
                photo = VALUES(photo)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':idTmdb', $actor['id']);
        $stmt->bindValue(':name', $actor['name']);
        $stmt->bindValue(':photo', $this->getImageUrl($actor['profile_path']));
        $stmt->execute();

        $stmt = $this->pdo->prepare("SELECT id FROM acteurs WHERE id_tmdb = :idTmdb");
        $stmt->bindValue(':idTmdb', $actor['id']);
        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }

    private function saveRole(string $character, int $workId, int $actorId): void {
        // Si le rôle existe déjà, on ne change rien
        $sql = "INSERT INTO roles (personnage, id_oeuvre, id_acteur)
            VALUES (:character, :workId, :actorId)
            ON DUPLICATE KEY UPDATE personnage = personnage";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':character', $character);
        $stmt->bindValue(':workId', $workId);
        $stmt->bindValue(':actorId', $actorId);
        $stmt->execute();
    }

    // TMDB ne donne que la fin de l'URL, par exemple « /abc.jpg »
    private function getImageUrl(?string $path): ?string {
        return $path === null ? null : self::IMAGE_URL . $path;
    }
}
