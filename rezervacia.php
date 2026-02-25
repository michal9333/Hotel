<?php
session_start();
$room = isset($_GET['room']) ? htmlspecialchars($_GET['room']) : '';
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rezervácia - Forest Hotel</title>
    <style>
        body {
            font-family: `Segoe UI`, Tahoma, Geneva, Verdana, sans-serif;
            margin: 0; padding: 0;
            background-color: #f0f4f8;
            color: #333;
        }
        header {
            background-color: #2a7a4a;
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        nav a {
            color: white; text-decoration: none;
            margin-left: 20px;
            font-weight: 600;
        }
        nav a:hover {
            text-decoration: underline;
        }
        main {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 20px;
        }
        h1 {
            border-bottom: 2px solid #2a7a4a;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        input, select, textarea {
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1em;
        }
        button {
            background: #2a7a4a;
            color: white;
            border: none;
            padding: 10px 15px;
            cursor: pointer;
            border-radius: 5px;
            font-weight: 600;
        }
        button:hover {
            background: #1f5c35;
        }
    </style>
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
        <h1>Rezervácia</h1>
        <form action="process_reservation.php" method="POST">
            <label for="name">Meno a priezvisko:</label>
            <input type="text" id="name" name="name" required>

            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="room">Vyberte izbu:</label>
            <select id="room" name="room" required>
                <option value="standard" <?php if ($room === 'standard') echo 'selected'; ?>>Izba Standard</option>
                <option value="deluxe" <?php if ($room === 'deluxe') echo 'selected'; ?>>Izba Deluxe</option>
                <option value="apartment" <?php if ($room === 'apartment') echo 'selected'; ?>>Apartmán</option>
            </select>

            <label for="checkin">Dátum príchodu:</label>
            <input type="date" id="checkin" name="checkin" required>

            <label for="checkout">Dátum odchodu:</label>
            <input type="date" id="checkout" name="checkout" required>

            <label for="message">Poznámky:</label>
            <textarea id="message" name="message" rows="4"></textarea>

            <button type="submit">Odoslať rezerváciu</button>
        </form>
    </main>
    <?php include __DIR__ . '/footer.php'; ?>
</body>
</html>