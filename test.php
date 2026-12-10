<?php require_once "function.php";
   echo additionner(10,5)."<br>";
   echo multipler(10,5)."<br>";
   echo deviser(10,5)."<br>";
   echo estPair(12)."<br>";
   echo maximum(12,15,14)."<br>";



   try{
    echo deviser(10,5);
}
catch(InvalidArgumentException $e){
    echo $e->getMessage();
}?>



<?php
$notes=[14,15,12,15,14,18,15];
$noms=["abderrahim","ayoub","yassin"];
echo $notes[0]."<br>";
echo $notes[array_key_last($notes)]."<br>";
echo count($notes)."<br>";
for ($i=0;$i<count($notes);$i++){
echo $notes[$i]."<br>";
}
foreach($notes as $note){
    echo $note."<br>";
}
foreach($noms as $i=>$nom){
    echo $nom;
}
array_push($notes,12);//pour ajouter dans la fin
array_unshift($notes,11); //pour ajouter dans le debut
array_pop($notes);//pour retirer dans la fin
array_shift($notes);//pour retirer dans le debut
array_splice($notes,1,2,[0]);
unset($notes[1]);
print_r($notes);
if (in_array(17, $notes)) {
    echo "La note 17 existe";
} else {
    echo "La note 17 n'existe pas";
}


$indice = array_search(9, $notes);

if ($indice !== false) {
    echo "La note 9 se trouve à l'indice : " . $indice;
} else {
    echo "La note 9 n'existe pas";
}


if (in_array("Omar", $noms)) {
    echo "Omar existe dans le tableau";
} else {
    echo "Omar n'existe pas dans le tableau";
}
foreach($notes as $note){
    echo $note."<br>";
} ;
$sum=array_sum($notes);
print_r($sum);
$moy=array_sum($notes)/count($notes);
$min=min($notes);// minimal
$max=max($notes); //maximal
print_r($moy);
print_r($min);
print_r($max);
$nb=0;
foreach($notes as $note){
    if($note>10){
        $nb++;
    }
}

print_r("le nombre de 10".$nb);

$fil=array_filter($notes,function($x){
    return $x>10;
});
$resultat=count($fil);
print_r("le nombre de 10".$resultat);
$admis = count(array_filter($notes, function($x) {
    return $x >= 10;
}));

$pourcentage = ($admis / count($notes)) * 100;

echo "Le pourcentage de réussite : " . round($pourcentage, 2) . "%";



$copie = $notes;
sort($copie);

$n = count($copie);
$milieu = (int)($n / 2);

if ($n % 2 != 0) {
    $mediane = $copie[$milieu];
} else {
    $mediane = ($copie[$milieu - 1] + $copie[$milieu]) / 2;
}

echo "La médiane : " . $mediane;



$copie=$notes;
sort($copie);
print_r($copie)."<br>";

rsort($copie);
print_r($copie)."<br>";


rsort($copie);

$top3 = array_slice($copie, 0, 3);

print_r($top3);


$bonus = array_map(function($x) {
    return min($x + 1, 20);
}, $notes);

print_r($bonus);


$admis = array_filter($notes, function($x) {
    return $x >= 10;
});

$admis = array_values($admis);

print_r($admis);



$total = array_reduce($notes, function($acc, $x) {
    return $acc + $x;
}, 0);

echo "La somme des notes : " . $total;


$maj = array_map("strtoupper", $noms);

print_r($maj);






$prenoms = ["Omar", "Ali", "Yassine"];
echo implode(", ", $prenoms) . "<br>";



$chaine = "php,js,sql,php,html,js";

$tab = explode(",", $chaine);
$tab = array_unique($tab);

print_r($tab);
echo "<br>";


$a = ["php", "sql"];
$b = ["js", "sql"];

$tab = array_merge($a, $b);
$tab = array_unique($tab);

print_r($tab);
echo "<br>";



$a = ["php", "js", "sql"];
$b = ["js", "html", "sql"];

$commun = array_intersect($a, $b);
$diff = array_diff($a, $b);

print_r($commun);
echo "<br>";

print_r($diff);
echo "<br>";



$tab = range(1, 10);

$resultat = array_chunk($tab, 3);

print_r($resultat);







function moyenne(array $notes): float {
    if (count($notes) == 0) {
        return 0.0;
    }

    return array_sum($notes) / count($notes);
};



function mediane(array $notes): float {
    if (count($notes) == 0) {
        return 0.0;
    }

    $copie = $notes;
    sort($copie);

    $n = count($copie);
    $milieu = (int)($n / 2);

    if ($n % 2 != 0) {
        return (float)$copie[$milieu];
    } else {
        return ($copie[$milieu - 1] + $copie[$milieu]) / 2;
    }
}



function admis(array $notes, float $seuil = 10): array {
    $resultat = array_filter($notes, function($x) use ($seuil) {
        return $x >= $seuil;
    });

    return array_values($resultat);
}



function meilleures(array $notes, int $n = 3): array {
    if (count($notes) == 0 || $n <= 0) {
        return [];
    }

    $copie = $notes;
    rsort($copie);

    return array_slice($copie, 0, $n);
}



function histogramme(array $notes): void {
    foreach ($notes as $note) {
        echo $note . " : " . str_repeat("*", (int)$note) . "<br>";
    }
}



$notes = [12, 15, 8, 17, 9, 14, 11];

echo "Moyenne : " . moyenne($notes) . "<br>";
echo "Mediane : " . mediane($notes) . "<br>";

echo "Admis : ";
print_r(admis($notes));
echo "<br>";

echo "Meilleures notes : ";
print_r(meilleures($notes));
echo "<br>";

echo "Histogramme : <br>";
histogramme($notes);


$vide = [];

echo "<br>Moyenne vide : " . moyenne($vide);
echo "<br>Mediane vide : " . mediane($vide);

print_r(admis($vide));
print_r(meilleures($vide));

histogramme($vide);












function rotation(array $t, int $n): array {
    $n = $n % count($t);

    return array_merge(
        array_slice($t, -$n),
        array_slice($t, 0, count($t) - $n)
    );
}

$t = [1, 2, 3, 4, 5];
print_r(rotation($t, 2));



function aplatir(array $matrice): array {
    $resultat = [];

    foreach ($matrice as $ligne) {
        foreach ($ligne as $element) {
            $resultat[] = $element;
        }
    }

    return $resultat;
}

$matrice = [[1, 2], [3, 4]];
print_r(aplatir($matrice));



function aplatir1(array $matrice): array {
    return array_merge(...$matrice);
}









?>
