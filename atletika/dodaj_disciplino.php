

<?php
session_start();

require_once "povezava.php";

$napaka = "";
$uspeh = "";

if (!isset($_SESSION["uporabnik_id"])) {
    header("Location: prijava.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $ime = trim($_POST["ime"] ?? "");
    $opis = trim($_POST["opis"] ?? "");

    if ($ime === "" || $opis === "") {
        $napaka = "Izpolni vsa obvezna polja.";
    } elseif (
        !isset($_FILES["slika"]) ||
        $_FILES["slika"]["error"] !== UPLOAD_ERR_OK
    ) {
        $napaka = "Izberi sliko za disciplino.";
    } elseif ($_FILES["slika"]["size"] > 5 * 1024 * 1024) {
        $napaka = "Slika je prevelika. Največja velikost je 5 MB.";
    } else {

        // Preverimo pravo vrsto datoteke
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $_FILES["slika"]["tmp_name"]);
        finfo_close($finfo);

        $dovoljene_slike = [
            "image/jpeg" => "jpg",
            "image/png"  => "png",
            "image/webp" => "webp"
        ];

        if (!isset($dovoljene_slike[$mime])) {
            $napaka = "Dovoljene so samo slike JPG, PNG in WEBP.";
        } else {

            $mapa = __DIR__ . "/slike/";

            if (!is_dir($mapa)) {
                mkdir($mapa, 0755, true);
            }

            // Ustvarimo naključno ime slike
            $imeDatoteke = bin2hex(random_bytes(16))
                . "." . $dovoljene_slike[$mime];

            $potSlike = $mapa . $imeDatoteke;

            if (move_uploaded_file(
                $_FILES["slika"]["tmp_name"],
                $potSlike
            )) {

                $slika = "slike/" . $imeDatoteke;
                $uporabnik_id = $_SESSION["uporabnik_id"];

                $stmt = $conn->prepare(
                    "INSERT INTO discipline
                    (uporabnik_id, ime, opis, slika)
                    VALUES (?, ?, ?, ?)"
                );

                $stmt->bind_param(
                    "isss",
                    $uporabnik_id,
                    $ime,
                    $opis,
                    $slika
                );

                if ($stmt->execute()) {
                    $uspeh = "Disciplina in slika sta bili uspešno dodani!";
                } else {
                    unlink($potSlike);
                    $napaka = "Napaka pri shranjevanju v podatkovno bazo.";
                }

                $stmt->close();

            } else {
                $napaka = "Slike ni bilo mogoče shraniti.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="sl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dodaj disciplino</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Dodaj novo atletsko disciplino</h1>

    <?php if ($napaka !== ""): ?>
        <p class="napaka">
            <?= htmlspecialchars($napaka) ?>
        </p>
    <?php endif; ?>

    <?php if ($uspeh !== ""): ?>
        <p class="uspeh">
            <?= htmlspecialchars($uspeh) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="" enctype="multipart/form-data">

        <label>Ime discipline:</label>
        <input type="text" name="ime" required>

        <label>Opis discipline:</label>
        <textarea name="opis" required></textarea
>

        <label>Izberi sliko discipline:</label>
        <input
            type="file"
            name="slika"
            accept="image/jpeg,image/png,image/webp"
            required
        >

        <button type="submit">Dodaj disciplino</button>

    </form>

    <p>
        <a href="discipline.php">Nazaj na discipline</a>
    </p>

</body>
</html>
