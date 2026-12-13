<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

$sql="SELECT behandlingskode, behandlingsnavn FROM behandling";
$datasett = $tilkobling->query($sql);

if (isset($_POST["submit"])){
    
$sql= sprintf("INSERT INTO timebestilling(kundenummer, behandlingskode, tid_fra, tid_til) VALUES ('%s', '%s', '%s', '%s')", 
              $tilkobling->real_escape_string($_POST["txtKunde"]),
              $tilkobling->real_escape_string($_POST["1stPerson"]),
              $tilkobling->real_escape_string($_POST["txtFratid"]),
              $tilkobling->real_escape_string($_POST["txtTiltid"])
             );

 $tilkobling->query($sql);
 header("Location: kvittering.php");
    }
?>

    <!DOCTYPE html>
    <html>
    <!-- seksjon for metainfo -->

    <head>
        <title> Bestill time</title>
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
<div id="timebestilling">
        <form action="" method="post">
            <div id="kundenummerbestill">
            <label for="txtKunde">Kundenummer: </label>
            <input name="txtKunde" id="txtKunde" /> 
            </div>
            <br />
            <div id="behandlingbestill">
            <label for="1stPerson">Behandling: </label>
            <select name="1stPerson" id="txt1stPerson">             
            <?php while($rad=mysqli_fetch_array($datasett)) { ?> <option value="<?php echo $rad["behandlingskode"]; ?>"> <?php echo $rad["behandlingsnavn"]; ?>
            </option>
            <?php } ?>
            </select> 
            </div>
            <br />
            <div id="tidfrabestilling">
            <label for="txtFratid">Fra: </label>
            <input type="datetime-local" name="txtFratid" id="txtFratid" />
            </div>    
            <br />
            <div id="tidtilbestilling">
            <label for="txtTiltid">Til: </label>
            <input type="datetime-local" name="txtTiltid" id="txtTiltid" /> 
            </div>
            <br />
            
            <button type="submit" name="submit"> Bestill</button>
            
        </form>
    
</div>
        


    </body>

    </html>
