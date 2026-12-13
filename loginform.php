<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$feilmelding = "";
$brukernavn = "";

if (empty($_SESSION["admin_login_csrf"])) {
    $_SESSION["admin_login_csrf"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $brukernavn = trim((string) ($_POST["user"] ?? ""));
    $passord = (string) ($_POST["pass"] ?? "");
    $token = (string) ($_POST["csrf"] ?? "");

    if (
        !hash_equals(
            $_SESSION["admin_login_csrf"],
            $token
        )
    ) {
        $feilmelding = "Ugyldig skjema. Last siden på nytt.";
    } elseif ($brukernavn === "" || $passord === "") {
        $feilmelding = "Fyll inn brukernavn og passord.";
    } else {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $tilkobling = new mysqli(
            "localhost",
            "root",
            "",
            "neglesalong"
        );

        $tilkobling->set_charset("utf8mb4");

        $stmt = $tilkobling->prepare(
            "SELECT ansattID, fornavn, password, rolle
             FROM ansatt
             WHERE username = ?
             LIMIT 1"
        );

        $stmt->bind_param("s", $brukernavn);
        $stmt->execute();

        $ansatt = $stmt->get_result()->fetch_assoc();

        $stmt->close();

        $gyldigInnlogging =
            $ansatt !== null &&
            $ansatt["rolle"] === "admin" &&
            password_verify(
                $passord,
                (string) $ansatt["password"]
            );

        if ($gyldigInnlogging) {
            if (
                password_needs_rehash(
                    $ansatt["password"],
                    PASSWORD_DEFAULT
                )
            ) {
                $nyHash = password_hash(
                    $passord,
                    PASSWORD_DEFAULT
                );

                $ansattId = (int) $ansatt["ansattID"];

                $oppdater = $tilkobling->prepare(
                    "UPDATE ansatt
                     SET password = ?
                     WHERE ansattID = ?"
                );

                $oppdater->bind_param(
                    "si",
                    $nyHash,
                    $ansattId
                );

                $oppdater->execute();
                $oppdater->close();
            }

            session_regenerate_id(true);

            $_SESSION = [];
            $_SESSION["brukerid"] = (int) $ansatt["ansattID"];
            $_SESSION["fornavn"] = $ansatt["fornavn"];
            $_SESSION["rolle"] = "admin";

            $tilkobling->close();

            header("Location: /bergenails/loggetinn2.php");
            exit;
        }

        $feilmelding =
            "Feil brukernavn/passord eller manglende administratortilgang.";

        $tilkobling->close();
    }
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
    <title>Admininnlogging – Berge Nails</title>
    <link rel="stylesheet" href="index.css">

    <style>
        .admin-login-side {
            box-sizing: border-box;
            padding: 2rem 1rem 7rem;
        }

        .admin-login-kort {
            box-sizing: border-box;
            width: 100%;
            max-width: 28rem;
            margin: 0 auto;
            padding: 2rem;
            border-radius: 12px;
            background: lavender;
        }

        .admin-login-kort h1 {
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            text-align: center;
        }

        .admin-login-skjema {
            width: 100%;
            margin: 0;
        }

        .admin-login-skjema label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: bold;
        }

        .admin-login-skjema input:not([type="hidden"]) {
            box-sizing: border-box;
            display: block;
            width: 100%;
            min-width: 0;
            margin: 0 0 1.2rem;
            padding: 0.8rem;
            border: 1px solid #888;
            border-radius: 5px;
            background: white;
            font: inherit;
        }

        .admin-login-skjema button {
            width: 100%;
            padding: 0.8rem;
            border: 0;
            border-radius: 5px;
            background: #655285;
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        .admin-login-feil {
            margin-bottom: 1rem;
            color: #a00000;
        }
    </style>
</head>
<body>
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main class="admin-login-side">
        <section class="admin-login-kort">
            <h1>Innlogging for admin</h1>

            <?php if ($feilmelding !== ""): ?>
                <p class="admin-login-feil" role="alert">
                    <?= htmlspecialchars(
                        $feilmelding,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>
                </p>
            <?php endif; ?>

            <form
                class="admin-login-skjema"
                action="/bergenails/login2.php"
                method="post"
            >
                <input
                    type="hidden"
                    name="csrf"
                    value="<?= htmlspecialchars(
                        $_SESSION["admin_login_csrf"],
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                >

                <label for="admin-brukernavn">
                    Brukernavn
                </label>

                <input
                    id="admin-brukernavn"
                    name="user"
                    type="text"
                    autocomplete="username"
                    value="<?= htmlspecialchars(
                        $brukernavn,
                        ENT_QUOTES,
                        "UTF-8"
                    ) ?>"
                    required
                >

                <label for="admin-passord">
                    Passord
                </label>

                <input
                    id="admin-passord"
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