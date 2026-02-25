<?php
session_start();
?>
<!DOCTYPE html>
<html lang="sk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forest Hotel</title>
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
        .banner {
            background: url('https://images.unsplash.com/photo-1506744038136-46273834b3fb?auto=format&fit=crop&w=1350&q=80') no-repeat center center/cover;
            height: 400px;
            display: flex;
            justify-content: center;
            align-items: center;
            color: white; 
            text-shadow: 0, 0, 10px rgba(0, 0, 0, 0.7);
            font-size: 2.5em;
            font-weight: 700;
        }
        main {
            max-width: 960px;
            margin: 40px auto;
            padding: 0 20px;
        }
        section {
            margin-bottom: 40px;
        }
        h2 {
            border-bottom: 2px solid #2a7a4a;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        footer {
            background: #222;
            color: #bbb;
            text-align: center;
            padding: 15px 10px;
            font-size: 0.9em;
        }
        .rooms {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
        }
        .room {
            border: 1px solid #ccc;
            border-radius: 5px;
            padding: 15px;
            width: calc(33.333% - 20px);
            box-sizing: border-box;
            background: white;
        }
        .room img {
            max-width: 100%;
            border-radius: 5px;
        }
        .room h3 {
            margin: 10px 0;
        }
        .room p {
            margin: 5px 0;
        }
        .btm {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background: #2a7a4a;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
        }
        .btm:hover {
            background: #1f5c35;
        }
    </style>
</head>
<body>
    <header>
        <nav>
            <a href="index.php">Domov</a>
            <a href="#izby">Izby</a>
            <a href="rezervacia.php">Rezervácia</a>
            <a href="#kontakt">Kontakt</a>
        </nav>
    </header>

    <div class="banner">
        Váš konfort v srdci prírody
    </div>

    <main>
        <section>
            <h2>O nás</h2>
            <p>Vitajte v Forest Hoteli, kde sa stretáva príroda s luxusom. Naša misia je poskytnúť vám nezabudnuteľný zážitok v krásnom prostredí lesa, ideálne pre relax aj aktívny oddych.</p>
        </section>

        <section id="izby">
            <h2>Naše izby</h2>
            <div class="rooms">
                <div class="room">
                    <img src="izba.jpg" alt="Izba Standard" />
                    <h3>Izba Standard</h3>
                    <p>Priestranná izba s manželskou posteľou a výhľadom do záhrady.</p>
                    <p>Dostupná wifi</p>
                    <p class="price">Cena: 50€ / noc</p>
                    <a href="rezervacia.php?room=standard" class="btm">Rezervovať</a>
                </div>
                <div class="room">
                    <img src="izba deluxe.jpg" alt="Izba Deluxe" />
                    <h3>Izba Deluxe</h3>
                    <p>Luxusná izba s balkónom a výhľadom na les.</p>
                    <p>Dostupná wifi</p>
                    <p class="price">Cena: 80€ / noc</p>
                    <a href="rezervacia.php?room=deluxe" class="btm">Rezervovať</a>
                </div>
                <div class="room">
                    <img src="apartman.jpg" alt="Apartmán" />
                    <h3>Apartmán</h3>
                    <p>Priestranný apartmán s obývacou izbou.</p>
                    <p>Dostupná wifi</p>
                    <p class="price">Cena: 120€ / noc</p>
                    <a href="rezervacia.php?room=apartment" class="btm">Rezervovať</a>
                </div>
            </div>
        </section>

        <section id="kontakt">
            <h2>Kontakt</h2>
            <p>Adresa: Forest Hotel, Lesná 123, 987 65 Príroda</p>
            <p>Telefón: +421 123 456 789</p>
            <p>Email: <a href="mailto:michaljaklovsky@seznam.cz">michaljaklovsky@seznam.cz</a></p>
        </section>
    </main>

    <footer>
        &copy; 2025 Forest Hotel. Všetky práva vyhradené.
    </footer>
</body>
</html>