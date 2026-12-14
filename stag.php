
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

var_dump(isset($stagiaire['telephone'])); 
var_dump(array_key_exists('telephone', $stagiaire)); 


unset($stagiaire['ville']);

echo "<br>Note PHP : " . $stagiaire['notes']['php'];

$moyenne = array_sum($stagiaire['notes']) / count($stagiaire['notes']);

echo "<br>Moyenne : " . $moyenne;


foreach ($stagiaire['notes'] as $matiere => $note) {
    echo "<br>$matiere : $note/20";
}



$panier = [
    'Clavier' => 250,
    'Souris' => 90,
    'Ecran' => 1400,
    'Casque' => 320,
];


echo "Total : " . array_sum($panier) . " MAD<br>";
echo "Nombre d'articles : " . count($panier) . "<br>";


$max = max($panier);
$nomMax = array_search($max, $panier);

$min = min($panier);
$nomMin = array_search($min, $panier);

echo "Plus cher : $nomMax = $max MAD<br>";
echo "Moins cher : $nomMin = $min MAD<br>";


$remise = array_map(function($prix) {
    return $prix * 0.9;
}, $panier);

print_r($remise);


$filtre = array_filter($panier, function($prix) {
    return $prix > 200;
});

print_r($filtre);


ksort($panier);
print_r($panier);


asort($panier);
print_r($panier);


arsort($panier);
print_r($panier);


$quantites = [
    'Clavier' => 1,
    'Souris' => 1,
    'Ecran' => 1,
    'Casque' => 1
];

if (!array_key_exists('Webcam', $panier)) {
    $panier['Webcam'] = 180;
    $quantites['Webcam'] = 1;
} else {
    $quantites['Webcam']++;
}


foreach ($panier as $produit => $prix) {
    printf("%-10s %8.2f MAD\n", $produit, $prix);
}
$stagiaires = [
['nom' => 'Alami', 'filiere' => 'Développement', 'notes' => [16, 14, 15]],
['nom' => 'Benani', 'filiere' => 'Infrastructure', 'notes' => [11, 13, 12]],
['nom' => 'Chraibi', 'filiere' => 'Développement', 'notes' => [18, 17, 19]],
['nom' => 'Daoudi', 'filiere' => 'Infrastructure', 'notes' => [9, 10, 8]],
];





foreach ($stagiaires as &$s) {
    $s['moyenne'] = array_sum($s['notes']) / count($s['notes']);
}
unset($s);


$noms = array_column($stagiaires, 'nom');
print_r($noms);

$moyennes = array_column($stagiaires, 'moyenne', 'nom');
print_r($moyennes);


usort($stagiaires, function ($a, $b) {
    return $b['moyenne'] <=> $a['moyenne'];
});

echo "<h3>Classement</h3>";

foreach ($stagiaires as $i => $s) {
    echo ($i + 1) . ". " . $s['nom'] . " (" .
         number_format($s['moyenne'], 2) . ")<br>";
}


$meilleur = $stagiaires[0];

echo "<br>Meilleur stagiaire : " . $meilleur['nom'];

$moyenneGenerale = array_sum(array_column($stagiaires, 'moyenne'))
                  / count($stagiaires);

echo "<br>Moyenne generale : " .
     number_format($moyenneGenerale, 2);


$admis = array_filter($stagiaires, function ($s) {
    return $s['moyenne'] >= 10;
});

echo "<h3>Stagiaires admis</h3>";
print_r($admis);


$parFiliere = [];

foreach ($stagiaires as $s) {
    $filiere = $s['filiere'];

    if (!isset($parFiliere[$filiere])) {
        $parFiliere[$filiere] = [];
    }

    $parFiliere[$filiere][] = $s;
}


foreach ($parFiliere as $filiere => $liste) {

    $effectif = count($liste);

    $moyenneFiliere = array_sum(
        array_column($liste, 'moyenne')
    ) / $effectif;

    echo "<br>Filiere : $filiere";
    echo "<br>Effectif : $effectif";
    echo "<br>Moyenne : " .
         number_format($moyenneFiliere, 2) . "<br>";
}


function mention(float $moyenne): string {

    if ($moyenne < 10) {
        return "Ajourné";
    } elseif ($moyenne < 12) {
        return "Passable";
    } elseif ($moyenne < 14) {
        return "Assez bien";
    } elseif ($moyenne < 16) {
        return "Bien";
    } else {
        return "Très bien";
    }
}


