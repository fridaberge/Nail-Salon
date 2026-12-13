<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$feilmelding = "";
$brukernavn = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $tilkobling = new mysqli(
        "localhost",
        "root",
        "",
        "neglesalong"
    );

    $tilkobling->set_charset("utf8mb4");

    $brukernavn = trim((string) ($_POST["user"] ?? ""));
    $passord = (string) ($_POST["pass"] ?? "");

    if ($brukernavn === "" || $passord === "") {
        $feilmelding = "Fyll inn brukernavn og passord.";
    } else {
        $stmt = $tilkobling->prepare(
            "SELECT kunde_id, fornavn, password
             FROM kunde
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $brukernavn);
        $stmt->execute();

        $kunde = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        $gyldigPassord = false;
        $erKlartekst = false;

        if ($kunde !== null) {
            $lagretPassord = (string) $kunde["password"];
            $passordInfo = password_get_info($lagretPassord);

            if ($passordInfo["algoName"] !== "unknown") {
                $gyldigPassord = password_verify(
                    $passord,
                    $lagretPassord
                );
            } else {
                // Midlertidig støtte for gamle testkontoer.
                $erKlartekst = true;

                $gyldigPassord = hash_equals(
                    $lagretPassord,
                    $passord
                );
            }
        }

        if ($gyldigPassord) {
            if (
                $erKlartekst ||
                password_needs_rehash(
                    $kunde["password"],
                    PASSWORD_DEFAULT
                )
            ) {
                $nyHash = password_hash(
                    $passord,
                    PASSWORD_DEFAULT
                );

                $kundeId = (int) $kunde["kunde_id"];

                $oppdater = $tilkobling->prepare(
                    "UPDATE kunde
                     SET password = ?
                     WHERE kunde_id = ?"
                );

                $oppdater->bind_param(
                    "si",
                    $nyHash,
                    $kundeId
                );

                $oppdater->execute();
                $oppdater->close();
            }

            session_regenerate_id(true);

            $_SESSION = [];
            $_SESSION["brukerid"] = (int) $kunde["kunde_id"];
            $_SESSION["fornavn"] = $kunde["fornavn"];
            $_SESSION["rolle"] = "kunde";

            $tilkobling->close();

            header("Location: /bergenails/loggetinnkunde2.php");
            exit;
        }

        $feilmelding = "Feil brukernavn og/eller passord.";
    }

    $tilkobling->close();
}
?>
<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="utf-8">
    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >
    <title>Innlogging – Berge Nails</title>
    <link rel="stylesheet" href="index.css">

    <style>
        .kunde-login-side {
            box-sizing: border-box;
            padding: 2rem 1rem 7rem;
        }

        .kunde-login-kort {
            box-sizing: border-box;
            width: 100%;
            max-width: 28rem;
            margin: 0 auto;
            padding: 2rem;
            background-color: lavender;
            border-radius: 12px;
        }

        .kunde-login-kort h1 {
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }

        .kunde-login-skjema {
            width: 100%;
            margin: 0;
        }

        .kunde-login-skjema label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: bold;
        }

        .kunde-login-skjema input {
            box-sizing: border-box;
            display: block;
            width: 100%;
            min-width: 0;
            margin: 0 0 1.2rem;
            padding: 0.8rem;
            border: 1px solid #888;
            border-radius: 5px;
            font: inherit;
            background-color: white;
        }

        .kunde-login-skjema button {
            box-sizing: border-box;
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #655285;
            border-radius: 5px;
            background-color: #655285;
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        .kunde-login-skjema button:hover {
            background-color: #51416c;
        }

        .kunde-login-feil {
            margin-bottom: 1rem;
            color: #a00000;
        }

        @media (max-width: 600px) {
            .kunde-login-kort {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main class="kunde-login-side">
        <section
            class="kunde-login-kort"
            aria-labelledby="kunde-login-overskrift"
        >
            <h1 id="kunde-login-overskrift">
                Innlogging for kunde
            </h1>

            <?php if ($feilmelding !== ""): ?>
                <p class="kunde-login-feil" role="alert">
                    <?= htmlspecialchars(
                        $feilmelding,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>
            <?php endif; ?>

            <form
                class="kunde-login-skjema"
                action="/bergenails/loginformkunde.php"
                method="post"
            >
                <label for="kunde-brukernavn">
                    Brukernavn
                </label>

                <input
                    id="kunde-brukernavn"
                    name="user"
                    type="text"
                    value="<?= htmlspecialchars(
                        $brukernavn,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    autocomplete="username"
                    required
                >

                <label for="kunde-passord">
                    Passord
                </label>

                <input
                    id="kunde-passord"
                    name="pass"
                    type="password"
                    autocomplete="current-password"
                    required
                >

                <button type="submit">
                    Logg inn
                </button>
            </form>
        </section>
    </main>

    <footer>
        <?php include __DIR__ . "/footer.php"; ?>
    </footer>
</body>
</html>