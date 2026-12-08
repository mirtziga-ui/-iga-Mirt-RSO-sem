
<?php
session_start();
require_once "povezava.php";

$napaka = "";
$uspeh = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $ime = trim($_POST["ime"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $geslo = $_POST["geslo"] ?? "";
    $ponovi_geslo = $_POST["ponovi_geslo"] ?? "";

    if (
        empty($ime) ||
        empty($email) ||
        empty($geslo) ||
        empty($ponovi_geslo)
    ) {
        $napaka = "Izpolni vsa polja.";
    } elseif (strlen($ime) < 2) {
        $napaka = "Ime mora vsebovati vsaj 2 znaka.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $napaka = "Vpiši veljaven e-poštni naslov.";
    } elseif (strlen($geslo) < 8) {
        $napaka = "Geslo mora vsebovati vsaj 8 znakov.";
    } elseif ($geslo !== $ponovi_geslo) {
        $napaka = "Gesli se ne ujemata.";
    } else {

        $preveri = $conn->prepare(
            "SELECT id FROM uporabniki WHERE email = ?"
        );

        $preveri->bind_param("s", $email);
        $preveri->execute();

        $rezultat = $preveri->get_result();

        if ($rezultat->num_rows > 0) {

            $napaka = "Ta e-poštni naslov je že registriran.";

        } else {

            $varno_geslo = password_hash(
                $geslo,
                PASSWORD_DEFAULT
            );

            $vstavi = $conn->prepare(
                "INSERT INTO uporabniki (ime, email, geslo)
                 VALUES (?, ?, ?)"
            );

            $vstavi->bind_param(
                "sss",
                $ime,
                $email,
                $varno_geslo
            );

            if ($vstavi->execute()) {

                $uspeh = "Registracija je uspešna! Zdaj se lahko prijaviš.";

            } else {

                $napaka = "Pri registraciji je prišlo do napake.";
            }

            $vstavi->close();
        }

        $preveri->close();
    }
}
?>

<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registracija – Atletika</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <h1>ATLETIKA</h1>
    <p>Hitreje. Višje. Močneje.</p>

 <nav>
    <ul>
        <li><a href="Untitled-1.html">Domov</a></li>
    </ul>
</nav>
</header>

<main class="stran">

    <section class="panel">

        <h2>Registracija uporabnika</h2>

        <p>Ustvari račun in dodajaj nove atletske discipline.</p>

        <?php if ($napaka): ?>
            <p class="napaka">
                <?= htmlspecialchars($napaka) ?>
            </p>
        <?php endif; ?>

        <?php if ($uspeh): ?>
            <p class="uspeh">
                <?= htmlspecialchars($uspeh) ?>
                <br>
                <a href="prijava.php">Prijavi se tukaj.</a>
            </p>
        <?php endif; ?>

        <form method="POST" action="registracija.php">

            <div class="polje">
                <label for="ime">Ime in priimek</label>
                <input
                    type="text"
                    id="ime"
                    name="ime"
                    required
                    minlength="2"
                    value="<?= htmlspecialchars($ime ?? '') ?>"
                >
            </div>

            <div class="polje">
                <label for="email">E-poštni naslov</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                    value="<?= htmlspecialchars($email ?? '') ?>"
                >
            </div>

            <div class="polje">
                <label for="geslo">Geslo</label>
                <input
                    type="password"
                    id="geslo"
                    name="geslo"
                    required
                    minlength="8"
                >
            </div>

            <div class="polje">
                <label for="ponovi_geslo">Ponovi geslo</label>
                <input
                    type="password"
                    id="ponovi_geslo"
                    name="ponovi_geslo"
                    required
                >
            </div>

            <button type="submit" class="gumb">
                Registriraj se
            </button>

        </form>

        <p>
            Že imaš račun?
            <a href="prijava.php">Prijavi se.</a>
        </p>

    </section>

</main>

<footer>
    <p>2026 Atletika – šolski projekt, avtor Žiga Mirt.</p>
</footer>

</body>
</html>
