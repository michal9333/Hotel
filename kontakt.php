<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontakt - Forest Hotel</title>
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
        <h1>Kontakt</h1>
        <p>Tu nájdete naše kontaktné informácie.</p>
        <p><strong>Adresa:</strong> Lesná 123, 987 65 Lesné Mesto</p>
        <p><strong>Telefón:</strong> +421 123 456 789</p>
        <p><strong>Email:</strong> info@foresthotel.sk</p>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>