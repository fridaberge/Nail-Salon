<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");
    $sql="SELECT ansattID, fornavn, etternavn FROM ansatt";
    $datasett = $tilkobling->query($sql);

if (isset($_GET["slettID"]))
{
    $sql=sprintf("DELETE FROM ansatt WHERE ansattID=%s",
                $tilkobling->real_escape_string ($_GET["slettID"])
                );
    $tilkobling->query($sql);
    
    
}

?>

    <!DOCTYPE html>
    <html>

    <head>
        <title>Administrasjon</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" media="screen" "index.css" />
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
                <th>ID</th>
                <th>Fornavn</th>
                <th>Etternavn</th>
                <th>&nbsp;</th>
                <th>&nbsp;</th>
            </tr>
            <?php while($rad =mysqli_fetch_array($datasett)) { ?>

            <tr>
                <td>
                    <?php echo $rad["ansattID"]; ?>
                </td>
                <td>
                    <?php echo $rad["fornavn"]; ?>
                </td>
                <td>
                    <?php echo $rad["etternavn"]; ?>
                </td>
                
                
                <td><a href="?slettID=<?php echo $rad["ansattID"]; ?>"> Slett </a></td>
                
                <td><a href="oppdateransatt.php?oppdaterID=<?php echo $rad["ansattID"]; ?>"> Oppdater </a></td>
                  

            </tr>
 
            <?php } ?>
        </table>
 

    </body>

    </html>
