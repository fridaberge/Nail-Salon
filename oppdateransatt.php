<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

    $sql=sprintf("SELECT fornavn, etternavn FROM ansatt WHERE ansattID=%s",
    $tilkobling->real_escape_string($_GET["oppdaterID"]) 
        );

    $datasett=$tilkobling->query($sql);


    if(isset($_POST["submit"]))
    {

        $sql=sprintf("UPDATE ansatt SET fornavn='%s', etternavn='%s' WHERE ansattID = %s",
                        $tilkobling->real_escape_string($_POST["txtFornavn"]),
                        $tilkobling->real_escape_string($_POST["txtEtternavn"]),
                        $tilkobling->real_escape_string($_GET["oppdaterID"])
                        );

        $tilkobling->query($sql);

        header("Location: personadministrasjon.php");

    }

?> 

    <!DOCTYPE html>
    <html>
    
        <head>
        <title>Oppdater ansatt</title>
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


    <body>
        <form method="post">
            <?php if($rad = mysqli_fetch_array($datasett)){ ?>
            
            <label for="txtFornavn"> Fornavn: </label>
            <input type="text" name="txtFornavn" id="txtFornavn" value ="<?php echo $rad["fornavn"]; ?>"/>
             <br />
            <label for="txtEtternavn">Etternavn:</label>
            <input type="text" name="txtEtternavn" id="txtEtternavn" value ="<?php echo $rad["etternavn"]?>"/>
            <br />
            
            <button type="submit" name="submit">Oppdater ansatt</button>
            <?php } ?>
        </form>


    </body>

    </html>
