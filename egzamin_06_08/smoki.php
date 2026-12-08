<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smoki</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h2> Poznaj Smoki!</h2>
    </header>
    <nav id="bloki">   
        <div id="blok1" onclick="zmienSekcje('blok1','sekcja1')"> Baza </div>
        <div id="blok2" onclick="zmienSekcje('blok2','sekcja2')"> Opisy</div>
        <div id="blok3" onclick="zmienSekcje('blok3','sekcja3')"> Galeria </div>
    </nav>  

    <main id="srodek">
        <div id="sekcja1">
            <h3>Baza Smoków</h3>
            <form action="smoki.php" method="post">
                <select name="pochodzenie">
                    <?php 
                     $polaczenie = mysqli_connect('localhost', 'root', '', 'smoki');
                     $zapytanie2 = "select distinct pochodzenie from smok order by pochodzenie ASC";
                    $wynik2=mysqli_query($polaczenie, $zapytanie2);
                    while($wiersz2=mysqli_fetch_array($wynik2)){
                        echo "<option value='".$wiersz['pochodzenie']."'>".$wiersz['pochodzenie']."</option>";
                    }
                    ?>
                </select>
                <button name="submit">Szukaj</button>
            </form>
            <table>
                <tr>
                    <th>Nazwa</th>
                    <th>Długość</th>
                    <th>Szerokość</th>
                </tr>
                <?php 
                if (isset($_POST["submit"])) {
                        $pochodzenie = $_POST["pochodzenie"];
                        $zapytanie1 = "SELECT nazwa, dlugosc, szerokosc FROM smok WHERE pochodzenie ='$pochodzenie';";
                        $wynik1 = mysqli_query($polaczenie, $zapytanie1);
                        while ($wiersz = mysqli_fetch_array($wynik1)) {
                            echo "<tr>
                                <td>{$wiersz['nazwa']}</td>
                                <td>{$wiersz['dlugosc']}</td>
                                <td>{$wiersz['szerokosc']}</td>
                            </tr>";
                        }
                    }
                    mysqli_close($polaczenie);

                ?>
            </table>
        </div>
        <div id="sekcja2">
            <h3>Opisy Smoków</h3>
            <dl>
                <dt>Smok czerwony</dt>
                <dd>Pochodzi z Chin. Ma 1000 lat. Żywi się mniejszymi zwierzętami. 
                    Posiada łuski cenne na rynkach wschodnich do wyrabiania lekarstw. 
                    Jest dziki i groźny.</dd>
                <dt>Smok zielony</dt>
                <dd>Pochodzi z Bułgarii. Ma 10000 lat. Żywi się mniejszymi zwierzętami, ale tylko w kolorze zielonym. 
                    Jest kosmaty. Z sierści zgubionej przez niego, tka się najdroższe materiały.</dd>
                <dt>Smok niebieski</dt>
                <dd>Pochodzi z Francji. Ma 100 lat. Żywi się owocami morza. Jest natchnieniem dla najlepszych malarzy.
                     Często im pozuje. Smok ten jest przyjacielem ludzi i czasami im pomaga. 
                     Jest jednak próżny i nie lubi się przepracowywać.</dd>
            </dl>
        </div>
        <div id="sekcja3">
            <h3>Galeria</h3>
            <img src="smok.jpg" alt="Smok czerwony" >
            <img src="smok2.jpg" alt="Smok wielki" >
            <img src="smok3.jpg" alt="Skrzydlaty Smok" >
        </div>
    </main> 

    <footer>
        <p>Stronę wykonał: Dawid Olszówka</p>
        <script src="skrypt.js"></script>
    </footer>
</body>
</html>