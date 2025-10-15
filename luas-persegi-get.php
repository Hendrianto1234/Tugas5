<!DOCTYPE html>
<html>
<head>
    <title>Luas Persegi (GET)</title>
</head>
<body>
    <h2>Hitung Luas Persegi (Method GET)</h2>
    <form method="get">
        <label>Panjang sisi:</label>
        <input type="number" name="sisi" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if (isset($_GET["sisi"])) {
        $sisi = $_GET["sisi"];
        $luas = $sisi * $sisi;
        echo "<h3>Luas persegi = $luas</h3>";
    }
    ?>
</body>
</html>
