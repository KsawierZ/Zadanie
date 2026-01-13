<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Komis aut</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
<h1><b><i>KupAuto!</i></b> Internetowy Komis Samochodowy</h1>
    </header>

    <main>
    <section id="pierwszy">
    <?php
    $polaczenie=mysqli_connect("localhost", "root", "", "kupauto");
    $zapytanie="SELECT model, rocznik, przebieg, paliwo, cena, zdjecie FROM samochody WHERE id=10;";
    $wynik=mysqli_query($polaczenie,$zapytanie);
    foreach($wynik as $wiersz){
        echo '<img src="'.$wiersz['zdjecie'].'" alt='.'"oferta dnia">';
        echo "<h4>Oferta Dnia: Toyota ".$wiersz['model']."</h4>";
        echo "<p>Rocznik: ".$wiersz['rocznik'].", przebieg: ".$wiersz['przebieg'].", rodzaj paliwa: ".$wiersz['paliwo']."</p>";
        echo "<h4>Cena: ".$wiersz['cena']."</h4>";
    }
    ?>
    </section>

    <section id="drugi">
        <h2>Oferty Wyróżnione</h2>
        <div class="oferty">
        <?php 
        $zapytanie="SELECT nazwa, model, rocznik, cena, zdjecie FROM samochody JOIN marki ON marki_id=marki.id WHERE wyrozniony=1 LIMIT 4;";
        $wynik=mysqli_query($polaczenie,$zapytanie);
        foreach($wynik as $wiersz){
            echo '<div class="box">';
            echo '<img src="'.$wiersz['zdjecie'].'" alt='.$wiersz['model'].'">';
            echo "<h4>".$wiersz['nazwa']." ".$wiersz['model']."</h4>";
            echo "<p>Rocznik ".$wiersz['rocznik']."</p>";
            echo "<h4>Cena: ".$wiersz['cena']."</h4>";
            echo "</div>";
        }
        ?>
        </div>
    </section>

    <section id="trzeci">
        <h2>Wybierz markę</h2>
        <form action="KupAuto.php" method="post">
            <select name="lista" id="lista">
            <?php
          $zapytanie="SELECT nazwa FROM marki;";
          $wynik=mysqli_query($polaczenie,$zapytanie);
          foreach($wynik as $wiersz){
            echo '<option value="'.$wiersz['nazwa'].'">'.$wiersz['nazwa'].'</option>';
          }
          ?>
          </select>
          <button type="submit">Wyszukaj</button>
        </form>
        <?php
        if(isset($_POST['lista'])) {
            $model=$_POST['lista'];
            $zapytanie="SELECT model, cena, zdjecie FROM samochody JOIN marki ON marki_id=marki.id WHERE nazwa='$model';";
            $wynik=mysqli_query($polaczenie,$zapytanie);
            foreach ($wynik as $wiersz){
                echo "<div>";
                echo '<img src="'.$wiersz['zdjecie'].'" alt="'.$wiersz['model'].'">';
                echo "<h4>".$model." ".$wiersz['model']."</h4>";
                echo "<h4>Cena: ".$wiersz['cena']."</h4>";
                echo "</div>";
            }
        }
        mysqli_close($polaczenie);
        ?>
    </section>

    </main>
    <footer>
        <p>Stronę wykonał: Ksawier Zieziula</p>
        <p><a href="http://firmy.pl/komis">Znajdź nas także</a></p>
    </footer>
</body>
</html>