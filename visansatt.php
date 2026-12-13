

<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");
    $tilkobling->set_charset("utf8");


$sql="SELECT fornavn, etternavn, mail FROM ansatt";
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
                <th>Fornavn</th>
                <th>Etternavn</th>
                <th>Mailadresse</th>
            </tr>
            <?php while ($rad =mysqli_fetch_array($datasett)) { ?>
            <tr>
                <td><?php echo $rad["fornavn"]; ?></td>
                <td><?php echo $rad["etternavn"]; ?></td>
                <td><?php echo $rad["mail"]; ?></td>
            </tr>
            <?php } ?>
        </table>


    </body>

    </html>
