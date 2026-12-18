<?php
declare(strict_types=1);

require __DIR__ . '/B-outils.php';

use Bungalows\{Base, Clients};

$db = Base::enMemoire();
$db->exec(file_get_contents(__DIR__ . '/../seed.sql'));

$jour = '2026-12-18';

verifier('Rakoto : 2 sejours termines en 2026', 2, Clients::sejoursTermines($db, 'rakoto@exemple.mg', $jour));
verifier('Rakoto : trim + majuscules', 2, Clients::sejoursTermines($db, '  RAKOTO@EXEMPLE.MG  ', $jour));
verifier('Faly : 5 sejours termines en 2025-2026', 5, Clients::sejoursTermines($db, 'faly@exemple.mg', $jour));
verifier('Rasoa : 0 sejour termine (sejour en jan. 2027)', 0, Clients::sejoursTermines($db, 'rasoa@exemple.mg', $jour));
verifier('Client inconnu : 0 sejour', 0, Clients::sejoursTermines($db, 'inconnu@exemple.mg', $jour));
verifier('Email vide : 0 sejour', 0, Clients::sejoursTermines($db, '   ', $jour));
verifier('Rasoa : 1 sejour termine le jour meme du depart', 1, Clients::sejoursTermines($db, 'rasoa@exemple.mg', '2027-01-16'));

$db->exec(
    "UPDATE reservation
     SET statut = 'ANNULEE'
     WHERE id = (
         SELECT id FROM reservation
         WHERE email = 'rakoto@exemple.mg' AND depart <= '2026-12-18'
         LIMIT 1
     )"
);
verifier('Rakoto : 1 sejour apres annulation d un sejour termine', 1, Clients::sejoursTermines($db, 'rakoto@exemple.mg', $jour));

bilan();
