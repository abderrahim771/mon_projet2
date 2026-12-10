<?php 
function additionner(float $a,float $b):float
{
    return $a+$b;
}

function soustraire(float $a,float $b):float
{
    return $a-$b;
}

function multipler(float $a,float $b):float
{
    return $a*$b;
}

function deviser(float $a,float $b):float
{
    if ($b==0){
        throw new InvalidArgumentException("Division par zéro impossible");
    }
    return $a/$b;
}

function estPair(int $n):bool
{
    if ($n % 2==0){
        return true;
    }
    else {
        return false;
    }
}

function maximum(float $a,float $b,float $c):float
{
    $max=$c;
    if ($a>$max){
        $max=$a;
    }
    if ($b>$max){
        $max=$b;
    }
    return $max;
}

function flor(float $a):bool
{
    if ($a<2){
        return false;
    }
    for ($i=2;$i<=sqrt($a);$i++){
        if ($a % $i==0){
            return false;
        }
    }
    return true;
}

function calculerttc(float $ht,float $tva=20):float
{
    return $ht+($ht*$tva/100);
}

function calculerRemise(float $prix, float $pourcentage): float
{
    return $prix*($pourcentage/100);
}

function calculerFacture(float $prixUnitaire, int $quantite, float $remise = 0, float $tva = 20.0): float
{
    $total = $prixUnitaire * $quantite;
    $totalRemise = $total - calculerRemise($total, $remise);
    return calculerTTC($totalRemise, $tva);
}

function moyenne1(float ...$notes):float
{
    if (count($notes)==0){
        return 0;
    }
    $somme=0;
    foreach ($notes as $note) {
        $somme+=$note;
    }
    return $somme/count($notes);
}

function airecercle(float $rayon):float
{
    return round(M_PI*$rayon*$rayon,2);
}

function celsiusVersFahrenheit(float $c): float
{
    return $c*9/5+32;
}

function factorielle(int $n):int
{
    $resultat=1;
    for($i=1;$i<=$n;$i++){
        $resultat=$resultat*$i;
    }
    return $resultat;
}

function fibonacci(int $n):array
{
    $resultat=[];
    if ($n<=0){
        return [];
    }
    if ($n>=1){
        $resultat[] = 0;
    }
    if ($n>=2){
        $resultat[] = 1;
    }
    for ($i=2;$i<$n;$i++){
        $resultat[$i]=$resultat[$i-1]+$resultat[$i-2];
    }
    return $resultat;
}

function jjjjj(int $n):int
{
    $compteur=0;
    while($n>0){
        $n=(int)($n/10);
        $compteur=$compteur+1;
    }
    return $compteur;
}

function puissanceRec(float $x, int $n): float
{
    if ($n == 0) {
        return 1;
    }
    return $x * puissanceRec($x, $n - 1);
}

$notes=[14,15,12,15,14,18];
$noms=["abderrahim","ayoub","yassin"];
?>

