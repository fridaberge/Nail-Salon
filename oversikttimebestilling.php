

<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");
    $tilkobling->set_charset("utf8");


$sql="SELECT * FROM timebestilling";
$datasett = $tilkobling->query($sql);
?>

<!DOCTYPE html>
    <html>
    <!-- seksjon for metainfo -->

    <head>
        <title> Sidetittel</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" media="screen" "stilarkfil.css" />
        <link rel="stylesheet" type="text/css" media="print" href="utskrift.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        
        <style>
            table,
            th,
            td {

                border: 1px solid black;
            }

        </style>

    </head>
    <!-- seksjon for hovedinnhold -->

    <body>

        <table>
            <tr>
                <th>Bestillingsnummer</th>
                <th>Kundenummer</th>
                <th>Behandlingskode</th>
                <th>AnsattID</th>
                <th>Tid fra</th>
                <th>Tid Til</th>
            </tr>
            <?php while ($rad =mysqli_fetch_array($datasett)) { ?>
            <tr>
                <td><?php echo $rad["bestillingsnummer"]; ?></td>
                <td><?php echo $rad["kundenummer"]; ?></td>
                <td><?php echo $rad["behandlingskode"]; ?></td>
                <td><?php echo $rad["ansattID"]; ?></td>
                <td><?php echo $rad["tid_fra"]; ?></td>
                <td><?php echo $rad["tid_til"]; ?></td>
            </tr>
            <?php } ?>
        </table>


    </body>

    </html>
