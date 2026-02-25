<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Izby - Forest Hotel</title>
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Domov</a>
            <a href="izby.php">Izby</a>
            <a href="rezervacia.php">Rezervácia</a>
            <a href="kontakt.php">Kontakt</a>
        </nav>
    </header>
    <main>
        <h1>Naše izby</h1>
        <p>Tu nájdete informácie o našich izbách.</p>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>