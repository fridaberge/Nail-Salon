<?php
require_once __DIR__ . "/adminkontroll.php";

$ansattOversiktDb = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$ansattOversiktDb->set_charset("utf8mb4");

$ansattOversiktRader = $ansattOversiktDb->query(
    "SELECT ansattID, fornavn, etternavn, mail, rolle
     FROM ansatt
     ORDER BY fornavn, etternavn"
)->fetch_all(MYSQLI_ASSOC);

$ansattOversiktDb->close();

$ansattOversiktEscape = static function ($verdi) {
    return htmlspecialchars(
        (string) $verdi,
        ENT_QUOTES,
        "UTF-8"
    );
};
?>

<?php if (empty($ansattOversiktRader)): ?>
    <p>Ingen ansatte er registrert.</p>
<?php else: ?>
    <div class="admin-side-tabellramme">
        <table class="admin-side-tabell">
            <thead>
                <tr>
                    <th scope="col">ID</th>
                    <th scope="col">Fornavn</th>
                    <th scope="col">Etternavn</th>
                    <th scope="col">E-post</th>
                    <th scope="col">Rolle</th>
                </tr>
            </thead>

            <tbody>
                <?php foreach ($ansattOversiktRader as $ansattRad): ?>
                    <tr>
                        <td>
                            <?= $ansattOversiktEscape(
                                $ansattRad["ansattID"]
                            ) ?>
                        </td>
                        <td>
                            <?= $ansattOversiktEscape(
                                $ansattRad["fornavn"]
                            ) ?>
                        </td>
                        <td>
                            <?= $ansattOversiktEscape(
                                $ansattRad["etternavn"]
                            ) ?>
                        </td>
                        <td>
                            <?= $ansattOversiktEscape(
                                $ansattRad["mail"] ?? ""
                            ) ?>
                        </td>
                        <td>
                            <?= $ansattOversiktEscape(
                                $ansattRad["rolle"]
                            ) ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>