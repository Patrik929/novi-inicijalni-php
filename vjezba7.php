<?php
for ($i = 1; $i <=5; $i++){
    echo "Redak $i<br>";
}

for ($i = 2; $i <= 20; $i += 2) {
    echo $i . " ";
}

for ($i = 10; $i >= 1; $i--) {
    echo $i . " ";
}
echo "Start!";

$zbroj = 0;

for ($i = 1; $i <= 100; $i++) {
    $zbroj += $i;
}

echo $zbroj;
?>

<?php
$n = 1;
$godina = 365 * 24 * 60 * 60;

while ((10 ** $n) / 1000 <= $godina) {
    $n++;
}

echo $n;
?>


<?php
$cijenaPoRacunalu = 12;
$popust = 0.10;

for ($korakCjenika = 5; $korakCjenika <= 50; $korakCjenika += 5) {
    $ukupno = $korakCjenika * $cijenaPoRacunalu;
    if ($korakCjenika >= 20) {
        $ukupno = $ukupno * (1 - $popust);
        $klasa = "popust";
    } else {
        $klasa = "";
    }
    echo "<tr class='$klasa'>";
    echo "<td>$korakCjenika</td>";
    echo "<td>" . number_format($ukupno, 2, ',', '.') . " €</td>";
    echo "</tr>";
}
?>


<select name="zaposlenici">
<?php
for ($i = 10; $i <= 200; $i += 10) {
    echo "<option value='$i'>$i</option>";
}
?>
</select>

<select name="godina">
<?php
$godina = (int) date("Y");

for ($i = $godina; $i >= 1990; $i--) {
    echo "<option value='$i'>$i</option>";
}
?>
</select>