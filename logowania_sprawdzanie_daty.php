<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $imie = $_POST['imie'] ?? '';
    $nazwisko = $_POST['nazwisko'] ?? '';

    $data = date('Y-m-d H:i:s');

    $plik = fopen('tekst.txt', 'a');

    fwrite($plik, $imie . " " . $nazwisko . ' ' . $data ."\n");

    fclose($plik);

    echo logowania();
    exit;
}

function logowania() {
    $plik = file("tekst.txt");
    $liczba = 0;
    
    for($i = 0; $i < count($plik); $i++){
        $words = explode(" ", $plik[$i]);
        $czas = $words[3];
        $dzien = $words[2];
        if( $dzien == "2026-03-03") {
            if( $czas >= '10:11:33' && $czas <= '11:00:00'){
                $liczba += 1;
        }
        }
        
    }
    return $liczba;

}
?>

<form method="post">
    <label>Imię:
        <input type="text" name="imie">
    </label>
    <label>Nazwisko:
        <input type="text" name="nazwisko">
    </label>
    <button type="submit">Login</button>
</form>



