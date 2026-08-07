<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

// Input tinggi berlian
$n = 3;
echo "Masukkan tinggi: " . $n . "<br>";

echo"<pre>";
// Bagian atas
for ($i = 1; $i <= $n; $i++) {

    // Spasi
    for ($j = $i; $j < $n; $j++) {
        echo "&nbsp";
    }

    // Bintang
    for ($j = 1; $j <= 2 * $i - 1; $j++) {
        echo "*";
    }

    echo "\n";
}

// Bagian bawah
for ($i = $n - 1; $i >= 1; $i--) {

    // Spasi
    for ($j = $i; $j < $n; $j++) {
        echo "&nbsp";
    }

    // Bintang
    for ($j = 1; $j <= 2 * $i - 1; $j++) {
        echo "*";
    }

    echo "\n";
}
echo"</pre>";
?>
</body>
</html>