<!DOCTYPE html>
<html>
<head>
    <title>Luas Persegi (POST)</title>
</head>
<body>
    <h2>Hitung Luas Persegi (Method POST)</h2>
    <form method="post">
        <label>Panjang sisi:</label>
        <input type="number" name="sisi" required>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $sisi = $_POST["sisi"];
        $luas = $sisi * $sisi;
        echo "<h3>Luas persegi = $luas</h3>";
    }
    ?>
</body>
</html>
