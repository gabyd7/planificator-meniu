<?php
error_log("Aplicatia a fost incarcata cu succes! 
Serverul PHP ruleaza corect.");

echo "<h1>Serverul functioneaza!</h1>";
echo "<p>Aceasta aplicatie iti permite sa planifici
 mesele pentru intreaga saptamana intr-un mod simplu 
 si rapid. Poti alege retete pentru fiecare zi, de 
 la mic dejun pana la cina, si sa ai mereu o imagine 
 clara asupra a ceea ce vei manca. Nu mai pierzi timp 
 dimineata sa te gandesti ce gatesti — totul este 
 planificat dinainte.</p>";
?>

<?php

$numere = [12, 7, 5, 18, 24, 9, 11, 30, 2, 15];

$pare = 0;
$impare = 0;

for ($i = 0; $i < count($numere); $i++) {

    if ($numere[$i] % 2 == 0) {
        echo $numere[$i] . " este număr par <br>";
        $pare++;
    } else {
        echo $numere[$i] . " este număr impar <br>";
        $impare++;
    }
}

echo "<br>";
echo "Numere pare: " . $pare . "<br>";
echo "Numere impare: " . $impare;

?>