<?php
/*********************************************************************************************************/
/*																										 */
/*											Fonctions Globales											 */
/*																										 */
/*********************************************************************************************************/

// dirname renvoie le chemin parent d'un chemin représentant un fichier ou un dossier (ici connexion.php).
include dirname(__FILE__).'/../connexion.php';

// la fonction reçoit en paramètre le fichier XML téléchargé sous upload
function traitementFichierXML($fichier, $ID_org)
{
	/*
	 * Parcours du fichier xml pour chargement dans la BD
	 */

	// la ligne suivante instancie un objet DomDocument
	$dom = new DomDocument;
	// permet de charger le contenu de $fichier dans l'objet $dom
	$dom->load($fichier);

	/*
	 * Traitement de l'entête du transfert
	 */
	// Cherche tous les éléments qui ont le nom de la balise locale donné (ici SIS, DateMutation, Info)
	$SIS			= $dom->getElementsByTagName('SIS')->item(0)->nodeValue; // FK_ID_org_dem (tb_demande)
	$DateMutation	= $dom->getElementsByTagName('DateMutation')->item(0)->nodeValue; // date_activation_dem (tb_demande)
	$Info			= $dom->getElementsByTagName('Info')->item(0)->nodeValue; // remarque_dem (tb_demande)
	echo "<hr />";
	echo "Nom SIS  : $SIS<br />";
	echo "Mutation : $DateMutation<br />";
	
	// selectionne l'ID de l'organisation qui envoie la demande
	// IMPORTANT la liste des organisations de GestSIS et de GestionRTA-Jura doit être identique !
	/* 
	$selectID_org = mysql_query("SELECT ID_org FROM tb_organisation WHERE nom_org = '$SIS'");
	
	while ($row  =  mysql_fetch_array($selectID_org, MYSQL_BOTH)) {
		$ID_org = $row[0];
	}
	*/
	// Variable permettant de récupérer la date et l'heure
	$maintenant=date("Y-m-d H:i:s",time());

	$SIS            = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $SIS); // Protège les caractères spéciaux d'une chaîne pour l'utiliser dans une requête SQL, en prenant en compte le jeu de caractères courant de la connexion
	$Info           = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $Info);

	// echo "SIS: $SIS<br />";
	// echo "Info: $Info<br />";
	/*
	 * Création et envoie de la requete pour créer une nouvelle demande / statut_dem = toujours 'envoyé le' et FK_ID_genre_dem = toujours 1 car demande de modifications
	 */
	 
	$insertDemande = "INSERT INTO tb_demande (date_activation_dem, date_envoi_dem, statut_dem, remarque_dem, FK_ID_genre_dem, FK_ID_org_dem) 
		VALUES(STR_TO_DATE('$DateMutation', '%d.%m.%Y'), '$maintenant', 2, '$Info', '1', '$ID_org')";

	// mysql_query($insertDemande);
	$result = mysqli_query($GLOBALS["___mysqli_ston"], $insertDemande);
	if(!$result) 
	{
		echo "Impossible de cr&eacute;er la demande<br /><hr />";
		echo mysqli_error($GLOBALS["___mysqli_ston"]);
		exit;		
	}
	/*
	 * Récupération de l'ID du transfert ajouté (ID de la nouvelle demande)
	 */
	$TRS_ID = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res);
	//echo "TRS_ID : $TRS_ID<br />";

	/*
	 * Traitement des sapeurs (balise <sapeur> doc XML)
	 */
	$listeSapeur = $dom->getElementsByTagName('Sapeur');
	foreach($listeSapeur as $Sapeur){
		/*
		 * Assignation des variables d'un sapeur
		 */
		$Mutation	= $Sapeur->getElementsByTagName('Mutation')->item(0)->nodeValue	 ; // motif_dem_sap 1 = A = Ajouter, 2 = M = Modifier, 3 = S = Supprimer (tb_sapeur_concerne)
		$Nom		= $Sapeur->getElementsByTagName('Nom')->item(0)->nodeValue		 ; // nom_sap (tb_sapeur_concerne)
		$Prenom	    = $Sapeur->getElementsByTagName('Prenom')->item(0)->nodeValue	 ; // prenom_sap (tb_sapeur_concerne)
		$Suffixe	= $Sapeur->getElementsByTagName('Suffixe')->item(0)->nodeValue	 ; 
		$TelNatel	= $Sapeur->getElementsByTagName('TelNatel')->item(0)->nodeValue	 ; // type_moyen = 'Mobile', numero_moyen, FK_ID_sap_moyen (tb_moyen_alarme)
		$TelPriv	= $Sapeur->getElementsByTagName('TelPriv')->item(0)->nodeValue	 ; // type_moyen = 'Tél. privé', numero_moyen, FK_ID_sap_moyen (tb_moyen_alarme)
		$TelProf	= $Sapeur->getElementsByTagName('TelProf')->item(0)->nodeValue	 ; // type_moyen = 'Tél. prof.', numero_moyen, FK_ID_sap_moyen (tb_moyen_alarme)
		$Fonction	= $Sapeur->getElementsByTagName('Fonction')->item(0)->nodeValue	 ; // FK_ID_fonction_sap (tb_sapeur_concerne)
		$Date		= $Sapeur->getElementsByTagName('Date')->item(0)->nodeValue		 ; // datenaissance_sap (tb_sapeur_concerne)
		$Adresse	= $Sapeur->getElementsByTagName('Adresse')->item(0)->nodeValue	 ; // adresse_sap (tb_sapeur_concerne)
		$Localite	= $Sapeur->getElementsByTagName('Localite')->item(0)->nodeValue	 ; // FK_ID_loc_sap (tb_sapeur_concerne)
		
		// selectionne l'ID de la localité
		// IMPORTANT la liste des localités de GestSIS et de GestionRTA-Jura doit être identique !
		$selectID_localite = "SELECT ID_loc FROM tb_localite WHERE nom_loc = '$Localite'";
		$resultatselectID_localite = mysqli_query($GLOBALS["___mysqli_ston"], $selectID_localite);
		$LigneLocalite = mysqli_fetch_array($resultatselectID_localite);
		$ID_localite = $LigneLocalite[0];
		
		// selectionne l'ID de la fonction
		// IMPORTANT la liste des fonctions de GestSIS et de GestionRTA-Jura doit être identique !
		$selectID_fonction = "SELECT ID_fonction FROM tb_fonction WHERE nom_fonction = '$Fonction'";
		$resultatselectID_fonction = mysqli_query($GLOBALS["___mysqli_ston"], $selectID_fonction);
		$LigneFonction = mysqli_fetch_array($resultatselectID_fonction);
		$ID_fonction = $LigneFonction[0];
		/*
		 * Création et envoie de la requête
		 */
		$Nom      = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $Nom);
		$Prenom   = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $Prenom);
		$Suffixe  = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $Suffixe);
		$TelNatel = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $TelNatel);
		$TelPriv  = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $TelPriv);
		$TelProf  = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $TelProf);
		$ID_fonction = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $ID_fonction);
		$Adresse = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $Adresse);
		$ID_localite = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $ID_localite);

		// boucles qui changent le code pour le motif de la demande 1 = A = Ajouter, 2 = M = Modifier, 3 = S = Supprimer 
		if($Mutation == 1)
			{
				$motif_dem_sap = 'A';
			}
			
		if($Mutation == 2)
			{
				$motif_dem_sap = 'M';
			}
			
		if($Mutation == 3)
			{
				$motif_dem_sap = 'S';
			}
			
		// insertion dans la table sapeur_concerne
		$insertSapeur_concerne = 
			"INSERT INTO tb_sapeur_concerne (nom_sap, prenom_sap, datenaissance_sap, motif_dem_sap, adresse_sap, FK_ID_dem_sap, FK_ID_loc_sap, FK_ID_fonction_sap)
			VALUES ('$Nom', '$Prenom', STR_TO_DATE('$Date', '%d.%m.%Y'), '$motif_dem_sap', '$Adresse', '$TRS_ID', '$ID_localite', '$ID_fonction')" ;
		mysqli_query($GLOBALS["___mysqli_ston"], $insertSapeur_concerne);
		//echo $insertSapeur_concerne;
		
		//Récupération de l'ID du nouveau sapeur
		$SAP_ID = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res);
		// echo "Le nouvel enregistrement a l'id $SAP_ID<br /><br />";
		
		// insertion dans la table moyen_alarme des différents numeros mobile, tél. privé et tél. prof.
		if($TelNatel != "")
		{
			$insertMoyen_mobile = 
				"INSERT INTO tb_moyen_alarme (type_moyen, numero_moyen, FK_ID_sap_moyen)
				VALUES ('Mobile', '$TelNatel', '$SAP_ID')" ;
			mysqli_query($GLOBALS["___mysqli_ston"], $insertMoyen_mobile);
		}
		
		if($TelPriv != "")
		{
			$insertMoyen_prive = 
				"INSERT INTO tb_moyen_alarme (type_moyen, numero_moyen, FK_ID_sap_moyen)
				VALUES ('Privé', '$TelPriv', '$SAP_ID')" ;
			mysqli_query($GLOBALS["___mysqli_ston"], $insertMoyen_prive);	
		}
		
		if($TelProf != "")
		{		
			$insertMoyen_pof = 
				"INSERT INTO tb_moyen_alarme (type_moyen, numero_moyen, FK_ID_sap_moyen)
				VALUES ('Prof.', '$TelProf', '$SAP_ID')" ;
			mysqli_query($GLOBALS["___mysqli_ston"], $insertMoyen_pof);	
		}
		/*
		 * Traitement des groupes du sapeur (balise <groupe> doc XML)
		 */
		$listeGroupe = $Sapeur->getElementsByTagName('Groupe');
		foreach($listeGroupe as $Groupe)
		{
			/*
			 * Assignation des informations d'un groupe
			 */			 
			$GrpNo	= $Groupe->getAttribute("No");
			$GrpNom	= $Groupe->firstChild->nodeValue;
			$GrpNom = mysqli_real_escape_string($GLOBALS["___mysqli_ston"], $GrpNom);
			
			// nom groupe dans BD = no+nom
			$nom_groupe = $GrpNo." ".$GrpNom;
			
			// selectionne l'ID du groupe
			// IMPORTANT la liste des groupes de GestSIS et de GestionRTA-Jura doit être identique !
			//$selectID_groupe = "SELECT ID_groupe FROM tb_groupe WHERE nom_groupe = '$nom_groupe'";
			//$selectID_groupe = "SELECT ID_groupe FROM tb_groupe WHERE nom_groupe like '$GrpNo%'";
			$selectID_groupe = "SELECT tb_groupe.ID_groupe FROM 
								(tb_posseder INNER JOIN tb_groupe tb_groupe ON (tb_posseder.FK_ID_groupe_posseder = tb_groupe.ID_groupe)) 
								INNER JOIN tb_organisation tb_organisation ON (tb_posseder.FK_ID_org_posseder = tb_organisation.ID_org)
								WHERE (tb_organisation.ID_org = $ID_org) AND (tb_groupe.nom_groupe LIKE '$GrpNo%')";
			$resultatselectID_groupe = mysqli_query($GLOBALS["___mysqli_ston"], $selectID_groupe);
			$LigneGroupe = mysqli_fetch_array($resultatselectID_groupe);
			$ID_groupe = $LigneGroupe[0];
			/*
			 * Création et envoie de la requête
			 */
			$insertGroupe = 
				"INSERT INTO tb_assigner (FK_ID_sp_assigner, FK_ID_groupe_assigner) 
				VALUES ('$SAP_ID', '$ID_groupe')" ;
			mysqli_query($GLOBALS["___mysqli_ston"], $insertGroupe);
		}		
	}
	/*
	 * Fermeture de la connexion
	 */
	$result = ((is_null($___mysqli_res = mysqli_close($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res);
	if(!$result) 
	{
		echo "Attention : Erreur innatendue lors du traitement  !<br /><hr />";
		echo mysqli_error($GLOBALS["___mysqli_ston"]);
		echo "<hr />";
		echo "<font color=\"#ff0000\">[TRS]KO</font><br />";
		exit;		
	}
	else
	{
		echo "Traitement termin&eacute; <br />";
		echo "<hr />";
  	echo "<font color=\"#00ff00\">[TRS]OK</font><br />";
	}
}
?>