<?php
require_once __DIR__ . '/config/config.php';
require_once BASE_PATH . '/src/connexion.php';
require_once BASE_PATH . '/src/validation.php';
require_once BASE_PATH . '/src/api.php';

$pdo = connexionBdd();

$erreurs = [];

$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // --- Récupération ---
    $idArme      = $_POST['id_arme'] ?? '';
    $idFinition  = $_POST['id_finition'] ?? '';
    $floatValeur = $_POST['float_valeur'] ?? '';
    $patternSeed = $_POST['pattern_seed'] ?? '';
    $nametag     = trim($_POST['nametag'] ?? '');
    $estStattrak = isset($_POST['est_stattrak']);

    // --- Validation des champs ---
    $erreurs = ValiderExemplaire($idArme, $idFinition, $floatValeur, $patternSeed, $nametag);

    // --- Vérification avec l'API ---
    if (empty($erreurs)) {
        $req = $pdo->prepare("SELECT nom FROM Arme WHERE id_arme = ?");
        $req->execute([(int) $idArme]);
        $nomArme = $req->fetchColumn();

        $req = $pdo->prepare("SELECT nom FROM Finition WHERE id_finition = ?");
        $req->execute([(int) $idFinition]);
        $nomFinition = $req->fetchColumn();

        if ($nomArme === false || $nomFinition === false) {
            $erreurs[] = "Arme ou finition introuvable.";
        } else {
            $skinApi = trouverSkinApi($nomArme, $nomFinition);

            if ($skinApi === null) {
                $erreurs[] = "« $nomArme | $nomFinition » n'existe pas dans CS2.";
            } elseif ($floatValeur < $skinApi['min_float'] || $floatValeur > $skinApi['max_float']) {
                $erreurs[] = "Pour ce skin, le float doit être entre "
                    . $skinApi['min_float'] . " et " . $skinApi['max_float'] . ".";
            }
        }
    }

    // --- Insertion ---
    if (empty($erreurs)) {
        $pdo->beginTransaction();

        // 1. Ce skin existe-t-il déjà dans notre BDD ?
        $req = $pdo->prepare("SELECT id_skin FROM Skin WHERE id_arme = ? AND id_finition = ?");
        $req->execute([(int) $idArme, (int) $idFinition]);
        $idSkin = $req->fetchColumn();

        // 2. Sinon, on le crée avec les infos de l'API
        if ($idSkin === false) {
            $req = $pdo->prepare("
                INSERT INTO Skin (rarete, collection, float_min, float_max, id_arme, id_finition, image)
                VALUES (:rarete, :collection, :float_min, :float_max, :id_arme, :id_finition, :image)
            ");
            $req->execute([
                'rarete'      => $skinApi['rarity']['name'] ?? 'Inconnue',
                'collection'  => $skinApi['collections'][0]['name'] ?? null,
                'float_min'   => $skinApi['min_float'],
                'float_max'   => $skinApi['max_float'],
                'id_arme'     => (int) $idArme,
                'id_finition' => (int) $idFinition,
                'image'       => $skinApi['image'],
            ]);
            $idSkin = $pdo->lastInsertId();
        }

        // 3. On ajoute l'exemplaire
        $req = $pdo->prepare("
            INSERT INTO Exemplaire (float_valeur, pattern_seed, est_stattrak, nametag, id_skin)
            VALUES (:float_valeur, :pattern_seed, :est_stattrak, :nametag, :id_skin)
        ");
        $req->execute([
            'float_valeur' => $floatValeur,
            'pattern_seed' => (int) $patternSeed,
            'est_stattrak' => $estStattrak ? 1 : 0,
            'nametag'      => $nametag !== '' ? $nametag : null,
            'id_skin'      => (int) $idSkin,
        ]);

        $pdo->commit();

        header('Location: ajouterSkin.php?succes=1');
        exit;
    }
}

$armes     = $pdo->query("SELECT id_arme, nom FROM Arme ORDER BY nom")->fetchAll();
$finitions = $pdo->query("SELECT id_finition, nom FROM Finition ORDER BY nom")->fetchAll();

$titrePage = "Ajouter un skin";
require_once BASE_PATH . '/includes/headers.php';
?>
<main class="contenu">
    <h2>Ajouter un skin</h2>

    <?php if (!empty($erreurs)) { ?>
        <div class="erreurs">
            <?php foreach ($erreurs as $erreur) { ?>
                <p><?= e($erreur) ?></p>
            <?php } ?>
        </div>
    <?php } ?>
    <?php if (isset($_GET['succes'])) { ?>
        <div class="succes">
            <p>Skin ajouté avec succès !</p>
        </div>
    <?php } ?>
    <form method="post" class="formulaire">

        <label for="id_arme">Arme</label>
        <select name="id_arme" id="id_arme" required>
            <option value="">-- Choisir une arme --</option>
            <?php foreach ($armes as $arme) : ?>
                <option value="<?= $arme['id_arme'] ?>"><?= htmlspecialchars($arme['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="id_finition">Finition</label>
        <select name="id_finition" id="id_finition" required>
            <option value="">-- Choisir une finition --</option>
            <?php foreach ($finitions as $finition) : ?>
                <option value="<?= $finition['id_finition'] ?>"><?= htmlspecialchars($finition['nom']) ?></option>
            <?php endforeach; ?>
        </select>

        <label for="float_valeur">Float</label>
        <input type="number" name="float_valeur" id="float_valeur" min="0" max="1" step="0.000000001" required placeholder="0-0.9">

        <label for="pattern_seed">Pattern seed</label>
        <input type="number" name="pattern_seed" id="pattern_seed" min="0" max="1000" required placeholder="0-999">

        <label for="nametag">Nametag (facultatif)</label>
        <input type="text" name="nametag" id="nametag" maxlength="30">

        <label class="case">
            <input type="checkbox" name="est_stattrak" value="1">
            StatTrak™
        </label>

        <button type="submit">Ajouter le skin</button>
    </form>
</main>

<?php require_once BASE_PATH . '/includes/footer.php'; ?>