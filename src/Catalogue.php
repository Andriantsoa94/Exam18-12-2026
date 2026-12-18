<?php
declare(strict_types=1);

namespace Bungalows;

use PDO;

final class Catalogue
{
    /** Le bungalow (id, nom, capacite, prix_base) ou null s'il n'existe pas. */
    public static function bungalow(PDO $db, int $id): ?array
    {
        $st = $db->prepare('SELECT * FROM bungalow WHERE id = ?');
        $st->execute([$id]);
        return $st->fetch() ?: null;
    }
}
