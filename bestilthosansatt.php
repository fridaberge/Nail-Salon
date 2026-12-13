 
<?php

    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

$sql=sprintf("SELECT * FROM timebestilling, ansatt WHERE ansatt.ansattID=timebestilling.ansattID AND timebestilling.ansattID= '%s'"
        );
             
             
$datasett=$tilkobling->query($sql);
?>

<!DOCTYPE html>
    <html>
    <!-- seksjon for metainfo -->

    <head>
        <title>Logget inn ansatt</title>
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

    <body>
        <div id="loggetinninfo">
            
        Her er en oversikt over timene som er bestilt hos deg:
        <br/>
        <br/>
        <main>
            <table>
                <tr>
                <th>Bestillingsnummer</th>
                <th>Tid</th>
                <th>Behandlingskode</th>
                <th>AnsattID</th>
                </tr>
                <?php while ($rad =mysqli_fetch_array($datasett)) { ?>
                <tr>
                <td><?php echo $rad["bestillingsnummer"]; ?></td>
                <td><?php echo $rad["tid_fra"]; ?></td>
                <td><?php echo $rad["behandlingskode"]; ?></td>
                <td><?php echo $rad["ansattID"]; ?></td>
                </tr>
                <?php } ?>
            </table>
            
        </main>
        <br/>
        <hr>
        <br/>
        <p><strong>Kundeoversikt</strong></p>
            
    </div>
        
    </body>

    </html>
