<?php

$Etudiant = [
    ["Nom" => "Jean", "Note" => 12, "Mention" => ""],
    ["Nom" => "Pierre", "Note" => 15, "Mention" => ""],
    ["Nom" => "Marie", "Note" => 18, "Mention" => ""],
    ["Nom" => "Léon", "Note" => 10, "Mention" => ""],
    ["Nom" => "Sophie", "Note" => 20, "Mention" => ""]
];

foreach ($Etudiant as $etudiant) {
    echo "Nom : $etudiant[Nom]\n";
    if ($etudiant["Note"] >= 10 && $etudiant["Note"] < 14) {
        echo "Mention : Passable\n";
    } elseif ($etudiant["Note"] >= 14 && $etudiant["Note"] < 16) {
        echo "Mention : Mention Bien\n";
    } elseif ($etudiant["Note"] < 14) {
        echo "Mention : Mention Bien\n";
    } else {
        echo "Mention : Très Bien\n";
    }
    echo "\n";
}

$moyenne = array_sum(array_column($Etudiant, 'Note')) / count($Etudiant);
echo "Moyenne générale de la classe : $moyenne\n";


?>