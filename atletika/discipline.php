

<?php
session_start();

require_once "povezava.php";

$prijavljen = isset($_SESSION["uporabnik_id"]);

$rezultat = $conn->query(
    "SELECT ime, opis, slika
     FROM discipline
     ORDER BY datum_dodajanja DESC"
);
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Atletske discipline</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>ATLETIKA</h1>
    <p>Hitreje. Višje. Močneje.</p>

    <nav>
        <ul>
            <li><a href="Untitled-1.html">Domov</a></li>
            <li><a href="discipline.php">Discipline</a></li>
            <li><a href="kontakt.html">Kontakt</a></li>

            <?php if ($prijavljen): ?>
                <li><a href="dodaj_disciplino.php">Dodaj disciplino</a></li>
                <li><a href="odjava.php">Odjava</a></li>
            <?php else: ?>
                <li><a href="prijava.php">Prijava</a></li>
                <li><a href="registracija.php">Registracija</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<main class="stran">

    <?php if ($prijavljen): ?>
        <section class="panel">
            <h2>Dobrodošel, <?= htmlspecialchars($_SESSION["uporabnik_ime"]) ?>!</h2>
            <p>Zdaj lahko dodaš svojo atletsko disciplino.</p>
            <a href="dodaj_disciplino.php" class="gumb">
                + Dodaj novo disciplino
            </a>
        </section>
    <?php else: ?>
        <section class="panel">
            <h2>Dodaj svojo disciplino!</h2>
            <p>Za dodajanje discipline se najprej prijavi.</p>
            <a href="prijava.php" class="gumb">Prijava</a>
            <a href="registracija.php" class="gumb gumb-svetel">Registracija</a>
        </section>
    <?php endif; ?>

    <section class="panel">
        <h2>Spoznaj atletske discipline</h2>
        <p>
            Atletika vključuje različne športne discipline,
            ki preizkušajo hitrost, moč, koordinacijo in vzdržljivost.
        </p>
    </section>

    <section class="kartice">

        <article class="panel kartica">
            <img src="slike/sprint.jpg" alt="Sprint">
            <h2>Tek</h2>
            <p>Pri teku so pomembni hitrost, ritem, tehnika in vzdržljivost.</p>
            <ul>
                <li>Sprint na 60, 100, 200 in 400 m</li>
                <li>Tek na 800 in 1500 m</li>
                <li>Dolge proge in maraton</li>
                <li>Štafetni teki</li>
            </ul>
        </article>

        <article class="panel kartica">
            <img src="slike/skok.jpg" alt="Atletski skok">
            <h2>Skoki</h2>
            <p>Cilj skakalnih disciplin je doseči čim večjo višino ali dolžino.</p>
            <ul>
                <li>Skok v višino</li>
                <li>Skok v daljino</li>
                <li>Troskok</li>
                <li>Skok s palico</li>
            </ul>
        </article>

        <article class="panel kartica">
            <img src="slike/met.jpg" alt="Atletski met">
            <h2>Meti</h2>
            <p>Metalne discipline zahtevajo moč, ravnotežje in pravilno tehniko.</p>
            <ul>
                <li>Met kopja</li>
                <li>Met diska</li>
                <li>Suvanje krogle</li>
                <li>Met kladiva</li>
            </ul>
        </article>

        <article class="panel kartica">
            <img src="slike/mnogoboj.png" alt="Atletski mnogoboj">
            <h2>Mnogoboj</h2>
            <p>Tekmovalci sodelujejo v več disciplinah in zbirajo točke glede na rezultate.</p>
            <ul>
                <li>Deseteroboj</li>
                <li>Sedmeroboj</li>
                <li>Tekaške discipline</li>
                <li>Skoki in meti</li>
            </ul>
        </article>

    </section>

    <section class="nove-discipline">
        <h2>Dodane atletske discipline</h2>

        <div class="seznam-disciplin">

            <?php if ($rezultat && $rezultat->num_rows > 0): ?>

                <?php while ($disciplina = $rezultat->fetch_assoc()): ?>

                    <div class="kartica-discipline">
                        <h3><?= htmlspecialchars($disciplina["ime"]) ?></h3>

                        <p><?= nl2br(htmlspecialchars($disciplina["opis"])) ?></p>

                        <?php if (!empty($disciplina["slika"])): ?>
                            <img
                                src="<?= htmlspecialchars($disciplina["slika"]) ?>"
                                alt="<?= htmlspecialchars($disciplina["ime"]) ?>"
                            >
                        <?php endif; ?>
                    </div>

                <?php endwhile; ?>

            <?php else: ?>

                <p>Trenutno še ni dodanih novih disciplin.</p>

            <?php endif; ?>

        </div>
    </section>

    <section class="panel">
        <h2>Zakaj trenirati atletiko?</h2>
        <ul>
            <li>Izboljšuje telesno pripravljenost.</li>
            <li>Razvija hitrost, moč in koordinacijo.</li>
            <li>Uči discipline in vztrajnosti.</li>
            <li>Spodbuja sodelovanje in športni duh.</li>
        </ul>

        <a href="kontakt.html" class="gumb">Pošlji vprašanje</a>
    </section>

</main>

<footer>
    <p>2026 Atletika – šolski projekt, avtor - Žiga Mirt.</p>
    <a href="Untitled-1.html">Nazaj na domačo stran</a>
</footer>

<script src="skripta.js"></script>

</body>
</html>
```