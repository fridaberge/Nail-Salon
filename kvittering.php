 
<?php

session_start();

    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");



$sql=sprintf("SELECT * FROM kunde, timebestilling WHERE kunde.kundenummer=timebestilling.kundenummer AND timebestilling.kundenummer= '%s'",
             $tilkobling->real_escape_string($_SESSION["brukerid"]));
             $datasett=$tilkobling->query($sql);
 
$sql2="SELECT behandlingskode, behandlingsnavn FROM behandling";
$datasett2 = $tilkobling->query($sql2);

if (isset($_POST["submit"])){
    
$sql2= sprintf("INSERT INTO timebestilling(kundenummer, behandlingskode, tid_fra, tid_til) VALUES ('%s', '%s', '%s', '%s', '%s')", 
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
        <title>Logget inn kunde</title>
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
        <main>
            <h2><?php 
            echo "Hei ". $_SESSION["fornavn"];        
            ?>
            </h2>
            <p>Du er nå logget inn som kunde og kan få en oversikt over dine bestillinger, og bestille nye timer. </p>
        <br/> <br/>
            
            <ul id="minimeny">
                <li><a href="#visbestillinger" class="knapp">Dine bestillinger</a></li>
                <li><a href="#bestilltime" class="knapp">Bestill time</a></li>
            </ul>
        <br/>
        <br/>
      
        <article id="visbestillinger">
        <h3>Her er en oversikt over timene du har bestillt:</h3>
        <br/>
        <br/>
        
            <table>
                <tr>
                <th>Kundenummer</th>
                <th>Bestillingsnummer</th>
                <th>Tid</th>
                <th>Behandlingskode</th>
                <th>AnsattID</th>
                </tr>
                
                <?php while ($rad =mysqli_fetch_array($datasett)) { ?>
                <tr>
                <td><?php echo $rad["kundenummer"]; ?></td>
                <td><?php echo $rad["bestillingsnummer"]; ?></td>
                <td><?php echo $rad["tid_fra"]; ?></td>
                <td><?php echo $rad["behandlingskode"]; ?></td>
                <td><?php echo $rad["ansattID"]; ?></td>
                </tr>
                <?php } ?>
            </table>
        
        <br/>
        </article>
             

            
            <article id="bestilltime">
                <hr>
                <h3>Bestill time</h3>
                <br />
                
        <form action="" method="post">
            
            <br />
            <div id="behandlingbestill">
                
             <div id="kundenr">
            <label for="txtKunde">Kundenummer: </label>
            <input type="text" name="txtKunde" id="txtKunde" value="<?php echo $_SESSION["brukerid"] ?>" readonly />
            </div>
            <br />
              
            <br />
            <label for="1stPerson">Behandling: </label>
            <select name="1stPerson" id="1stPerson">             
            <?php while($rad=mysqli_fetch_array($datasett2)) { ?> <option value="<?php echo $rad["behandlingskode"]; ?>"> <?php echo $rad["behandlingsnavn"]; ?>
            </option>
            <?php } ?>
            </select> 
            <br />
            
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
                </div>
            
        </form>
    
</article>
            

     
            
        </main>
        
    </body>

    </html>
