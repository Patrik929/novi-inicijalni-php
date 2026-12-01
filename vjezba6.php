<?php
$cijena = 1600;
if ($cijena > 1000) {
    echo "Moguće plaćanje na rate.";
} elseif ($cijena > 500){
    echo "Besplatna dostava izvješće.";
} else {
    echo "standardni uvjeti.";
}
?>

<?php
$dan = 3;
switch ($dan) {
    case 6:
    case 7:
        echo"vikend";
        break;
    default:
        echo"radni dan";    
}

$ime = "Karlo";

switch (strtolower($ime[0])) {
    case "a":
    case "e":
    case "i":
    case "o":
    case "u":
        echo "Ime počinje samoglasnikom";
        break;

    default:
        echo "Ime počinje suglasnikom";
}

$nazivDana = match ($dan){
    1 =>"ponedeljak",
    2 =>"utorak",
    3 =>"srijeda",
    4 =>"četvrtak",
    5 =>"petak",
    6 =>"subota",
    7 =>"nedelja",
    default => "nepoznat dan",
};
?>

<?php

$dan = (int) date("N");
$sat = (int) date("G");

// provjera prema rasporedu 6D
if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $statusPoslovnice = "Otvoreno — radimo do 16:00";
    $klasa = "otvoreno";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $statusPoslovnice = "Otvoreno — radimo do 13:00";
    $klasa = "otvoreno";
} else {
    $statusPoslovnice = "Zatvoreno";
    $klasa = "zatvoreno";
}
?>

<?php
$sat = (int) date("G");

if ($sat < 12) {
    echo "Dobro jutro";
} elseif ($sat <= 18) {
    echo "Dobar dan";
} else {
    echo "Dobra večer";
}
?>

<?php
if ($cijena < 500) {
    echo "Povoljno";
}
?>

<?php
if ($dan >= 1 && $dan <= 5 && $sat >= 8 && $sat < 16) {
    $status = "Otvoreno — radimo do 16:00";
} elseif ($dan === 6 && $sat >= 9 && $sat < 13) {
    $status = "Otvoreno — radimo do 13:00";
} elseif ($dan >= 1 && $dan <= 4 && $sat < 8) {
    $status = "Zatvoreno — otvaramo danas u 8:00";
} elseif ($dan >= 1 && $dan <= 4 && $sat >= 16) {
    $status = "Zatvoreno — otvaramo sutra u 8:00";
} elseif ($dan === 5 && $sat >= 16) {
    $status = "Zatvoreno — otvaramo u ponedjeljak u 8:00";
} elseif ($dan === 6 && $sat < 9) {
    $status = "Zatvoreno — otvaramo danas u 9:00";
} else {
    $status = "Zatvoreno — otvaramo u ponedjeljak u 8:00";
}

echo $status;
?>

<?php

$danas = (int) date("N");

for ($i = 1; $i <= 7; $i++) {

    $dan = match ($i) {
        1 => "Ponedjeljak",
        2 => "Utorak",
        3 => "Srijeda",
        4 => "Četvrtak",
        5 => "Petak",
        6 => "Subota",
        7 => "Nedjelja"
    };

    $vrijeme = match ($i) {
        1, 2, 3, 4, 5 => "08:00 – 16:00",
        6 => "09:00 – 13:00",
        7 => "Zatvoreno"
    };

    $klasa = ($i === $danas) ? "danas" : "";

    echo "<p class='$klasa'>$dan: $vrijeme</p>";
}
?>