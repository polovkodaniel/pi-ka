<!DOCTYPE html>
<html lang="PL">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Piłka</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
    <header>
        <h1>Drużyny Piłkarskie</h1>
    </header>
    <main>
        <section class="l">
            <form action="index.php" method="POST">
                <p>Wubierz Kraj: </p>
                <select name="kraj" id="kraj">
                    <?php
                    $db=mysqli_connect('localhost','root','','pilka');
                    $wynik=mysqli_query($db,"SELECT DISTINCT `kraj` FROM `druzunu`;");
                    while($w=mysqli_fetch_array($wynik)){
                        echo "<option value='".$w['kraj']."'>".$w['kraj']."</option>";
                    }
                 
                    ?>
                </select>
                <input type="submit" name="Filtruj" value="Filtruj">
            </form>
            <h1>Wybrana drużyna to:</h1>
            <table>
                <thead><tr>
                    <th>Nazwa</th>
                    <th>Kraj</th>
                    <th>Trener</th>
                    <th>Trofea</th>
                    <th>Herb</th>
                </tr></thead><tbody>
            <?php
            if(isset($_POST['Filtruj']))
            {
                $kraj=$_POST['kraj'];
                $wynik2=mysqli_query($db ,"SELECT `nazwa`, `kraj`, `trener`, `trofea`, `herb_plik` FROM `druzunu` WHERE `kraj`='$kraj';");
                while($w2=mysqli_fetch_array($wynik2))
                {
                    echo "<tr>
                    <td>".$w2['nazwa']."</td>
                    <td>".$w2['kraj']."</td>
                    <td>".$w2['trener']."</td>
                    <td>".$w2['trofea']."</td>
                    <td><img src='".$w2['herb_plik']."' alt='herb'></td>
                </tr>";
                }
                
            }
            
            
            
            ?></tbody></table>
        </section>
        <section class="p">
            <form action="index.php" method="POST">
    <label>Nazwa drużyny:</label><br>
    <input type="text" name="nazwa" id="nazwa" required><br><br>

    <label>Kraj:</label><br>
    <input type="text" name="kraj2" id="kraj2" required><br><br>

    <label>Trener:</label><br>
    <input type="text" name="trener" id="trener" required><br><br>

    <label>Liczba trofeów:</label><br>
    <input type="number" name="trofea" id="trofea" min="0" required><br><br>

    <label>Nazwa pliku z herbem (np. herb.jpg):</label><br>
    <input type="text" name="herb" id="herb" required><br><br>

    <input type="submit" name="dodaj" id="dodaj" value="Dodaj drużynę">
    <?php
    if(isset($_POST['dodaj']))
            {
                $kraj2=$_POST['kraj2'];
                $herb=$_POST['herb'];
                $nazwa=$_POST['nazwa'];
                $trener=$_POST['trener'];
                $trofea=$_POST['trofea'];
                $wynik2=mysqli_query($db ,"INSERT INTO `druzunu`(`nazwa`, `kraj`, `trener`, `trofea`, `herb_plik`) VALUES ('$nazwa','$kraj2','$trener','$trofea','$herb')");
                echo "Twoja drużyna została dodana!";
                
            }
    
    ?>
</form>
        </section>
    </main>
    <footer>
        <h3>Polovko Daniel</h3>
    </footer>
    
</body>
</html>