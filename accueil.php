 <!DOCTYPE html>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_accueil.css" rel="stylesheet" />		
	</head>	
	<body>
		<?php
		session_start();
		include "connexion.php";			
		if(isset($_SESSION["login"]))
		{
				$requeteInterface = 
					"SELECT categorie_acces, nom_acces, prenom_acces, FK_ID_org_acces 
					FROM tb_acces 
					WHERE utilisateur_acces = '".$_SESSION["login"]."'";
				$resultatSelectRequeteInterface = mysqli_query($GLOBALS["___mysqli_ston"], $requeteInterface);
				$lineSelectRequeteInterface = mysqli_fetch_array($resultatSelectRequeteInterface);
				$categorie_acces = $lineSelectRequeteInterface ['categorie_acces'];
				$nom_acces = $lineSelectRequeteInterface ['nom_acces'];
				$prenom_acces = $lineSelectRequeteInterface ['prenom_acces'];
				$ID_org = $lineSelectRequeteInterface ['FK_ID_org_acces'];
				
				// echo "$nom_acces $prenom_acces $ID_org"; ok testé !
				
				// Création d'une variable de session pour récupérer l'ID de l'organisation qui est connectée et l'utiliser sur d'autre page			
				$_SESSION["ID_org"] = $ID_org;
				$_SESSION["nom_acces"] = $nom_acces;
				$_SESSION["prenom_acces"] = $prenom_acces;
				
				// si la catégorie d'accès est responsable SIS l'interface correspondante s'affiche sinon c'est l'interface bureau RTA qui s'affiche
				if ($categorie_acces == 'Responsable SIS')
				{
					// INTERFACE SIS
					
					// Action 'accueil.php?envoyer' depuis la page accueil.php	// testée OK !	
					if (isset ($_GET["envoyer"]))
					{
						$ID_dem_envoyer = $_POST['ID_dem_envoyer'];						
						// Variable permettant de récupérer la date et l'heure
						$maintenant=date("Y-m-d H:i:s",time());
						// echo "Nous sommes le $maintenant"; // testé OK !
						
						// echo "id de la demande à envoyer = $ID_dem_envoyer"; // testée OK !
						
						// requête qui modifie le statut de la demande en "envoyée le"
						$updateDemande = mysqli_query($GLOBALS["___mysqli_ston"], 
							"UPDATE tb_demande 
							SET date_envoi_dem = '$maintenant', statut_dem = '2' 
							WHERE ID_dem = $ID_dem_envoyer"); 
						mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
					}
		
					// Action 'accueil.php?supprimer' depuis la page accueil.php	// testée OK !	
					if (isset ($_GET["supprimer"]))
					{
						$ID_dem_supprimer = $_POST['ID_dem_supprimer'];
						
						// echo "id de la demande à supprimer = $ID_dem_supprimer"; // testée OK !

						// requête qui supprime la demande sélectionnée
						$deleteDemande = 
							"DELETE FROM tb_demande 
							WHERE ID_dem = $ID_dem_supprimer";
						mysqli_query($GLOBALS["___mysqli_ston"], $deleteDemande);
						mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
					}	
		?>
		
		<div id="bloc_page">
		<?php include("entete.php"); ?>	
			
			<!--création menu horizontal déroulant-->			
			<ul id="menu">
					 
					<li>
							<a href="#">Annoncer des modifications</a>
							<ul>
									
									<li><a href="ajouter_sap.php">Ajout ressource</a></li> 							
									<li><a href="modifier_sap.php">Modification ressource</a></li> 	
									<li><a href="supprimer_sap.php">Suppression ressource</a></li> 	
									<!--<li><a href="changer_groupe.php">Changement groupe</a></li>
									<li><a href="changer_dispositif.php">Changement dispositif</a></li>-->
							</ul>
					</li>
					
					<li>
							<a href="autre_demande.php">Envoyer une autre demande</a>
					</li>
					
					<li>
							<a href="#">Consulter</a>
							<ul>
									<li><a href="fichier/consulter.php">Fichiers Organisation</a></li>
									<li><a href="fichier/consulter_detection.php">Détection incendie</a></li>
									<li><a href="pdf/PlanificationEssaisMensuels.pdf"target="_blank">Planification Essais mensuels</a></li>
									<li><a href="pdf/ListeCommandants.xlsx"target="_blank">Liste des commandants SIS</a></li>
									<li><a href="statistiques.php">Statistiques</a></li>
									<li>
											<a href="#">Procédures</a>
											<ul>
													<li><a href="pdf/Annonce_exercice.pdf" target="_blank">Annonce d'exercice</a></li>
													<li><a href="pdf/Procedure_quittance_SAGA.pdf" target="_blank">En cas d'alarme</a></li>
													<li><a href="pdf/Consigne_B_modele.pdf" target="_blank">Consigne ECA</a></li>
													<li><a href="pdf/EtatRegroupementSIS.pdf" target="_blank">Regroupement SIS</a></li>
                          <li><a href="pdf/InspecteursArrondissement.pdf" target="_blank">Inspecteurs arrondissement</a></li>
                          <li><a href="pdf/ArrondissementsRamonage.pdf" target="_blank">Ramoneurs</a></li>
                          <li><a href="pdf/STEPCommunesSIS.pdf" target="_blank">STEP Communes SIS</a></li>
											</ul>
									</li>
							</ul>
					</li>
					 
					<li>
							<a href="#">Mon compte</a>
							<ul>
									<li><a href="profil.php">Profil</a></li>
									<li><a href="pdf/CGUGestionRTAJura.pdf" target="_blank">CGU</a></li>
									<li><a href="pdf/ManuelUtilisateur_interfaceSIS.pdf" target="_blank">Manuel utilisateur</a></li>
									<li><a href="deconnexion.php">Déconnexion</a></li>
							</ul>
					</li>
					 
					<li>
							<a href="liens.php">Contact & Liens</a>
					</li>
					 
			</ul><!--FIN de menu-->
			
			<!--création zone section-->
			<section>
				<?php
					
					// requête qui sélectionne la demande de modification "pas envoyée" si elle existe
					$selectDemandemodification_pasenvoyee = 
						"SELECT ID_dem
						FROM tb_demande 
						WHERE statut_dem = '1' 
						AND FK_ID_genre_dem = '1'
						AND FK_ID_org_dem = '". $_SESSION["ID_org"]."'";
					$resultatselectDemandemodification_pasenvoyee = mysqli_query($GLOBALS["___mysqli_ston"], $selectDemandemodification_pasenvoyee);
					$lineselectDemandemodification_pasenvoyee = mysqli_fetch_array($resultatselectDemandemodification_pasenvoyee);
					$ID_dem_pasenvoyee = $lineselectDemandemodification_pasenvoyee ['ID_dem'];
					
					// Création d'une variable de session pour récupérer l'ID de la demande de modifications "pas envoyée" et l'utiliser sur d'autre page			
					$_SESSION["ID_dem_pasenvoyee"] = $ID_dem_pasenvoyee;
					// echo $_SESSION["ID_dem_pasenvoyee"]; // testé ok !
					
					// requête qui sélectionne les demandes qui n'ont pas le statut "traitée le" et qui correspondent à l'organisation connectée : testé OK !
					$selectDemandesencours = 
						"SELECT ID_dem, date_dem, date_envoi_dem, nom_genre, statut_dem 
						FROM tb_demande, tb_genre_demande 
						WHERE FK_ID_genre_dem = ID_genre
						AND FK_ID_org_dem = '$ID_org'
						AND statut_dem NOT LIKE '4' 
						ORDER BY date_dem DESC";
					$resultatSelectDemandesencours = mysqli_query($GLOBALS["___mysqli_ston"], $selectDemandesencours);
					
					echo "<br><br><br><br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=6 bgcolor='#585858' style=color:white height=40><b>&nbsp;Mes demandes en cours</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date</th>";
					echo "<th>Objet</th>";
					echo "<th colspan=4>Traitement</th>";
					echo "</tr>";
					
					while ($lineSelectdemandesencours = mysqli_fetch_array($resultatSelectDemandesencours))
					{
						$ID_dem = $lineSelectdemandesencours ['ID_dem'];
						
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectdemandesencours['date_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						$tab=explode("-",$lineSelectdemandesencours['date_envoi_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						$nom_genre = $lineSelectdemandesencours ['nom_genre'];
						$statut_dem = $lineSelectdemandesencours ['statut_dem'];					
						
						// boucle if qui affiche 3 boutons (visualiser, envoyer, supprimer) pour les demandes "pas envoyée" et 1 bouton (visualiser) pour les autres demandes
						if ("$statut_dem" == '1')
						{
							echo "<tr>";
							echo "<td><font color='red'>$date_dem</font></td>";
							echo "<td><font color='red'>$nom_genre</font></td>";
							echo "<td><font color='red'>Pas envoyée</font>";
							echo "<form method='POST' action='recapitulatif.php'>";
							echo "<td><input type='submit' value='visualiser'></td>";
							echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
							echo "</form>";
							echo "<form method='POST' action='accueil.php?envoyer'>";
							echo "<td><input type='submit' value='envoyer'></td>";
							echo "<input type='hidden' name='ID_dem_envoyer' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à envoyer
							echo "</form>";
							echo "<form method='POST' action='accueil.php?supprimer'>";
							echo "<td><input type='submit' value='supprimer'></td>";
							echo "<input type='hidden' name='ID_dem_supprimer' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à supprimer
							echo "</form>";
							echo "</td>";
						}	
						else
						{
							if ("$statut_dem" == '2')
							{
							echo "<tr>";
							echo "<td>$date_dem</td>";
							echo "<td>$nom_genre</td>";
							echo "<td>Envoyée le $date_envoi_dem";
							
								if ("$nom_genre" == 'Demande de modifications')
								{
									echo "<form method='POST' action='recapitulatif_envoye.php'>";
									echo "<td Colspan=3><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
								}
								else
								{
									echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
									echo "<td Colspan=3><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
								}
							}
							else 
							{
								if ("$nom_genre" == 'Demande de modifications')
								{
									echo "<tr>";
									echo "<td>$date_envoi_dem</td>";
									echo "<td>$nom_genre</td>";
									echo "<td>Traitement en cours";
									echo "<form method='POST' action='recapitulatif_envoye.php'>";
									echo "<td Colspan=3><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
								}
								else
								{
									echo "<tr>";
									echo "<td>$date_dem</td>";
									echo "<td>$nom_genre</td>";
									echo "<td>Traitement en cours";
									echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
									echo "<td td Colspan=3><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
								}
							}
						}
						echo "</tr>";
					}
					
					echo "</table>";
					
					// requête qui selectionne les demandes qui ont le statut "traitée le" et correspondent à l'organisation connectée
					$selectDemandesterminees = 
						"SELECT ID_dem, date_envoi_dem, date_liquidation_dem, nom_genre, statut_dem 
						FROM tb_demande, tb_genre_demande 
						WHERE FK_ID_genre_dem = ID_genre
						AND FK_ID_org_dem = '$ID_org'
						AND statut_dem = '4' 
						ORDER BY date_dem DESC";
					$resultatSelectDemandesterminees = mysqli_query($GLOBALS["___mysqli_ston"], $selectDemandesterminees);
					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=5 bgcolor='#585858' style=color:white height=40><b>&nbsp;Mes demandes terminées</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date envoi</th>";
					echo "<th>Objet</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";
					
					while ($lineSelectdemandesterminees = mysqli_fetch_array($resultatSelectDemandesterminees))
					{
						$ID_dem = $lineSelectdemandesterminees ['ID_dem'];
						
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectdemandesterminees['date_envoi_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						$tab=explode("-",$lineSelectdemandesterminees['date_liquidation_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_liquidation_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];	
						
						$nom_genre = $lineSelectdemandesterminees ['nom_genre'];
						$statut_dem = $lineSelectdemandesterminees ['statut_dem'];
						
						echo "<tr>";
						echo "<td>$date_envoi_dem</td>";
						echo "<td>$nom_genre</td>";
						echo "<td>Traitée le $date_liquidation_dem";
						
						if ("$nom_genre" == 'Demande de modifications')
						{
							echo "<form method='POST' action='recapitulatif_envoye.php'>";
							echo "<td><input type='submit' value='visualiser'></td>";
							echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
							echo "</form>";
							echo "</td>";
							echo "</tr>";
						}
						else
						{
							echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
							echo "<td td Colspan=3><input type='submit' value='visualiser'></td>";
							echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
							echo "</form>";
							echo "</td>";
							echo "</tr>";
						}
					}
					
					echo "</table>";			
				?>
			</section><!--FIN de section-->
		</div>
		
		<?php
				}
				//FIN INTERFACE SIS
				
				else
				{
					//INTERFACE BUREAU RTA
				
					// Action 'accueil.php?traiter' depuis la page accueil.php	// testée OK !	
					if (isset ($_GET["traiter"]))
					{
						$ID_dem_traiter = $_POST['ID_dem_traiter'];
						// Variable permettant de récupérer la date et l'heure
						$maintenant=date("Y-m-d H:i:s",time());
						// echo "Nous sommes le $maintenant"; // testé OK !
						// echo "demande est : $ID_dem_traiter"; // testé OK !
						
						$updateDemande = mysqli_query($GLOBALS["___mysqli_ston"], 
							"UPDATE tb_demande 
							SET date_traitement_dem='$maintenant', statut_dem='3' 
							WHERE ID_dem=" . $ID_dem_traiter);
						mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');	
					}
					
					// Action 'accueil.php?liquider' depuis la page accueil.php
					if (isset ($_GET["liquider"]))
					{
						$ID_dem_liquider = $_POST['ID_dem_liquider'];
						// Variable permettant de récupérer la date et l'heure
						$maintenant=date("Y-m-d H:i:s",time());
						// echo "Nous sommes le $maintenant"; // testé OK !
						// echo "demande est : $ID_dem_liquider"; // testé OK !
						
						$updateDemande = mysqli_query($GLOBALS["___mysqli_ston"], 
							"UPDATE tb_demande 
							SET date_liquidation_dem='$maintenant', statut_dem='4' 
							WHERE ID_dem=" . $ID_dem_liquider);
						mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
					}
		
		?>
		
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création menu horizontal déroulant-->			
			<ul id="menu">
					 
					<li>
							<a href="#">Gestion Base de données</a>
							<ul>
									<li><a href="gestion_droits.php">Droits d'accès</a></li>
									<li><a href="gestion_organisations.php">Organisations</a></li>
									<li><a href="gestion_tables.php">Tables</a></li>
							</ul>
					</li>
					
					<li>
							<a href="statistiques.php">Statistiques</a>
					</li>
					
					<li>
							<a href="#">Gestion des fichiers</a>
							<ul>
									<li><a href="fichier/fichier.php">Télécharger fichiers</a></li>
									<li><a href="fichier/consulter_bureauRTA.php">Fichiers Organisation</a></li>
									<li><a href="pdf/PlanificationEssaisMensuels.pdf"target="_blank">Planification Essais mensuels</a></li>
									<li><a href="pdf/ListeCommandants.xlsx"target="_blank">Liste des commandants SIS</a></li>
									<li>
											<a href="#">Procédures</a>
											<ul>
													<li><a href="pdf/Annonce_exercice.pdf" target="_blank">Annonce d'exercice</a></li>
													<li><a href="pdf/Procedure_quittance_SAGA.pdf" target="_blank">En cas d'alarme</a></li>
													<li><a href="pdf/Consigne_B_modele.pdf" target="_blank">Consigne ECA</a></li>
													<li><a href="pdf/EtatRegroupementSIS.pdf" target="_blank">Regroupement SIS</a></li>
                          <li><a href="pdf/InspecteursArrondissement.pdf" target="_blank">Inspecteurs arrondissement</a></li>
                          <li><a href="pdf/ArrondissementsRamonage.pdf" target="_blank">Ramoneurs</a></li>
                          <li><a href="pdf/STEPCommunesSIS.pdf" target="_blank">STEP Communes SIS</a></li>
											</ul>
									</li>
							</ul>
					</li>
					 
					<li>
							<a href="#">Mon compte</a>
							<ul>
									<li><a href="profil.php">Profil</a></li>
									<li><a href="pdf/CGUGestionRTAJura.pdf" target="_blank">CGU</a></li>
									<li><a href="pdf/ManuelUtilisateur_interfaceSIS.pdf" target="_blank">Manuel utilisateur</a></li>
									<li><a href="deconnexion.php">Déconnexion</a></li>
							</ul>
					</li>
					 
					<li>
							<a href="liens.php">Contact & Liens</a>
					</li>
					 
			</ul><!--FIN de menu-->
			
			<!--création zone section-->
			<section>
				<?php
					
					// requête qui sélectionne les demandes qui n'ont ni le statut 'Traitée le' ni le statut 'Pas envoyée'
					$selectDemandesencours_RTA = 
						"SELECT ID_dem, date_envoi_dem, nom_genre, statut_dem, ID_org, nom_org 
						FROM tb_demande, tb_genre_demande, tb_organisation 
						WHERE FK_ID_genre_dem = ID_genre 
						AND FK_ID_org_dem = ID_org 
						AND statut_dem NOT LIKE '4' 
						AND statut_dem NOT LIKE '1' 
						ORDER BY date_dem DESC";
					$resultatSelectDemandesencours_RTA = mysqli_query($GLOBALS["___mysqli_ston"], $selectDemandesencours_RTA);
					
					echo "<br><br><br><br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=6 bgcolor='#585858' style=color:white height=40><b>&nbsp;Mes demandes en cours</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date envoi</th>";
					echo "<th>Objet</th>";
					echo "<th colspan=4>Traitement</th>";
					echo "</tr>";
					
					while ($lineSelectdemandesencours_RTA = mysqli_fetch_array($resultatSelectDemandesencours_RTA))
					{
						$ID_dem = $lineSelectdemandesencours_RTA ['ID_dem'];

						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectdemandesencours_RTA['date_envoi_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						$nom_genre = $lineSelectdemandesencours_RTA ['nom_genre'];
						$statut_dem = $lineSelectdemandesencours_RTA ['statut_dem'];
						$ID_org = $lineSelectdemandesencours_RTA ['ID_org'];
						$nom_org = $lineSelectdemandesencours_RTA ['nom_org'];
						
						// boucle if qui affiche 2 boutons (traiter, visualiser) pour les demandes "envoyée le" et 2 boutons (liquider, visualiser) pour les autres demandes
						if ("$statut_dem" == '2')
						{
							echo "<tr>";
							echo "<td><font color='red'>$date_envoi_dem</font></td>";
							echo "<td><font color='red'>$nom_genre $nom_org</font></td>";
							
							if ("$nom_genre" == 'Demande de modifications')
								{
									echo "<form method='POST' action='accueil.php?traiter'>";
									echo "<td colspan=2 align='right'><input type='submit' value='traiter'></td>";
									echo "<input type='hidden' name='ID_dem_traiter' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à traiter
									echo "</form>";
									echo "<form method='POST' action='recapitulatif_envoye.php'>";
									echo "<td><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
									echo "</tr>";
								}
								else
								{
									echo "<form method='POST' action='accueil.php?traiter'>";
									echo "<td colspan=2 align='right'><input type='submit' value='traiter'></td>";
									echo "<input type='hidden' name='ID_dem_traiter' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à traiter
									echo "</form>";
									echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
									echo "<td td Colspan=3><input type='submit' value='visualiser'></td>";
									echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
									echo "</form>";
									echo "</td>";
								}
						}
						else
						{
							echo "<tr>";
							echo "<td>$date_envoi_dem</td>";
							echo "<td>$nom_genre $nom_org</td>";
							echo "<td>Traitement en cours";
							
							if ("$nom_genre" == 'Demande de modifications')
							{
								echo "<form method='POST' action='accueil.php?liquider'>";
								echo "<td align='right'><input type='submit' value='liquider'></td>";
								echo "<input type='hidden' name='ID_dem_liquider' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande Traitée
								echo "</form>";
								echo "<form method='POST' action='recapitulatif_envoye.php'>";
								echo "<td Colspan=3><input type='submit' value='visualiser'></td>";
								echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
								echo "</form>";
								echo "</td>";
								echo "</tr>";
							}
							else
							{
								echo "<form method='POST' action='accueil.php?liquider'>";
								echo "<td align='right'><input type='submit' value='liquider'></td>";
								echo "<input type='hidden' name='ID_dem_liquider' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande Traitée
								echo "</form>";
								echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
								echo "<td td Colspan=3><input type='submit' value='visualiser'></td>";
								echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
								echo "</form>";
								echo "</td>";
								echo "</tr>";
							}
						}
					}
					
					echo "</table>";
					
					// requête qui sélectionne les demandes qui ont le statut 'Traitée le'
					$selectDemandesterminees_RTA = 
						"SELECT ID_dem, date_envoi_dem, date_liquidation_dem, nom_genre, statut_dem, ID_org, nom_org 
						FROM tb_demande, tb_genre_demande, tb_organisation 
						WHERE FK_ID_genre_dem = ID_genre 
						AND FK_ID_org_dem = ID_org 
						AND statut_dem = '4' 
						ORDER BY date_dem DESC";
					$resultatSelectDemandesterminees_RTA = mysqli_query($GLOBALS["___mysqli_ston"], $selectDemandesterminees_RTA);
					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=4 bgcolor='#585858' style=color:white height=40><b>&nbsp;Mes demandes terminées</b></td></tr>";
					echo "<tr>"; 
					echo "<th>Date envoi</th>";
					echo "<th>Objet</th>";
					echo "<th colspan=2>Traitement</th>";
					echo "</tr>";
					
					while ($lineSelectdemandesterminees_RTA = mysqli_fetch_array($resultatSelectDemandesterminees_RTA))
					{
						$ID_dem = $lineSelectdemandesterminees_RTA ['ID_dem'];

						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectdemandesterminees_RTA['date_envoi_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_envoi_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectdemandesterminees_RTA['date_liquidation_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_liquidation_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						
						$nom_genre = $lineSelectdemandesterminees_RTA ['nom_genre'];
						$statut_dem = $lineSelectdemandesterminees_RTA ['statut_dem'];
						$ID_org = $lineSelectdemandesterminees_RTA ['ID_org'];
						$nom_org = $lineSelectdemandesterminees_RTA ['nom_org'];
						
						echo "<tr>";
						echo "<td>$date_envoi_dem</td>";
						echo "<td>$nom_genre $nom_org</td>";
						echo "<td>Traitée le $date_liquidation_dem";
						
						if ("$nom_genre" == 'Demande de modifications')
							{
								echo "<form method='POST' action='recapitulatif_envoye.php'>";
								echo "<td><input type='submit' value='visualiser'></td>";
								echo "<input type='hidden' name='ID_dem_visualiser' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
								echo "</form>";
								echo "</td>";
								echo "</tr>";
							}
						else
						{
								echo "<form method='POST' action='recapitulatif_envoye_autredemande.php'>";
								echo "<td td Colspan=3><input type='submit' value='visualiser'></td>";
								echo "<input type='hidden' name='ID_dem_visualiser_autredemande' value='$ID_dem'>"; // champ caché permettant de récupérer l'ID de la demande à visualiser						
								echo "</form>";
								echo "</td>";
								echo "</tr>";
						}
					}
					
					echo "</table>";			
				?>
			</section><!--FIN de section-->
		</div>
		
		<?php
				}
				//FIN INTERFACE BUREAU RTA
		}
		?>		
		
	</body>
</html>