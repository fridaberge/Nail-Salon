<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

if (isset($_POST["submit"])){
    

$sql= sprintf("INSERT INTO timebestilling(kundenummer, behandlingskode, mail, mobil) VALUES ('%s', '%s', '%s', '%s')", 
              $tilkobling->real_escape_string($_POST["txtFornavn"]),
              $tilkobling->real_escape_string($_POST["txtEtternavn"]),
              $tilkobling->real_escape_string($_POST["txtMail"]),
              $tilkobling->real_escape_string($_POST["txtMobil"])
             );

 $tilkobling->query($sql);
 header("Location: kunderegistrert.php");
    }
?>

    <!DOCTYPE html>
    <html>
    <!-- seksjon for metainfo -->

    <head>
        <title> Registrering kunde</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" media="screen" "stilarkfil.css" />
        <link rel="stylesheet" type="text/css" media="print" href="utskrift.css" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <style>
            table,
            th,
            td {

                border: 1px solid black;
                border-collapse: collapse;
            }

        </style>

    </head>
 

    <body>

        <form action="" method="post">
            <label for="txtForavn">Fornavn: </label>
            <input type="text" name="txtFornavn" id="txtFornavn" /> <br />
            <label for="txtEtteravn">Etternavn: </label>
            <input type="text" name="txtEtternavn" id="txtEtternavn" /> <br />
            <label for="txtMail">Mailadresse: </label>
            <input type="text" name="txtMail" id="txtMail" /> <br />
            <label for="txtMail">Mobilnummer: </label>
            <input type="text" name="txtMobil" id="txtMobil" /> <br />
            
            <button type="submit" name="submit"> Registrer deg!</button>
            
        </form>
        


    </body>

    </html>
