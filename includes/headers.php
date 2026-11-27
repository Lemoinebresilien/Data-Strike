
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($titrePage); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="entete">
        <h1><?php echo e($nomDuSite); ?></h1>
        <nav class="navigation">
            <a href="/Data-strike/index.php">Acceuil</a>
        </nav>

        <nav class="navigation">
            <a href="/Data-strike/ajouterSkin.php">Ajouter un Skin</a>
            <a href="/Data-strike/listerSkins.php">Lister les Skins</a>
            <!-- <a href="">Supprimer un skin</a> -->
        </nav>
    </header>