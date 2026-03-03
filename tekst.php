<?php
/*
$txt = fopen("licznik.txt", "r");

$txt_drugi = fgets($txt);

fclose($txt);
$txt_drugi++;

$txt =fopen("licznik.txt","w");

fwrite($txt, $txt_drugi);
fclose($txt);*/


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imie = $_POST['imie'] ?? '';
    $nazwisko = $_POST['nazwisko'] ?? '';

    $plik = fopen('tekst.txt', 'a');

    fwrite($plik, $imie . " " . $nazwisko . "\n");

    fclose($plik);

    $linie = file('tekst.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    sort($linie, SORT_STRING | SORT_FLAG_CASE);

    file_put_contents('tekst.txt', implode("\n", $linie) . "\n");


    echo "Zapisano!";
    exit;
}
?>

<form method="post">
    <label>Imię:
        <input type="text" name="imie">
    </label>
    <label>Nazwisko:
        <input type="text" name="nazwisko">
    </label>
    <button type="submit">Wyślij</button>
</form>



