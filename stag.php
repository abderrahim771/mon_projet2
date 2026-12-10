
<?php


$stagiaire = [
    'nom' => 'Alami',
    'prenom' => 'Sara',
    'age' => 21,
    'filiere' => 'Développement digital',
    'notes' => ['php' => 16, 'js' => 14, 'sql' => 15],
];


echo $stagiaire['prenom'] . " " . strtoupper($stagiaire['nom']) . ", ";
echo $stagiaire['age'] . " ans, filière " . $stagiaire['filiere'] . "<br>";


$stagiaire['ville'] = 'Casablanca';
$stagiaire['age'] = 22;


echo $stagiaire['email'] ?? "non renseigné";


$stagiaire['telephone'] = null;

var_dump(isset($stagiaire['telephone'])); // false
var_dump(array_key_exists('telephone', $stagiaire)); // true


unset($stagiaire['ville']);

echo "<br>Note PHP : " . $stagiaire['notes']['php'];

$moyenne = array_sum($stagiaire['notes']) / count($stagiaire['notes']);

echo "<br>Moyenne : " . $moyenne;


foreach ($stagiaire['notes'] as $matiere => $note) {
    echo "<br>$matiere : $note/20";
}
?>
