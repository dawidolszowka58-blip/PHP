<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styl.css">
    <title>Wodospady</title>
</head>
<body>
    <header id="naglowek"> 
        <h2>Łowcy wodospadów</h2>
    </header> 
    <section id="glowny">
        <section id="boczny">
        <?php
            // Skrypt 1
            $polaczenie = mysqli_connect('localhost', 'root', '', 'wodospady');
            $zapytanie1 = "SELECT idKontynent, nazwa FROM kontynenty;";
            $wynik1 = mysqli_query($polaczenie, $zapytanie1);
            while ($wiersz = mysqli_fetch_array($wynik1)) {
                echo "<a href='index.php?idKontynent={$wiersz['idKontynent']}'> {$wiersz['nazwa']}</a>";
            }
            ?>
        </section> 
        <section id="sekcji">
            <table id="tabela"> 
                <tr>
                    <th>Identyfikator</th>
                    <th>Państwo</th>
                    <th>Nazwa wodospadu </th>
                    <th>Wysokość</th>
                </tr>
                <?php
                // Skrypt 2
                $idKontynent = 6;
                if (isset($_GET['idKontynent'])) {
                    $idKontynent = $_GET['idKontynent'];
                }
                $zapytanie3 = "SELECT idObiekt, panstwo, nazwa, wartoscCechy FROM obiekty WHERE idRodzaj = 10 AND idKontynent = $idKontynent;";
                $wynik3 = mysqli_query($polaczenie, $zapytanie3);
                while ($wiersz = mysqli_fetch_array($wynik3)) {
                    echo "<tr>
                            <td>{$wiersz['idObiekt']}</td>
                            <td>{$wiersz['panstwo']}</td>
                            <td>{$wiersz['nazwa']}</td>
                            <td>{$wiersz['wartoscCechy']}</td>
                        </tr>";
                }
                ?>
            </table>
            <h4>Wpisz osiągnięcie do bazy </h4>
            <form action="index.php" method="post">
                <label for="identyfikator">Identyfikator wodospadu:</label>
                <input type="number" id="identyfikator" name="identyfikator">
               <label for="turysta">Turysta:</label>
                <input type="text" id="turysta" name="turysta">
                <select name="turysta" id="turysta">
                <?php
                    // Skrypt 3
                    $zapytanie5 = "SELECT idTurysta, nick FROM turysci";
                    $wynik5 = mysqli_query($polaczenie, $zapytanie5);
                    while ($wiersz = mysqli_fetch_array($wynik5)) {
                        echo "<option value='{$wiersz['idTurysta']}'>{$wiersz['nick']}</option>";
                    }
                    ?>
                </select>
            </form>
            <?php
            // Skrypt 4
            if (isset($_POST['submit'])) {
                $idWodospad = $_POST['identyfikator'];
                $idTurysta = $_POST['turysta'];
                $zapytanie4 = "INSERT INTO osiagniecia VALUES (NULL, $idWodospad, $idTurysta);";
                mysqli_query($polaczenie, $zapytanie4);
            }
            ?>
        </section>
    </section>
    <nav id="nawigacja">
        <h3>Wodospady w Polsce </h3>
        <img  src="kamienczyk.jpg" alt="Wodospad ">
        <img  src="siklawica1.jpg" alt="Wodospad ">
        <img  src="siklawa.jpg" alt="Wodospad ">
        <img  src="wilczki.jpg" alt="Wodospad ">
    </nav>
    <footer id="footer">
        <p> Autor: Dawid Olszówka</p>
     </footer>
     <?php mysqli_close($polaczenie); ?>
</body>
</html>