
<?php
require_once "Compteur.php";


$c1 = new CompteBancaire("CB000001", "Sara Alami", 1000);
$c2 = new CompteBancaire("CB000002", "Omar Benani");


try {
    $c1->deposer(500);
    $c1->retirer(200);
    $c1->virerVers($c2, 300);

    echo $c1 . "<br>";
    echo $c2 . "<br>";

} catch (Throwable $e) {
    echo $e->getMessage() . "<br>";
}


try {
    $c1->retirer(5000);
} catch (RuntimeException $e) {
    echo $e->getMessage() . "<br>";
}


try {
    $c1->deposer(-50);
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
}


try {
    $c3 = new CompteBancaire("XYZ", "Ali");
} catch (InvalidArgumentException $e) {
    echo $e->getMessage() . "<br>";
}


$c2->setTitulaire(" Omar BENANI ");

echo $c2 . "<br>";


try {
    $c1->solde = 1000000;
} catch (Error $e) {
    echo $e->getMessage() . "<br>";
}


echo "Nombre de comptes : " .
     CompteBancaire::getNombreComptes() . "<br>";

echo "Devise : " . CompteBancaire::DEVISE;
?>
