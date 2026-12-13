<?php
require_once __DIR__ . "/adminkontroll.php";

$kundeOversiktDb = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$kundeOversiktDb->set_charset("utf8mb4");

$kundeOversiktRader = $kundeOversiktDb->query(
    "SELECT kunde_id, fornavn, etternavn, mail, mobil
     FROM kunde
     ORDER BY fornavn, etternavn"
)->fetch_all(MYSQLI_ASSOC);

$kundeOversiktDb->close();

$kundeOversiktEscape = static function ($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
};
?>

<?php if (empty($kundeOversiktRader)): ?>
    <p>Ingen kunder er registrert.</p>
<?php else: ?>
    <div class="admin-side-tabellramme">
        <table class="admin-side-tabell">
            <thead>
                <tr>
                    <th scope="col">Kundenummer</th>
                    <th scope="col">Fornavn</th>
                    <th scope="col">Etternavn</th>
                    <th scope="col">E-post</th>
                    <th scope="col">Mobil</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($kundeOversiktRader as $kundeRad): ?>
                    <tr>
                        <td>
                            <?= $kundeOversiktEscape(
                                $kundeRad["kunde_id"]
                            ) ?>
                        </td>

                        <td>
                            <?= $kundeOversiktEscape(
                                $kundeRad["fornavn"]
                            ) ?>
                        </td>

                        <td>
                            <?= $kundeOversiktEscape(
                                $kundeRad["etternavn"]
                            ) ?>
                        </td>

                        <td>
                            <?= $kundeOversiktEscape(
                                $kundeRad["mail"] ?? ""
                            ) ?>
                        </td>

                        <td>
                            <?= $kundeOversiktEscape(
                                $kundeRad["mobil"] ?? ""
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>