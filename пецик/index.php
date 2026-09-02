<?php
$komunikat = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $imie = trim($_POST["imie"]);
    $email = trim($_POST["email"]);
    $wiek = $_POST["wiek"];
    $plec = $_POST["plec"] ?? "";
    $kraj = $_POST["kraj"];
    $zainteresowania = $_POST["zainteresowania"] ?? [];
    $zgoda = isset($_POST["zgoda"]) ? "Tak" : "Nie";

    if ($imie == "" || $email == "" || $wiek == "" || $plec == "") {
        $komunikat = "Uzupełnij wszystkie wymagane pola.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $komunikat = "Podaj poprawny adres e-mail.";
    } elseif ($wiek < 1 || $wiek > 120) {
        $komunikat = "Podaj poprawny wiek.";
    } else {
        $listaZainteresowan = implode(", ", $zainteresowania);
        $dane =
            "Imię: " . $imie . PHP_EOL .
            "E-mail: " . $email . PHP_EOL .
            "Wiek: " . $wiek . PHP_EOL .
            "Płeć: " . $plec . PHP_EOL .
            "Kraj: " . $kraj . PHP_EOL .
            "Zainteresowania: " . $listaZainteresowan . PHP_EOL .
            "Zgoda: " . $zgoda . PHP_EOL .
            "-----------------------------" . PHP_EOL;

        $plik = fopen("dane.txt", "a");
        fwrite($plik, $dane);
        fclose($plik);
        $komunikat = "Dane zostały poprawnie zapisane do pliku.";
    }
}
?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Formularz PHP</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="formularz">
    <h1>Formularz użytkownika</h1>
    <?php if ($komunikat != "") echo "<p class='komunikat'>$komunikat</p>"; ?>
    <form method="POST" enctype="multipart/form-data">
        <label>Imię:</label>
        <input type="text" name="imie" required>

        <label>E-mail:</label>
        <input type="email" name="email" required>

        <label>Wiek:</label>
        <input type="number" name="wiek" min="1" max="120" required>

        <label>Płeć:</label>
        <div class="radio">
            <input type="radio" name="plec" value="Mężczyzna" required> Mężczyzna
            <input type="radio" name="plec" value="Kobieta"> Kobieta
        </div>

        <label>Kraj:</label>
        <select name="kraj">
            <option value="Polska">Polska</option>
            <option value="Ukraina">Ukraina</option>
            <option value="Niemcy">Niemcy</option>
            <option value="Czechy">Czechy</option>
        </select>

        <label>Zainteresowania:</label>
        <select name="zainteresowania[]" multiple>
            <option value="Gry komputerowe">Gry komputerowe</option>
            <option value="Sport">Sport</option>
            <option value="Muzyka">Muzyka</option>
            <option value="Programowanie">Programowanie</option>
            <option value="Filmy">Filmy</option>
        </select>
        <p class="info">Przytrzymaj CTRL, aby zaznaczyć kilka opcji.</p>

        <div class="checkbox">
            <input type="checkbox" name="zgoda"> Zgadzam się na zapisanie danych
        </div>

        <label>Zdjęcie:</label>
        <input type="file" name="zdjecie" accept="image/*">

        <button type="submit">Zapisz dane</button>
    </form>
</div>
</body>
</html>
