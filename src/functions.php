<?php

function render(string $component, array $data = []): void {
    // Le chemin est calculé avant `extract()` afin qu'une valeur de `$data` ne
    // puisse pas écraser la variable `$componentPath`.
    $componentPath = __DIR__ . '/../components/' . $component . '.php';

    // `extract()` transforme les clés du tableau en variables locales à la
    // fonction. `EXTR_SKIP` empêche d'écraser les variables qui existent déjà
    // ici (`$component`, `$data` et `$componentPath`).
    extract($data, EXTR_SKIP);

    // `require` et non `require_once`, afin de pouvoir afficher plusieurs fois
    // le même composant dans une même page.
    require $componentPath;
}

function getTopPerformances(PDO $pdo): array {
    $sql = "SELECT 
            roles.id as id_role,
            acteurs.nom as acteur,
            acteurs.photo,
            oeuvres.titre,
            roles.personnage,
            ROUND(AVG(critiques.note), 1) AS score
        FROM critiques
        JOIN roles   ON critiques.id_role = roles.id
        JOIN acteurs ON roles.id_acteur   = acteurs.id
        JOIN oeuvres ON roles.id_oeuvre   = oeuvres.id
        GROUP BY roles.id, acteurs.nom, acteurs.photo, oeuvres.titre, roles.personnage
        ORDER BY AVG(critiques.note) DESC, COUNT(critiques.id) DESC, roles.id ASC
        LIMIT 10";

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll();
}

function getLatestReviews(PDO $pdo): array {
    $sql = "SELECT
            critiques.id as id_critique,
            roles.id as id_role,
            utilisateurs.photo_utilisateur,
            utilisateurs.nom_utilisateur as utilisateur,
            critiques.date_creation,
            acteurs.nom,
            roles.personnage,
            oeuvres.titre,
            oeuvres.date_sortie,
            critiques.note,
            critiques.commentaire
        FROM critiques
        JOIN utilisateurs ON critiques.id_utilisateur = utilisateurs.id
        JOIN roles        ON critiques.id_role        = roles.id
        JOIN acteurs      ON roles.id_acteur          = acteurs.id
        JOIN oeuvres      ON roles.id_oeuvre          = oeuvres.id
        ORDER BY critiques.date_creation DESC, critiques.id DESC
        LIMIT 9";

    $stmt = $pdo->prepare($sql);

    $stmt->execute();

    return $stmt->fetchAll();
}

function getUserReviews(PDO $pdo, int $userId): array {
    $sql = "SELECT
    critiques.id AS id_critique,
    roles.id AS id_role,
    acteurs.nom AS acteur,
    roles.personnage,
    oeuvres.titre,
    oeuvres.date_sortie,
    critiques.date_creation,
    critiques.date_modification,
    critiques.note,
    critiques.commentaire
    FROM critiques
    JOIN roles ON critiques.id_role = roles.id
    JOIN acteurs ON roles.id_acteur = acteurs.id
    JOIN oeuvres ON roles.id_oeuvre = oeuvres.id
    WHERE critiques.id_utilisateur = :userId
    ORDER BY critiques.date_creation DESC, critiques.id DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':userId', $userId);
    $stmt->execute();

    return $stmt->fetchAll();
}

// t('nav.actors') au lieu de $translator->translate('nav.actors')
function t(string $key, array $params = []): string {
    global $translator;
    return $translator->translate($key, $params);
}
