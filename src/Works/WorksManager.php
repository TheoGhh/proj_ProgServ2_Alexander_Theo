<?php

namespace Works;

use Database\Database;

class WorksManager implements WorksManagerInterface {
    const WORKS_PER_PAGE = 100;

    private \PDO $pdo;

    public function __construct(Database $database) {
        $this->pdo = $database->getPdo();
    }

    public function getWorks(string $type, int $page): array {
        $sql = "SELECT id, titre, date_sortie, affiche, type FROM oeuvres";

        if ($type !== '') {
            $sql .= " WHERE type = :type";
        }

        $sql .= " ORDER BY date_sortie DESC, id DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);

        if ($type !== '') {
            $stmt->bindValue(':type', $type);
        }

        $stmt->bindValue(':limit', self::WORKS_PER_PAGE, \PDO::PARAM_INT);
        $stmt->bindValue(':offset', ($page - 1) * self::WORKS_PER_PAGE, \PDO::PARAM_INT);

        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function countWorks(string $type): int {
        $sql = "SELECT COUNT(*) FROM oeuvres";

        if ($type !== '') {
            $sql .= " WHERE type = :type";
        }

        $stmt = $this->pdo->prepare($sql);

        if ($type !== '') {
            $stmt->bindValue(':type', $type);
        }

        $stmt->execute();

        return (int) $stmt->fetchColumn();
    }
}
