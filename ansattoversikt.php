<?php
$tilkobling = mysqli_connect("localhost", "root", "", "neglesalong");
$tilkobling->set_charset("utf8mb4");

$sql = "SELECT bilde, fornavn, etternavn, mail
        FROM ansatt
        ORDER BY fornavn, etternavn";

$datasett = $tilkobling->query($sql);

$ansattEscape = static function ($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
};
?>

<section class="ansattoversikt-innhold" aria-labelledby="ansattoversikt-tittel">
    <div class="ansattoversikt-intro">
        <p class="ansattoversikt-merke">Berge Nails</p>

        <h1 id="ansattoversikt-tittel">Møt våre ansatte</h1>

        <p>
            Bli kjent med oss som ønsker deg velkommen
            til en hyggelig behandling hos Berge Nails.
        </p>
    </div>

    <div class="ansattoversikt-kortgruppe">
        <?php if ($datasett->num_rows === 0) { ?>
            <p class="ansattoversikt-tom">
                Ingen ansatte er registrert ennå.
            </p>
        <?php } ?>

        <?php while ($rad = $datasett->fetch_assoc()) {
            $navn = trim($rad["fornavn"] . " " . $rad["etternavn"]);
            $bilde = trim((string) $rad["bilde"]);
            $mail = trim((string) $rad["mail"]);

            $gyldigMail = filter_var($mail, FILTER_VALIDATE_EMAIL);
        ?>
            <div class="ansattoversikt-kort">
                <div class="ansattoversikt-bildeomrade">
                    <?php if ($bilde !== "") { ?>
                        <img
                            class="ansattoversikt-bilde"
                            src="<?php echo $ansattEscape($bilde); ?>"
                            alt="<?php echo $ansattEscape($navn); ?>"
                            loading="lazy"
                        >
                    <?php } else { ?>
                        <span class="ansattoversikt-bildetekst">
                            Berge Nails
                        </span>
                    <?php } ?>
                </div>

                <div class="ansattoversikt-detaljer">
                    <p class="ansattoversikt-etikett">Vårt team</p>

                    <h2><?php echo $ansattEscape($navn); ?></h2>

                    <div class="ansattoversikt-kontakt">
                        <p class="ansattoversikt-kontaktetikett">
                            E-post
                        </p>

                        <?php if ($gyldigMail) { ?>
                            <a href="mailto:<?php echo $ansattEscape($mail); ?>">
                                <?php echo $ansattEscape($mail); ?>
                            </a>
                        <?php } else { ?>
                            <p class="ansattoversikt-mangler">
                                Ikke oppgitt
                            </p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<?php
$datasett->free();
$tilkobling->close();
?>