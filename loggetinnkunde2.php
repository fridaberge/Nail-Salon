<?php
require __DIR__ . "/loggetinnkunde.php";

function kundeEscape($verdi) {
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
    <title>Min side – Berge Nails</title>
    <link rel="stylesheet" href="index.css">

    <style>
        .kunde-side {
            box-sizing: border-box;
            width: 100%;
            max-width: 65rem;
            margin: 0 auto;
            padding: 2rem 1rem 7rem;
        }

        .kunde-side h1 {
            margin-bottom: 0.75rem;
        }

        .kunde-side h2 {
            margin-bottom: 1rem;
        }

        .kunde-side-lenker {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin: 1.5rem 0;
        }

        .kunde-side-lenker a {
            color: #51416c;
            font-weight: bold;
        }

        .kunde-panel {
            box-sizing: border-box;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background-color: lavender;
            border-radius: 10px;
            scroll-margin-top: 120px;
        }

        .kunde-tabellramme {
            overflow-x: auto;
        }

        .kunde-tabell {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
        }

        .kunde-tabell th,
        .kunde-tabell td {
            border: 1px solid #bbb;
            padding: 0.75rem;
            text-align: left;
        }

        .kunde-bestillingsskjema {
            width: 100%;
            max-width: 28rem;
            margin: 0;
        }

        .kunde-bestillingsskjema label {
            display: block;
            margin-bottom: 0.4rem;
            font-weight: bold;
        }

        .kunde-bestillingsskjema input,
        .kunde-bestillingsskjema select {
            box-sizing: border-box;
            display: block;
            width: 100%;
            min-width: 0;
            margin: 0 0 1rem;
            padding: 0.75rem;
            border: 1px solid #888;
            border-radius: 5px;
            background-color: white;
            font: inherit;
        }

        .kunde-bestillingsskjema input[type="hidden"] {
            display: none;
        }

        .kunde-bestillingsskjema button {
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

        .kunde-bestillingsskjema button:hover {
            background-color: #51416c;
        }

        .kunde-side-feil {
            margin: 1rem 0;
            color: #a00000;
        }

        .kunde-side-bekreftelse {
            margin: 1rem 0;
            color: #176b25;
        }

        @media (max-width: 600px) {
            .kunde-panel {
                padding: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <?php include __DIR__ . "/meny.php"; ?>
    </header>

    <main class="kunde-side">
        <h1>
            Hei <?= kundeEscape($_SESSION["fornavn"] ?? "") ?>!
        </h1>

        <p>
            Her kan du se bestillingene dine og bestille en ny time.
        </p>

        <div class="kunde-side-lenker">
            <a href="#kunde-bestillinger">
                Dine bestillinger
            </a>

            <a href="#kunde-ny-bestilling">
                Bestill time
            </a>
        </div>

        <?php if ($bekreftelse !== ""): ?>
            <p class="kunde-side-bekreftelse" role="status">
                <?= kundeEscape($bekreftelse) ?>
            </p>
        <?php endif; ?>

        <?php if ($feilmelding !== ""): ?>
            <p class="kunde-side-feil" role="alert">
                <?= kundeEscape($feilmelding) ?>
            </p>
        <?php endif; ?>

        <section
            id="kunde-bestillinger"
            class="kunde-panel"
        >
            <span id="visbestillinger"></span>

            <h2>Dine bestillinger</h2>

            <?php if (empty($bestillinger)): ?>
                <p>Du har ingen bestillinger ennå.</p>
            <?php else: ?>
                <div class="kunde-tabellramme">
                    <table class="kunde-tabell">
                        <thead>
                            <tr>
                                <th scope="col">Bestillingsnummer</th>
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
                                        <?= kundeEscape(
                                            $bestilling["bestillingsnummer"]
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= kundeEscape(
                                            $bestilling["behandlingsnavn"]
                                            ?? "Ukjent behandling"
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= kundeEscape(
                                            $bestilling["tid_fra"]
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= kundeEscape(
                                            $bestilling["tid_til"]
                                        ) ?>
                                    </td>

                                    <td>
                                        <?= kundeEscape(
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
        </section>

        <section
            id="kunde-ny-bestilling"
            class="kunde-panel"
        >
            <h2>Bestill time</h2>

            <?php if (empty($behandlinger)): ?>
                <p>
                    Ingen behandlinger er registrert ennå.
                </p>
            <?php else: ?>
                <form
                    class="kunde-bestillingsskjema"
                    action="/bergenails/loggetinnkunde2.php#kunde-ny-bestilling"
                    method="post"
                >
                    <input
                        type="hidden"
                        name="csrf"
                        value="<?= kundeEscape(
                            $_SESSION["bestilling_csrf"]
                        ) ?>"
                    >

                    <label for="kunde-nummer">
                        Kundenummer
                    </label>

                    <input
                        id="kunde-nummer"
                        type="text"
                        value="<?= kundeEscape($kundeId) ?>"
                        readonly
                    >

                    <label for="kunde-behandling">
                        Behandling
                    </label>

                    <select
                        id="kunde-behandling"
                        name="behandlingskode"
                        required
                    >
                        <option value="">
                            Velg behandling
                        </option>

                        <?php foreach ($behandlinger as $behandling): ?>
                            <option
                                value="<?= kundeEscape(
                                    $behandling["behandlingskode"]
                                ) ?>"
                            >
                                <?= kundeEscape(
                                    $behandling["behandlingsnavn"]
                                ) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                    <label for="kunde-tid-fra">
                        Fra
                    </label>

                    <input
                        id="kunde-tid-fra"
                        name="tid_fra"
                        type="datetime-local"
                        required
                    >

                    <label for="kunde-tid-til">
                        Til
                    </label>

                    <input
                        id="kunde-tid-til"
                        name="tid_til"
                        type="datetime-local"
                        required
                    >

                    <button type="submit">
                        Bestill
                    </button>
                </form>
            <?php endif; ?>
        </section>
    </main>

    <footer>
        <?php include __DIR__ . "/footer.php"; ?>
    </footer>
</body>
</html>