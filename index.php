<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="styl.css">
</head>
<body>
<?php
    $server = "localhost";
    $user = "root";
    $password = "";
    $database = "zgloszenia";

    $connection = mysqli_connect($server, $user, $password, $database);
   
?>
    <header class="header"><h1>Zgłoszenia wydarzeń</h1></header>
    <div class="lewy">
        <form action="">
        <h2>Personel</h2>
        <input type="checkbox" >
        <label >Policjant</label>
          <input type="checkbox" >
          <label >Ratownik</label>
          <button class="lewy-btn">Przypisz</button>
          </form>
         <h3>Wybrane opcje ratownik</h3> 
            <table>
                <thead>
                    <tr>
                        <th>Id</th>
                        <th>Imię</th>
                        <th>Nazwisko</th>
                    </tr>
                </thead>
                <tbody>
                  
                    </tbody>
            </table>
    </div>
    <div class="prawy">
        <h2>Nowe zgłoszenie</h2>
        <ol>
            <?php
    $q = mysqli_query($connection,"SELECT * FROM personel");

    while($t = mysqli_fetch_row($q))
        
    echo "<li>$t[0] $t[1]</li>";
    ?>
        </ol>
        <label for="inputd">Wybierz osobę do przypisania:</label>
        <input type="text" id="inputd" >
        <button class="prawy-btn">Przypisz</button>
    </div>
    <footer class="footer"> <p>Stronę wykonał: tihiy_gosty#dobryak</p></footer>
</body>
</html>