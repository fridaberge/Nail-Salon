 <?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

if (isset($_POST["submit"])){
    

$sql= sprintf("INSERT INTO kunde(fornavn, etternavn, mail, mobil, username, password) VALUES ('%s', '%s', '%s', '%s', '%s', '%s')", 
              $tilkobling->real_escape_string($_POST["txtFornavn"]),
              $tilkobling->real_escape_string($_POST["txtEtternavn"]),
              $tilkobling->real_escape_string($_POST["txtMail"]),
              $tilkobling->real_escape_string($_POST["txtMobil"]),
              $tilkobling->real_escape_string($_POST["txtUser"]),
              $tilkobling->real_escape_string($_POST["txtPass"])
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
        <link rel="stylesheet" type="text/css" media="screen" "index.css" />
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

        <form action="" method="post" id="registrerkunde">
            <div class="innskrivingsbokser">
            <label for="txtForavn"><strong>Fornavn: </strong></label>
            <input type="text" name="txtFornavn" id="txtFornavn" /> 
            </div>    
            <br />
            
            <div class="innskrivingsbokser">
            <label for="txtEtteravn"><strong>Etternavn: </strong></label>
            <input type="text" name="txtEtternavn" id="txtEtternavn" />
            </div>
            
            <br />
            <div class="innskrivingsbokser">
            <label for="txtMail"><strong>Mailadresse: </strong></label>
            <input type="text" name="txtMail" id="txtMail" /> 
            </div>
            
            <br />
            <div class="innskrivingsbokser">
            <label for="txtMail"><strong>Mobilnummer: </strong></label>
            <input type="text" name="txtMobil" id="txtMobil" /> <br />
            </div>
            
            <br />
            <div class="innskrivingsbokser">
            <label for="txtUser"><strong>Brukernavn: </strong></label>
            <input type="text" name="txtUser" id="txtUser" /> <br />
            </div>
            
            <br />
            <div class="innskrivingsbokser">
            <label for="txtPass"><strong>Passord: </strong></label>
            <input type="text" name="txtPass" id="txtPass" /> <br />
            </div>
            <br />
            
            <button type="submit" name="submit" id="registrer"> Registrer deg!</button>
            
        </form>

    </body>

    </html>