foreach ($stagiaires as &$s) {
    $s['mention'] = mention($s['moyenne']);
}
unset($s);

echo "<h3>Stagiaires avec mention</h3>";
print_r($stagiaires);

?>





<?php

$stock = [
    'P001' => ['designation' => 'Clavier', 'prix' => 250.0, 'quantite' => 12],
    'P002' => ['designation' => 'Souris', 'prix' => 90.0, 'quantite' => 40],
    'P003' => ['designation' => 'Ecran', 'prix' => 1400.0, 'quantite' => 5],
];

// Ajouter un produit
function ajouterProduit(
    array &$stock,
    string $ref,
    string $designation,
    float $prix,
    int $qte
): bool {

    if (array_key_exists($ref, $stock)) {
        return false;
    }

    $stock[$ref] = [
        'designation' => $designation,
        'prix' => $prix,
        'quantite' => $qte
    ];

    return true;
}

// Retirer du stock
function retirerStock(
    array &$stock,
    string $ref,
    int $qte
): bool {

    if (!array_key_exists($ref, $stock)) {
        return false;
    }

    if ($stock[$ref]['quantite'] < $qte) {
        return false;
    }

    $stock[$ref]['quantite'] -= $qte;

    return true;
}

// Valeur totale du stock
function valeurTotale(array $stock): float {

    $total = 0;

    foreach ($stock as $produit) {
        $total += $produit['prix'] * $produit['quantite'];
    }

    return $total;
}

// Produits en rupture ou presque
function produitsEnRupture(
    array $stock,
    int $seuil = 10
): array {

    return array_filter($stock, function ($produit) use ($seuil) {
        return $produit['quantite'] < $seuil;
    });
}

// Afficher le stock
function afficherStock(array $stock): void {

    foreach ($stock as $ref => $produit) {

        printf(
            "%-10s %-15s %8.2f MAD %5d\n",
            $ref,
            $produit['designation'],
            $produit['prix'],
            $produit['quantite']
        );
    }
}

?>

<?php

// Ajouter un produit
var_dump(ajouterProduit($stock, 'P004', 'Webcam', 180.0, 20));

// Tenter d'ajouter un doublon
var_dump(ajouterProduit($stock, 'P001', 'Clavier', 250.0, 5));

// Retirer 3 claviers
var_dump(retirerStock($stock, 'P001', 3));

// Tenter de retirer 100 ecrans
var_dump(retirerStock($stock, 'P003', 100));

// Afficher le stock
echo "<pre>";
afficherStock($stock);
echo "</pre>";

// Valeur totale
echo "Valeur totale : " . valeurTotale($stock) . " MAD<br>";

// Produits en rupture
echo "<h3>Produits en rupture</h3>";
print_r(produitsEnRupture($stock));






echo "Sara ALAMI, 21 ans, filière Développement digital<br>";

echo "Total du panier : " . array_sum($panier) . " MAD (" . count($panier) . " articles)<br>";

$max = max($panier);
$min = min($panier);

echo "Plus cher : " . array_search($max, $panier) . " ($max)";
echo " | Moins cher : " . array_search($min, $panier) . " ($min)<br>";

$remise = array_map(function($prix) {
    return $prix * 0.9;
}, $panier);

echo "Prix après remise : ";

foreach ($remise as $produit => $prix) {
    echo "$produit " . $prix . ", ";
}
$json = json_encode(
    $stagiaires,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE
);

echo $json;

$tab = json_decode($json, true);

print_r($tab);
$phrase = "php javascript php html javascript php";

$mots = str_word_count($phrase, 1);

$occurrences = array_count_values($mots);

arsort($occurrences);

print_r($occurrences);

$top3 = array_slice($occurrences, 0, 3, true);

print_r($top3);


function grouperPar(array $liste, string $cle): array {

    $resultat = [];

    foreach ($liste as $element) {

        $valeur = $element[$cle];

        if (!isset($resultat[$valeur])) {
            $resultat[$valeur] = [];
        }

        $resultat[$valeur][] = $element;
    }

    return $resultat;
}

?>
<table border="1">
<tr>
    <th>Nom</th>
    <th>Filiere</th>
    <th>Moyenne</th>
</tr>

<?php foreach ($stagiaires as $s) { ?>

<tr>
    <td><?= htmlspecialchars($s['nom']) ?></td>
    <td><?= htmlspecialchars($s['filiere']) ?></td>
    <td><?= htmlspecialchars((string)$s['moyenne']) ?></td>
</tr>

<?php } ?>

</table>