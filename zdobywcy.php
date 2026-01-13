<!DOCTYPE html>
<html lang="pl-PL">
<head>
    <meta charset="UTF-8">
    <title>ZDOBYWCY GÓR</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header><h1>Klub zdobywców gór polskich</h1></header>
    <nav>
        <a href="kw1.png">kwerenda1</a>
        <a href="kw2.png">kwerenda2</a>
        <a href="kw3.png">kwerenda3</a>
        <a href="kw4.png">kwerenda4</a>
    </nav>
    <main>
        <section id="lewy">
        <img src="logo.png" alt="logo zdobywcy">
        <h3>razem z nami: </h3>
        <ul>
            <li>wyjazdy</li>
            <li>szkolenia</li>
            <li>reakcja</li>
            <li>wypoczynek</li>
            <li>wyzwania</li>
        </ul>
        </section>
        <section id="prawy">
            <h2>Dołącz do naszego zespołu!</h2>
            <p>Wpisz swoje dane do formularza:</p>
            <form method="post" action="zdobywcy.php">
            <label>Nazwisko: </label><input type="text">
            <label>Imię: </label><input type="text">
            <label>Funkcja: </label>
            <label>Email: </label><input type="text">
            <button>Dodaj</button>
            <table>
                <tr><th>Nazwisko</th><th>Imię</th><th>Funkcja</th><th>Email</th></tr>
                
            </table>
            <?php
if(isset($_POST['nazwisko']) && isset($_POST['imie']) && isset($_POST['funkcja']) && isset($_POST['email'])) {
    $nazwisko = $_POST['nazwisko'];
    $imie = $_POST['imie'];
    $funkcja = $_POST['funkcja'];
    $email = $_POST['email'];

    $polaczenie = mysqli_connect('localhost', 'root', '', 'zdobywcy');
    $zapytanie = "INSERT INTO osoby (nazwisko, imie, funkcja, email) VALUES ('$nazwisko', '$imie', '$funkcja', '$email');";
    $wynik = mysqli_query($polaczenie, $zapytanie);
}
?>
<?php
$polaczenie = mysqli_connect('localhost', 'root', '', 'zdobywcy');
$zapytanie = "SELECT nazwisko, imie, funkcja, email FROM osoby;";
$wynik = mysqli_query($polaczenie, $zapytanie);

foreach($wynik as $wiersz) {
    echo '<tr>';
    echo '<td>'.$wiersz['nazwisko'].'</td>';
    echo '<td>'.$wiersz['imie'].'</td>';
    echo '<td>'.$wiersz['funkcja'].'</td>';
    echo '<td>'.$wiersz['email'].'</td>';
    echo '</tr>';
}

mysqli_close($polaczenie);
?>

            </form>
        </section>
    </main>
    <footer><p>Stronę wykonał: Ksawier Zieziula</p></footer>
</body>
</html>