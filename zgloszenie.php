<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pogotowie ratunkowe</title>
    <link rel="stylesheet" href="styl5.css">
    <style>
        body{margin:0;padding:0;}
        #stopka1,#stopka2,#stopka3{
            position:absolute;
            top:297px;
            left:0;
        }
            #stopka1 {left: 0%;}
            #stopka2 {left: 40%;}
            #stopka3 {left: 90%;}
        </style>
</head>
<body>
    <div id="baner1">
        <img src="obraz.jpg" alt="pogotowie">
    </div>
    <div id="baner2">
        <h1>
            Pogotowie <br>
            Ratunkowe
        </h1>
    </div>
    <div id="baner3">
        <p>
            Kontakt: <br>
            022 222 11 333
        </p>
    </div>
    <div id="blok_glowny">
        <h2>
            Nowe ogłoszenie
        </h2>
        <?php
        $z_rat=$_POST['z_rat'];
        $n_dysp=$_POST['n_dysp'];
        $adres=$_POST['adres'];
        $connect=mysqli_connect("localhost","root","","ratownictwo");
        $query=mysqli_query($connect, "INSERT INTO zgloszenia VALUES ('NULL', '$z_rat','$n_dysp','$adres',0,CURTIME())");
        mysqli_close($connect);
?>
       
    <div id="stopka1">
        <h4>Numery alarmowe</h4>
        <ul>
            <li>999</li>
            <li>112</li>
        </ul>
    </div>
    <div id="stopka2">
        <a href="kwerendy.txt">Pobierz kwerendy</a>
    </div>
    <div id="stopka3">
        <p>Autor: <br> 11111111111</p>
    </div>
</body>
</html>