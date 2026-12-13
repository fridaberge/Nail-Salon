<?php
require_once __DIR__ . "/adminkontroll.php";

$bestillingsnummer = filter_var(
    $_GET["oppdaterID"] ?? "",
    FILTER_VALIDATE_INT,
    ["options" => ["min_range" => 1]]
);

if ($bestillingsnummer === false) {
    http_response_code(400);
    exit("Ugyldig eller manglende bestillingsnummer.");
}

$oppdaterDb = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$oppdaterDb->set_charset("utf8mb4");

$stmt = $oppdaterDb->prepare(
    "SELECT
        bestillingsnummer,
        kundenummer,
        ansattID,
        tid_fra,
        tid_til
     FROM timebestilling
     WHERE bestillingsnummer = ?
     LIMIT 1"
);

$stmt->bind_param("i", $bestillingsnummer);
$stmt->execute();

$bestilling = $stmt->get_result()->fetch_assoc();

$stmt->close();

if ($bestilling === null) {
    $oppdaterDb->close();

    http_response_code(404);
    exit("Bestillingen finnes ikke.");
}

$ansatte = $oppdaterDb->query(
    "SELECT ansattID, fornavn, etternavn
     FROM ansatt
     ORDER BY fornavn, etternavn"
)->fetch_all(MYSQLI_ASSOC);

if (empty($_SESSION["tildeling_csrf"])) {
    $_SESSION["tildeling_csrf"] = bin2hex(random_bytes(32));
}

$feilmelding = "";

$valgtAnsatt = $bestilling["ansattID"] === null
    ? ""
    : (string) $bestilling["ansattID"];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = (string) ($_POST["csrf"] ?? "");
    $valgtAnsatt = (string) ($_POST["ansattID"] ?? "");

    $ansattId = filter_var(
        $valgtAnsatt,
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    if (
        !hash_equals(
            $_SESSION["tildeling_csrf"],
            $token
        )
    ) {
        $feilmelding = "Ugyldig skjema. Last siden på nytt.";
    } elseif ($ansattId === false) {
        $feilmelding = "Velg en ansatt.";
    } else {
        $sjekk = $oppdaterDb->prepare(
            "SELECT ansattID
             FROM ansatt
             WHERE ansattID = ?
             LIMIT 1"
        );

        $sjekk->bind_param("i", $ansattId);
        $sjekk->execute();

        $ansattFinnes =
            $sjekk->get_result()->fetch_assoc() !== null;

        $sjekk->close();

        if (!$ansattFinnes) {
            $feilmelding = "Den valgte ansatte finnes ikke.";
        } else {
            $oppdater = $oppdaterDb->prepare(
                "UPDATE timebestilling
                 SET ansattID = ?
                 WHERE bestillingsnummer = ?"
            );

            $oppdater->bind_param(
                "ii",
                $ansattId,
                $bestillingsnummer
            );

            $oppdater->execute();
            $oppdater->close();

            $_SESSION["tildeling_csrf"] =
                bin2hex(random_bytes(32));

            $_SESSION["tildeling_bekreftelse"] =
                $bestillingsnummer;

            $oppdaterDb->close();

            header(
                "Location: /bergenails/oppdaterbestilling.php?oppdaterID="
                . $bestillingsnummer
            );
            exit;
        }
    }
}

$lagret =
    (int) ($_SESSION["tildeling_bekreftelse"] ?? 0)
    === $bestillingsnummer;

unset($_SESSION["tildeling_bekreftelse"]);

$oppdaterDb->close();

function tildelingEscape($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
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
    <title>Tildel ansatt – Berge Nails</title>
    <link rel="stylesheet" href="index.css">

    <style>
        .tildeling-side {
            box-sizing: border-box;
            width: 100%;
            max-width: 36rem;
            margin: 2rem auto;
            padding: 0 1rem 7rem;
        }

        .tildeling-kort {
            padding: 1.5rem;
            border-radius: 12px;
            background: lavender;
        }

        .tildeling-kort h1 {
            margin-bottom: 1rem;
            font-size: 1.8rem;
        }

        .tildeling-kort p {
            margin-bottom: 0.8rem;
        }

        .tildeling-skjema {
            width: 100%;
            margin: 1.5rem 0;
        }

        .tildeling-skjema label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: bold;
        }

        .tildeling-skjema select {
            box-sizing: border-box;
            width: 100%;
            min-width: 0;
            padding: 0.75rem;
            border: 1px solid #888;
            border-radius: 5px;
            background: white;
            font: inherit;
        }

        .tildeling-skjema button {
            width: 100%;
            margin-top: 1rem;
            padding: 0.8rem;
            border: 0;
            border-radius: 5px;
            background: #655285;
            color: white;
            font: inherit;
            font-weight: bold;
            cursor: pointer;
        }

        .tildeling-feil {
            color: #a00000;
        }

        .tildeling-suksess {
            color: #176b25;
        }

        .tildeling-tilbake {
            color: #51416c;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main class="tildeling-side">
        <section class="tildeling-kort">
            <h1>Tildel ansatt</h1>

            <p>
                <strong>Bestillingsnummer:</strong>
                <?= tildelingEscape($bestillingsnummer) ?>
            </p>

            <p>
                <strong>Kundenummer:</strong>
                <?= tildelingEscape($bestilling["kundenummer"]) ?>
            </p>

            <p>
                <strong>Fra:</strong>
                <?= tildelingEscape($bestilling["tid_fra"]) ?>
            </p>

            <p>
                <strong>Til:</strong>
                <?= tildelingEscape($bestilling["tid_til"]) ?>
            </p>

            <?php if ($lagret): ?>
                <p class="tildeling-suksess" role="status">
                    Ansatt er tildelt bestillingen.
                </p>
            <?php endif; ?>

            <?php if ($feilmelding !== ""): ?>
                <p class="tildeling-feil" role="alert">
                    <?= tildelingEscape($feilmelding) ?>
                </p>
            <?php endif; ?>

            <?php if (empty($ansatte)): ?>
                <p>Ingen ansatte er registrert.</p>
            <?php else: ?>
                <form
                    class="tildeling-skjema"
                    action="/bergenails/oppdaterbestilling.php?oppdaterID=<?= (int) $bestillingsnummer ?>"
                    method="post"
                >
                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= tildelingEscape(
                            $_SESSION["tildeling_csrf"]
                        ) ?>"
                    >

                    <label for="tildeling-ansatt">
                        Velg ansatt
                    </label>

                    <select
                        id="tildeling-ansatt"
                        name="ansattID"
                        required
                    >
                        <option value="">Velg ansatt</option>

                        <?php foreach ($ansatte as $ansatt): ?>
                            <option
                                value="<?= (int) $ansatt["ansattID"] ?>"
                                <?= $valgtAnsatt === (string) $ansatt["ansattID"]
                                    ? "selected"
                                    : "" ?>
                            >
                                <?= tildelingEscape(
                                    $ansatt["fornavn"]
                                    . " "
                                    . $ansatt["etternavn"]
                                    . " (ID: "
                                    . $ansatt["ansattID"]
                                    . ")"
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <button type="submit">
                        Lagre ansatt på bestillingen
                    </button>
                </form>
            <?php endif; ?>

            <a
                class="tildeling-tilbake"
                href="/bergenails/loggetinn2.php#visbestillinger"
            >
                Tilbake til administrasjon
            </a>
        </section>
    </main>

    <footer>
        <?php include __DIR__ . "/footer.php"; ?>
    </footer>
</body>
</html>