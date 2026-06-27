<?php 
//tableaux numerique de wallets

  $wallets = [
    0 => ['client' => 'Moussa BA', 'telephone' => '775788482', 'codeSecret' => '1234', 'solde' => 0],
    1 => ['client' => 'Mr WANE', 'telephone' => '785763489', 'codeSecret' => '1010', 'solde' => 3000]
  ];

  $transactions = [
     0 => ['montant'=> +5000, 'indexClient' => 0 ],
     1 => ['montant'=> -2000, 'indexClient' => 1 ],
     2 => ['montant'=> -3000, 'indexClient' => 0 ]
  ];
   
// fonctions d'affichage 

function afficheMenu(): void{ 
    echo "---Menu Distributeur---\n";
    echo "1. Créer Wallet \n";
    echo "2. Faire Dépôt \n";
    echo "3. Faire Retrait \n";
    echo "4. Lister les Transactions \n";
    echo "0. Quitter \n";
    echo "-----------------------\n" ;
}


function afficheListeTransaction(array $transactions ,array $wallets): void{
        
        foreach ($transactions as $index => $transaction) {
            echo "Montant : {$transaction['montant']}\n";
                $indexClient=$transaction['indexClient'];
                $client=$wallets[$indexClient];
            echo "Titulaire : {$client['client']}\n";

        }
}
function afficheMessage($message){
    echo "message : {$message}";
}

// fonction de saisie 
 function saisirWallet(): array {

  $wallet = ['client' => '', 'telephone' => '', 'codeSecret' => '', 'solde' => 0] ;

  $wallet['client'] = readline("entrez le nom du client");
  $wallet['telephone'] =  readline("entrez le numero de telephone");
  $wallet['codeSecret'] = readline("entrez le code secret ");
  $wallet['solde'] = (int) readline("entrez le montant du solde");

  return $wallet;
 }

function lireChoix(): int {
   return $choix = (int) readline("Entrez votre choix : \n");   
}


// fonctions de validation 

 function estVideWallet(array $wallet): bool{
    if ($wallet['client'] == '' ||
        $wallet['telephone'] == '' ||
        $wallet['codeSecret'] == ''){
          return false ;
    }
          return true;
  }
function estPositifSolde(array $wallet): bool{
   if ($wallet['solde'] < 0 ) {
      return false;
   }
   return true;
}

function estUniqueDansSystem(array $wallets,array $wallet): bool{
    foreach($wallets as $index => $element) {
        if ($element['telephone'] == $wallet['telephone'] || 
           $element['codeSecret'] == $wallet['codeSecret'] ){
                  return false;
        }
    }
                  return true;
  }

 function  estValideFormatTelephone( array $wallet): bool {
      if (substr($wallet['telephone'],0,2) != '77' &&
          substr($wallet['telephone'],0,2) != '78' &&
          substr($wallet['telephone'],0,2) != '75' &&
          substr($wallet['telephone'],0,2) != '76' &&
          substr($wallet['telephone'],0,2) != '70' 
      ){
        return false;
      }
      return true;
  }  
  function estValideLongueurTelephone(array $wallet): bool {
       if (strlen($wallet['telephone']) != 9) {
          return false; 
       }
       return true;
  }

   function estValideCodeSecret(array $wallet): bool{
      if (strlen($wallet['codeSecret']) != 4){
        return false;
      }
      return true;
  }

  function creerWallet( array $wallet) : array{
      global $wallets;
     if (estVideWallet($wallet) &&
         estUniqueDansSystem($wallets,$wallet) &&
         estValideFormatTelephone($wallet)&&
         estPositifSolde($wallet)&&
         estValideCodeSecret($wallet)&&
         estValideLongueurTelephone($wallet)

      ){
         return  $wallet;
      }
      return [];
  }

function ajouterWallet(){
    global $wallets;
    $wallet = saisirWallet();
    $newWallet = creerWallet($wallet);
    if (!empty($newWallet) ) {
        $wallets [] = $newWallet;
        afficheMessage("ajout du wallet réussie \n");
    }
    
}

// faire un depot

// fonctions de saisie

function saisirTelephone(): string {
    return readline("Entrez le numero de telephone : ");
}

function saisirMontant(): int {
    return (int) readline("Entrez le montant : ");
}

// fonctions de validation

function existTelephone(string $telephone): int {
    global $wallets;

    foreach ($wallets as $index => $wallet) {
        if ($wallet['telephone'] == $telephone) {
            return $index;
        }
    }

    return -1;
}

function montantPositif(int $montant): bool {
    if ($montant <= 0) {
        return false;
    }
    return true;
}

// fonction qui ajoute le montant au solde

function ajouterMontantAuSolde(int $index, int $montant): void {
    global $wallets;

    $wallets[$index]['solde'] += $montant;
}

// fonction qui enregistre une transaction 

function enregistrerUneTransaction(int $index, int $montant): void {
    global $transactions;
    $depot = ['montant' => $montant,'indexClient' => $index];

    $transactions[] = $depot;
}

// fonction principale du depot

function faireUnDepot(): void {

    global $transactions;

    $telephone = saisirTelephone();

    $index = existTelephone($telephone);

    if ($index == -1) {
        afficheMessage("Telephone introuvable\n");
        return;
    }

    $montant = saisirMontant();

    if (!montantPositif($montant)) {
        afficheMessage("Montant invalide\n");
        return;
    }

    ajouterMontantAuSolde($index, $montant);

    enregistrerUneTransaction($index,$montant);

    afficheMessage("Depot réussie \n");
}

// fonction pour calculer les fraies 
function calculFrais( float $montant): float {
    $frais  = 0.01 * $montant; 
    if ($frais >= 5000) {
        return 5000;
    }
    return $frais;
}
// fonction pour verifier si on peut debiter ou pas 
 function estDebitableSolde(int $index, float $montant, float $frais): bool {
       global $wallets ;
       if ($wallets[$index]['solde'] >= $montant + $frais ) {
           return true;
       }
       return false;
 }
 // mise a jour du solde apres debit 
 function miseAjourSolde(int $index, float $montant, float $frais ): void {
    global $wallets;
    $wallets[$index]['solde']-= ($montant + $frais);
 }
 // fonction metier pour faire retrait 
  function faireUnRetrait(): void {
      global $transactions;

    $telephone = saisirTelephone();

    $index = existTelephone($telephone);

    if ($index == -1) {
        afficheMessage("Telephone introuvable\n");
        return;
    }
    $montant = saisirMontant();

    if (!montantPositif($montant)) {
        afficheMessage("Montant invalide\n");
        return;
    }
    $frais = calculFrais($montant);

    if (!estDebitableSolde($index,$montant,$frais)) {
       afficheMessage("solde insuffisante");
       return ;
    }
    miseAjourSolde($index, $montant,$frais);
    $montantNegatif = $montant * -1;
    enregistrerUneTransaction($index,$montantNegatif);
    afficheMessage("retrait réussie");
  }





 do { 
   
   afficheMenu();
   $choix =  lireChoix();

  switch ($choix) {
    case 1:
        ajouterWallet();
        break;
    case 2:
       faireUnDepot();
        break;
    case 3:
        faireUnRetrait();
        break;
    case 4:
        afficheListeTransaction($transactions , $wallets);
        break;
    case 0:
        break;
    default:
        echo "Choix invalide \n";
        break;
}
} while($choix != 0)


?>