<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (
    !isset($_SESSION["brukerid"]) ||
    ($_SESSION["rolle"] ?? "") !== "kunde"
) {
    header("Location: /bergenails/loginformkunde.php");
    exit;
}

$tilkobling = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$tilkobling->set_charset("utf8mb4");

$kundeId = (int) $_SESSION["brukerid"];
$feilmelding = "";

if (empty($_SESSION["bestilling_csrf"])) {
    $_SESSION["bestilling_csrf"] = bin2hex(random_bytes(32));
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $token = (string) ($_POST["csrf"] ?? "");

    $behandlingskode = filter_var(
        $_POST["behandlingskode"] ?? "",
        FILTER_VALIDATE_INT,
        ["options" => ["min_range" => 1]]
    );

    $fraTekst = (string) ($_POST["tid_fra"] ?? "");
    $tilTekst = (string) ($_POST["tid_til"] ?? "");

    $fra = DateTimeImmutable::createFromFormat(
        "!Y-m-d\\TH:i",
        $fraTekst
    );

    $til = DateTimeImmutable::createFromFormat(
        "!Y-m-d\\TH:i",
        $tilTekst
    );

    if (!hash_equals($_SESSION["bestilling_csrf"], $token)) {
        $feilmelding = "Skjemaet er utløpt. Last siden på nytt.";
    } elseif (!$behandlingskode) {
        $feilmelding = "Velg en behandling.";
    } elseif (
        !$fra ||
        !$til ||
        $fra->format("Y-m-d\\TH:i") !== $fraTekst ||
        $til->format("Y-m-d\\TH:i") !== $tilTekst
    ) {
        $feilmelding = "Fyll inn gyldig dato og klokkeslett.";
    } elseif ($til <= $fra) {
        $feilmelding = "Til-tiden må være etter fra-tiden.";
    } else {
        $sjekk = $tilkobling->prepare(
            "SELECT behandlingskode
             FROM behandling
             WHERE behandlingskode = ?"
        );

        $sjekk->bind_param("i", $behandlingskode);
        $sjekk->execute();

        $behandlingFinnes =
            $sjekk->get_result()->fetch_assoc() !== null;

        $sjekk->close();

        if (!$behandlingFinnes) {
            $feilmelding = "Behandlingen finnes ikke.";
        } else {
            $fraDatabase = $fra->format("Y-m-d H:i:s");
            $tilDatabase = $til->format("Y-m-d H:i:s");

            $stmt = $tilkobling->prepare(
                "INSERT INTO timebestilling
                    (kundenummer, behandlingskode, tid_fra, tid_til)
                 VALUES (?, ?, ?, ?)"
            );

            // Kunde-ID hentes fra sesjonen, ikke fra skjemaet.
            $stmt->bind_param(
                "iiss",
                $kundeId,
                $behandlingskode,
                $fraDatabase,
                $tilDatabase
            );

            $stmt->execute();
            $stmt->close();

            $_SESSION["bestilling_csrf"] =
                bin2hex(random_bytes(32));

            $_SESSION["bestilling_melding"] =
                "Bestillingen er lagret.";

            header(
                "Location: /bergenails/loggetinnkunde2.php#visbestillinger"
            );
            exit;
        }
    }
}

$bekreftelse = $_SESSION["bestilling_melding"] ?? "";
unset($_SESSION["bestilling_melding"]);

$behandlinger = $tilkobling->query(
    "SELECT behandlingskode, behandlingsnavn
     FROM behandling
     ORDER BY behandlingsnavn"
)->fetch_all(MYSQLI_ASSOC);

$stmt = $tilkobling->prepare(
    "SELECT
        t.bestillingsnummer,
        t.tid_fra,
        t.tid_til,
        t.ansattID,
        b.behandlingsnavn
     FROM timebestilling AS t
     LEFT JOIN behandling AS b
        ON b.behandlingskode = t.behandlingskode
     WHERE t.kundenummer = ?
     ORDER BY t.tid_fra DESC"
);

$stmt->bind_param("i", $kundeId);
$stmt->execute();

$bestillinger = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$stmt->close();
$tilkobling->close();