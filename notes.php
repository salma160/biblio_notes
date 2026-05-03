<?php 
    function calculerMoyenne($notes){
        return count($notes)!=0?round(array_sum($notes)/count($notes),2):0;
    }
    
    function determinerMention($moyenne){
        switch(true){
            case $moyenne>=16: 
                return "Très bien";
            case $moyenne>=14: 
                return "Bien";
            case $moyenne>=12: 
                return "Assez bien";
            case $moyenne>=10: 
                return "Passable";
            default: 
                return "Insuffisant";
        }
    }

    function estAdmis($moyenne,$seuil){
        return $moyenne>=$seuil?TRUE:FALSE;
    }

    function formaterNomComplet($prenom,$nom){
        return ucfirst(strtolower($prenom))." ".strtoupper($nom);
    }

    function genererReleve($etudiant, $matieres, $seuil) {
    $grade = "";
    $resultat = ""; // Correction orthographe

    // Le ZIP / DÉZIP
    foreach (array_map(null, $etudiant["notes"], $matieres) as [$note, $matiere]) {
        $grade .=  $matiere . " : " . $note."<br>" ;
    }

    $moy = calculerMoyenne($etudiant["notes"]);
    $mention = determinerMention($moy);

    // Test d'admission
    if (estAdmis($moy, $seuil) === true) {
        $resultat = "ADMIS";
    } else {
        $resultat = "NON ADMIS";
    }

    return "Relevé de notes -- " . formaterNomComplet($etudiant["prenom"], $etudiant["nom"]) . "<br>" .
           "=======================================" . $grade . "<br>" .
           "---------------------------------------" . "<br>" .
           "Moyenne : " . $moy . "/20" . "<br>" .
           "Mention : " . $mention . "<br>" .
           "RESULTAT : " . $resultat;
}

function calculerStatiquesPromotion($etudiants,$seuil){
    $tab_moyenne[];

    foreach($etudiants as [$prenom,$nom,$notes]){
        $tab_moyenne[formaterNomComplet($prenom,$nom)]= calculerMoyenne($notes);
    }

    $moyenne_promo=calculerMoyenne($tab_moyenne);
    $meilleur=max($tab_moyenne);
    $moins_bon=min($tab_moyenne);

    foreach($tab_moyenne as $k=>$v){
        if($meilleur==$v){
            $meilleur=$k;
        }
        if($moins_bon==$v){
            $moins_bon=$k
        }
    }
    $nb_admis=count(array_filter($tab_moyenne,'estAdmis'));
    $nb_ajournes=count(array_filter($tab_moyenne,function($Moyenne){//fct anonyme,==lamba en python
                return estAdmis($Moyenne)==false;
    }));

    $taux_reussite=round((count($nb_admis)*100)/count($etudiants),1);

    return array(
        'moyenne_promo'=>$moyenne_promo,
        'meilleur'=>$meilleur,
        'moins_bon'=>$moins_bon,
        'nb_admis'=>$nb_admis,
        'nb_ajournes'=>$nb_ajournes,
        'taux_reussite'=>$taux_reussite,
    );

    

}
?>