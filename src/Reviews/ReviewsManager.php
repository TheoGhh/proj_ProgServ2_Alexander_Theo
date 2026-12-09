<?php

namespace Reviews;

use Database\Database;

class ReviewsManager implements ReviewsManagerInterface {
    private Database $database;

    public function __construct(Database $database) {
        $this->database = $database;
    }

    // Toutes les critiques du site, pour la modération (D4)
    public function getAllReviews(): array {
        $sql = "SELECT
                critiques.id,
                critiques.note,
                critiques.commentaire,
                critiques.date_creation,
                utilisateurs.nom_utilisateur AS auteur,
                acteurs.nom AS acteur,
                roles.personnage,
                oeuvres.titre
            FROM critiques
            JOIN utilisateurs ON critiques.id_utilisateur = utilisateurs.id
            JOIN roles        ON critiques.id_role        = roles.id
            JOIN acteurs      ON roles.id_acteur          = acteurs.id
            JOIN oeuvres      ON roles.id_oeuvre          = oeuvres.id
            ORDER BY critiques.date_creation DESC, critiques.id DESC";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // Supprime une critique, quel que soit son auteur
    public function deleteReview(int $id): bool {
        $sql = "DELETE FROM critiques WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        // rowCount() : nombre de lignes supprimées (0 si l'identifiant n'existe pas)
        return $stmt->rowCount() > 0;
    }
}
