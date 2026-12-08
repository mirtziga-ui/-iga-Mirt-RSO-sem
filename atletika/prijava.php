
<?php
session_start();
require_once "povezava.php";

$napaka = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $geslo = $_POST["geslo"] ?? "";

    if (empty($email) || empty($geslo)) {

        $napaka = "Izpolni vsa polja.";

    } else {

        $poizvedba = $conn->prepare(
            "SELECT id, ime, email, geslo
             FROM uporabniki
             WHERE email = ?"
        );

        $poizvedba->bind_param("s", $email);
        $poizvedba->execute();

        $rezultat = $poizvedba->get_result();

        if ($rezultat->num_rows === 1) {

            $uporabnik = $rezultat->fetch_assoc();

            if (password_verify($geslo, $uporabnik["geslo"])) {

                session_regenerate_id(true);

                $_SESSION["uporabnik_id"] = $uporabnik["id"];
                $_SESSION["uporabnik_ime"] = $uporabnik["ime"];

                header("Location: discipline.php");
                exit;

            } else {

                $napaka = "Napačen e-poštni naslov ali geslo.";
            }

        } else {

            $napaka = "Napačen e-poštni naslov ali geslo.";
        }

        $poizvedba->close();
    }
}
?>

<!DOCTYPE html>
<html lang="sl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prijava – Atletika</title>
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

        <h2>Prijava uporabnika</h2>

        <p>Prijavi se, če želiš dodajati nove atletske discipline.</p>

        <?php if ($napaka): ?>
            <p class="napaka">
                <?= htmlspecialchars($napaka) ?>
            </p>
        <?php endif; ?>

        <form method="POST" action="prijava.php">

            <div class="polje">
                <label for="email">E-poštni naslov</label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    required
                >
            </div>

            <div class="polje">
                <label for="geslo">Geslo</label>

                <input
                    type="password"
                    id="geslo"
                    name="geslo"
                    required
                >
            </div>

            <button type="submit" class="gumb">
                Prijavi se
            </button>

        </form>

        <p>
            Še nimaš računa?
            <a href="registracija.php">Registriraj se.</a>
        </p>

    </section>

</main>

<footer>
    <p>2026 Atletika – šolski projekt, avtor Žiga Mirt.</p>
</footer>

</body>
</html>
