<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (
    !isset($_SESSION["brukerid"]) ||
    ($_SESSION["rolle"] ?? "") !== "admin"
) {
    header("Location: /bergenails/login2.php");
    exit;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$tilkobling = new mysqli(
    "localhost",
    "root",
    "",
    "neglesalong"
);

$tilkobling->set_charset("utf8mb4");

// Kontroller også at kontoen fortsatt er administrator i databasen.
$adminId = (int) $_SESSION["brukerid"];

$stmt = $tilkobling->prepare(
    "SELECT fornavn
     FROM ansatt
     WHERE ansattID = ?
       AND rolle = 'admin'
     LIMIT 1"
);

$stmt->bind_param("i", $adminId);
$stmt->execute();

$admin = $stmt->get_result()->fetch_assoc();

$stmt->close();

if ($admin === null) {
    $_SESSION = [];

    session_regenerate_id(true);

    $tilkobling->close();

    header("Location: /bergenails/login2.php");
    exit;
}

$_SESSION["fornavn"] = $admin["fornavn"];

$bestillinger = $tilkobling->query(
    "SELECT
        t.bestillingsnummer,
        t.kundenummer,
        t.tid_fra,
        t.tid_til,
        t.ansattID,
        b.behandlingsnavn
     FROM timebestilling AS t
     LEFT JOIN behandling AS b
        ON b.behandlingskode = t.behandlingskode
     ORDER BY t.tid_fra DESC"
)->fetch_all(MYSQLI_ASSOC);

function adminSideEscape($verdi) {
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
    <title>Administrasjon – Berge Nails</title>
    <link rel="stylesheet" href="index.css">
    <link
        rel="stylesheet"
        media="print"
        href="utskrift.css"
    >

    <style>
        .admin-side {
            box-sizing: border-box;
            width: 100%;
            max-width: 75rem;
            margin: 0 auto;
            padding: 2rem 1rem 7rem;
        }

        .admin-side h1,
        .admin-side h2,
        .admin-side h3 {
            margin-bottom: 1rem;
        }

        .admin-side-nav {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .admin-side-nav a {
            color: #51416c;
            font-weight: bold;
        }

        .admin-side-panel {
            box-sizing: border-box;
            margin-bottom: 2rem;
            padding: 1.5rem;
            border-radius: 10px;
            background: lavender;
            scroll-margin-top: 120px;
        }

        .admin-side-tabellramme,
        .admin-side-innhold {
            max-width: 100%;
            overflow-x: auto;
        }

        .admin-side-tabell {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .admin-side-tabell th,
        .admin-side-tabell td {
            padding: 0.75rem;
            border: 1px solid #bbb;
            text-align: left;
        }

        .admin-side-del {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #aaa;
        }

        @media (max-width: 600px) {
            .admin-side-panel {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main class="admin-side">
        <h1>
            Hei <?= adminSideEscape($admin["fornavn"]) ?>!
        </h1>

        <p>
            Du er logget inn som administrator.
        </p>

        <nav
            class="admin-side-nav"
            aria-label="Administrasjonsmeny"
        >
            <a href="#visbestillinger">Bestillinger</a>
            <a href="#visansatte">Ansatte</a>
            <a href="#visbehandlinger">Behandlinger</a>
            <a href="#viskunder">Kunder</a>
        </nav>

        <section
            id="visbestillinger"
            class="admin-side-panel"
        >
            <h2>Alle bestillinger</h2>

            <?php if (empty($bestillinger)): ?>
                <p>Ingen bestillinger er registrert ennå.</p>
            <?php else: ?>
                <div class="admin-side-tabellramme">
                    <table class="admin-side-tabell">
                        <thead>
                            <tr>
                                <th scope="col">Bestillingsnummer</th>
                                <th scope="col">Kundenummer</th>
                                <th scope="col">Behandling</th>
                                <th scope="col">Fra</th>
                                <th scope="col">Til</th>
                                <th scope="col">Ansatt-ID</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($bestillinger as $bestilling): ?>
                                <tr>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["bestillingsnummer"]
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["kundenummer"]
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["behandlingsnavn"]
                                            ?? "Ukjent behandling"
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["tid_fra"]
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["tid_til"]
                                        ) ?>
                                    </td>
                                    <td>
                                        <?= adminSideEscape(
                                            $bestilling["ansattID"]
                                            ?? "Ikke tildelt"
                                        ) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>

            <div class="admin-side-del">
                <h3>Legg til ansatt på time</h3>

                <div class="admin-side-innhold">
                    <?php include __DIR__ . "/ansattpaatime.php"; ?>
                </div>
            </div>
        </section>

        <section id="visansatte" class="admin-side-panel">
            <h2>Ansatte</h2>

            <div class="admin-side-innhold">
                <?php include __DIR__ . "/oversiktansatt.php"; ?>
            </div>

            <div class="admin-side-del">
                <h3>Legg til ansatt</h3>

                <div class="admin-side-innhold">
                    <?php include __DIR__ . "/leggtilansatt.php"; ?>
                </div>
            </div>

            <div class="admin-side-del">
                <h3>Rediger ansatt</h3>

                <div class="admin-side-innhold">
                    <?php include __DIR__ . "/personadministrasjon.php"; ?>
                </div>
            </div>
        </section>

        <section
            id="visbehandlinger"
            class="admin-side-panel"
        >
            <h2>Behandlinger</h2>

            <div class="admin-side-innhold">
                <?php include __DIR__ . "/oversiktbehandling.php"; ?>
            </div>
        </section>

        <section id="viskunder" class="admin-side-panel">
            <h2>Kunder</h2>

            <div class="admin-side-innhold">
                <?php include __DIR__ . "/kundeoversikt.php"; ?>
            </div>
        </section>
    </main>

    <footer>
        <?php include __DIR__ . "/footer.php"; ?>
    </footer>
</body>
</html>