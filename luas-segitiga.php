<!DOCTYPE html>
<html>
<head>
    <title>Luas Segitiga (POST)</title>
</head>
<body>
    <h2>Hitung Luas Segitiga (Method POST)</h2>
    <form method="post">
        <label>Alas:</label>
        <input type="number" name="alas" required><br>
        <label>Tinggi:</label>
        <input type="number" name="tinggi" required><br>
        <input type="submit" value="Hitung">
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $alas = $_POST["alas"];
        $tinggi = $_POST["tinggi"];
        $luas = 0.5 * $alas * $tinggi;
        echo "<h3>Luas segitiga = $luas</h3>";
    }
    ?>
</body>
</html>
