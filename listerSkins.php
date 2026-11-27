<?php
require_once __DIR__ . '/config/config.php';
require_once BASE_PATH . '/src/connexion.php';
require_once BASE_PATH . '/src/helpers.php';

$pdo = connexionBdd();

$exemplaires = $pdo->query("
    SELECT Exemplaire.id_exemplaire,
           Exemplaire.float_valeur,
           Exemplaire.pattern_seed,
           Exemplaire.est_stattrak,
           Exemplaire.nametag,
           Arme.nom     AS nom_arme,
           Finition.nom AS nom_finition,
           Skin.rarete,
           Skin.image
    FROM Exemplaire
    JOIN Skin     ON Exemplaire.id_skin = Skin.id_skin
    JOIN Arme     ON Skin.id_arme = Arme.id_arme
    JOIN Finition ON Skin.id_finition = Finition.id_finition
    ORDER BY Exemplaire.id_exemplaire DESC
")->fetchAll();

$titrePage = "Liste des skins";
require_once BASE_PATH . '/includes/headers.php';
?>
<main class="contenu">
    <h2>Liste des skins</h2>

    <?php if (empty($exemplaires)) : ?>
        <p>Aucun skin pour le moment. <a href="ajouterSkin.php">Ajoute le premier !</a></p>
    <?php else : ?>
        <table class="liste">
            <thead>
                <tr>
                    <th></th>
                    <th>Skin</th>
                    <th>Rareté</th>
                    <th>Usure</th>
                    <th>Float</th>
                    <th>Pattern</th>
                    <th>Nametag</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($exemplaires as $ex) : ?>
                    <tr>
                        <td>
                            <?php if ($ex['image']) : ?>
                                <img src="<?= e($ex['image']) ?>" alt="">
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($ex['est_stattrak']) : ?>
                                <span class="stattrak">StatTrak™</span>
                            <?php endif; ?>
                            <?= e($ex['nom_arme']) ?> | <?= e($ex['nom_finition']) ?>
                        </td>
                        <td><?= e($ex['rarete']) ?></td>
                        <td><?= usure((float) $ex['float_valeur']) ?></td>
                        <td class="mono"><?= $ex['float_valeur'] ?></td>
                        <td><?= $ex['pattern_seed'] ?></td>
                        <td><?= $ex['nametag'] !== null ? '« ' . e($ex['nametag']) . ' »' : '—' ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</main>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>