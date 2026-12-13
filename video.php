 <?php
    $tilkobling=mysqli_connect ("localhost","root","", "neglesalong");

?>
<!DOCTYPE html>
<html>
    <head>
        <title>Sidetittel</title>
        <meta charset="utf-8" />
        <link rel="stylesheet" type="text/css" href="index.css" />
    </head>
    
    <body>
            <main>
                <div id="hoveddel">
            <video loop="loop" autoplay="autoplay" controls="controls">
        <source src="neglevideo.mp4" type ="video/ogg">
        <source src="neglevideo.MOV" type ="video/ogg">
        Nettleseren støtter ikke videoavspilling
        </video>
            </div>
            </main>
    </body>
</html>