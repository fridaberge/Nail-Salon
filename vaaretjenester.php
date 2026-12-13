<?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Tjenester</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" href="index.css" />
    </head>
    
    <body id="behandlingene">
        <main>
            
            <div class="vaaretjenester">
             <h2>Våre behandlinger</h2>
            <p>Vi tilbyr en rekke ulike negl-behandlinger. Du kan få alt fra en enkel manikyr til mer avanserte teknikker for dekor. </p>
              
              <div class="bokstjenester">
               
                <div class="tjenestene">
                    <img src="ikonmani.jpg" alt="Ikon">
                    <h3>Klassisk manikyr</h3>
                    <p>Inkluderer pleie og massasje av hendene. Neglene vil bli formet og behandlet med ulike kremer og oljer. Behandlingen inkluderer ikke lakkering.</p>
                </div>
                
                <div class="tjenestene">
                    <img src="ikonmani.jpg" alt="Ikon">
                    <h3>Lakkering</h3>
                    <p>Neglene vil bli lakket med en valgfri farge. Vi har et stort utvalg av farger i ulike nyanser. Behandlignen starter med en klassisk manikyr før neglene blir lakkert. Lakken herdes  under en UV-lampe</p>
                </div>
                
                <div class="tjenestene">
                    <img src="ikonmani.jpg" alt="Ikon">
                    <h3>Dekor</h3>
                    <p>Du fpr velge mellom et stort utvalg dekor-varianter. Du kan velge mellom å få på dekor som paljetter eller mønstere. Behandlingen består av en klassisk manikyr, påføring av shellac og til slutt dekor.</p>
                </div>
                
            </div>
            </div>
        
        </main>
    </body>
</html>