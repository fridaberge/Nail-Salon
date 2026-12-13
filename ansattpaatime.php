<?php
require_once __DIR__ . "/adminkontroll.php";

$timeOversiktDb = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$timeOversiktDb->set_charset("utf8mb4");

$timeOversiktRader = $timeOversiktDb->query(
    "SELECT
        t.bestillingsnummer,
        t.kundenummer,
        t.behandlingskode,
        t.ansattID,
        t.tid_fra,
        t.tid_til,
        a.fornavn,
        a.etternavn
     FROM timebestilling AS t
     LEFT JOIN ansatt AS a
        ON a.ansattID = t.ansattID
     ORDER BY t.tid_fra DESC"
)->fetch_all(MYSQLI_ASSOC);

$timeOversiktDb->close();

$timeOversiktEscape = static function ($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
};
?>

<?php if (empty($timeOversiktRader)): ?>
    <p>Ingen bestillinger er registrert.</p>
<?php else: ?>
    <div class="admin-side-tabellramme">
        <table class="admin-side-tabell">
            <thead>
                <tr>
                    <th scope="col">Bestillingsnummer</th>
                    <th scope="col">Kundenummer</th>
                    <th scope="col">Behandlingskode</th>
                    <th scope="col">Ansatt</th>
                    <th scope="col">Fra</th>
                    <th scope="col">Til</th>
                    <th scope="col">Handling</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($timeOversiktRader as $timeRad): ?>
                    <tr>
                        <td>
                            <?= $timeOversiktEscape(
                                $timeRad["bestillingsnummer"]
                            ) ?>
                        </td>

                        <td>
                            <?= $timeOversiktEscape(
                                $timeRad["kundenummer"]
                            ) ?>
                        </td>

                        <td>
                            <?= $timeOversiktEscape(
                                $timeRad["behandlingskode"]
                            ) ?>
                        </td>

                        <td>
                            <?php if ($timeRad["ansattID"] === null): ?>
                                Ikke tildelt
                            <?php elseif ($timeRad["fornavn"] === null): ?>
                                Ansatt-ID:
                                <?= $timeOversiktEscape(
                                    $timeRad["ansattID"]
                                ) ?>
                            <?php else: ?>
                                <?= $timeOversiktEscape(
                                    $timeRad["fornavn"]
                                    . " "
                                    . $timeRad["etternavn"]
                                ) ?>
                            <?php endif; ?>
                        </td>

                        <td>
                            <?= $timeOversiktEscape(
                                $timeRad["tid_fra"]
                            ) ?>
                        </td>

                        <td>
                            <?= $timeOversiktEscape(
                                $timeRad["tid_til"]
                            ) ?>
                        </td>

                        <td>
                            <a href="/bergenails/oppdaterbestilling.php?oppdaterID=<?= (int) $timeRad["bestillingsnummer"] ?>">
                                Oppdater
                            </a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>