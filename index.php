<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imie = $_POST['imie'] ?? '';
    $data = $_POST['data'] ?? '';

    $data = date('d-m-Y', strtotime($data));    

    $plik = fopen('tekst.txt', 'a');

    fwrite($plik, $imie . " " . $data ."\n");

    fclose($plik);

    echo liczba_urodzen();
    
    exit;
}
function liczba_urodzen() {

    $plik = file('tekst.txt');
    $liczba = array_fill(0, 12, 0);

    foreach ($plik as $linia) {
        $words = explode(" ", trim($linia));
        $data = $words[1]; // DD-MM-YYYY

        list($dzien, $miesiac, $rok) = explode("-", $data);

        $index = intval ($miesiac) - 1; // 0–11
        $liczba[$index]++;
    }

    $miesiace = [
        "Styczeń", "Luty", "Marzec", "Kwiecień", "Maj", "Czerwiec",
        "Lipiec", "Sierpień", "Wrzesień", "Październik", "Listopad", "Grudzień"
    ];

    $wynik = "";
    for ($i = 0; $i < 12; $i++) {
        $wynik .= $miesiace[$i] . ": " . $liczba[$i] . "\n";
    }

    return $wynik;
}
?>

<form method="post">
    <label>Imię:
        <input type="text" name="imie">
    </label>
    <label>Data urodzenia:
        <input type="date" name="data">
    </label>
    <button type="submit">Potwierdz</button>
</form>



