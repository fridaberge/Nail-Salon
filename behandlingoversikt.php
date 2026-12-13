<?php
$tilkobling = mysqli_connect("localhost", "root", "", "neglesalong");
$tilkobling->set_charset("utf8mb4");

$sql = "SELECT behandlingsnavn, beskrivelse, pris, tid
        FROM behandling
        ORDER BY behandlingsnavn";

$datasett = $tilkobling->query($sql);

$escape = static function ($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
};
?>

<!DOCTYPE html>
<html lang="nb">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Våre behandlinger – Berge Nails</title>

    <link rel="stylesheet" href="index.css?v=4">
    <link rel="stylesheet" href="behandlinger.css?v=1">
</head>

<body class="behandlinger-side">
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main>
        <section
            class="behandlinger-innhold"
            aria-labelledby="behandlinger-tittel"
        >
            <div class="behandlinger-intro">
                <p class="behandlinger-merke">Berge Nails</p>

                <h1 id="behandlinger-tittel">Litt egentid, fine negler</h1>

                <p>
                    Utforsk våre behandlinger og finn din favoritt.
                    Vi gleder oss til å ønske deg velkommen.
                </p>
            </div>

            <div class="behandlinger-kortgruppe">
                <?php if ($datasett->num_rows === 0) { ?>
                    <p class="behandlinger-tom">
                        Ingen behandlinger er registrert ennå.
                    </p>
                <?php } ?>

                <?php while ($rad = $datasett->fetch_assoc()) {
                    $navn = trim((string) $rad["behandlingsnavn"]);
                    $beskrivelse = trim((string) $rad["beskrivelse"]);
                    $tid = trim((string) $rad["tid"]);

                    $pris = is_numeric($rad["pris"])
                        ? number_format((float) $rad["pris"], 2, ",", " ") . " kr"
                        : "Pris ikke oppgitt";

                    // Legg til enhet bare hvis databasen inneholder et tall.
                    if ($tid !== "" && is_numeric($tid)) {
                        $tid .= " minutter";
                    }
                ?>
                    <div class="behandlinger-kort">
                        <span class="behandlinger-etikett">
                            Neglebehandling
                        </span>

                        <h2><?php echo $escape($navn); ?></h2>

                        <p class="behandlinger-beskrivelse">
                            <?php
                            echo $beskrivelse !== ""
                                ? nl2br($escape($beskrivelse))
                                : "Kontakt oss for mer informasjon om behandlingen.";
                            ?>
                        </p>

                        <dl class="behandlinger-fakta">
                            <div>
                                <dt>Pris</dt>
                                <dd><?php echo $escape($pris); ?></dd>
                            </div>

                            <div>
                                <dt>Varighet</dt>
                                <dd>
                                    <?php
                                    echo $tid !== ""
                                        ? $escape($tid)
                                        : "Ikke oppgitt";
                                    ?>
                                </dd>
                            </div>
                        </dl>

                        <a
                            class="behandlinger-knapp"
                            href="bestilltime2.php"
                            aria-label="<?php
                                echo $escape("Bestill time – " . $navn);
                            ?>"
                        >
                            <span>Bestill time</span>
                            <span aria-hidden="true">&rarr;</span>
                        </a>
                    </div>
                <?php } ?>
            </div>

            <p class="behandlinger-fotnote">
                Velg behandlingen din når du går videre til bestilling.
            </p>
        </section>
    </main>

    <footer>
        <?php include __DIR__ . "/footer.php"; ?>
    </footer>
</body>
</html>

<?php
$datasett->free();
$tilkobling->close();
?>