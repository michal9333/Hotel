<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $room = htmlspecialchars($_POST['room']);
    $checkin = htmlspecialchars($_POST['checkin']);
    $checkout = htmlspecialchars($_POST['checkout']);
    $message = htmlspecialchars($_POST['message']);

    // Ceny za izby
    $prices = [
        'standard' => 50,
        'deluxe' => 80,
        'apartment' => 120
    ];

    // Výpočet počtu nocí
    $checkin_date = new DateTime($checkin);
    $checkout_date = new DateTime($checkout);
    $interval = $checkin_date->diff($checkout_date);
    $nights = $interval->days;

    // Výpočet celkovej ceny
    $price_per_night = isset($prices[$room]) ? $prices[$room] : 0;
    $total_price = $price_per_night * $nights;

    // Výstup
    echo "<h1>Ďakujeme, $name!</h1>";
    echo "<p>Vaša rezervácia bola prijatá.</p>";
    echo "<p>Izba: $room</p>";
    echo "<p>Dátum príchodu: $checkin</p>";
    echo "<p>Dátum odchodu: $checkout</p>";
    echo "<p>Počet nocí: $nights</p>";
    echo "<p>Cena za noc: $price_per_night €</p>";
    echo "<p><strong>Celkovo na zaplatenie: $total_price €</strong></p>";
} else {
    echo "Neplatná požiadavka.";
}
?>