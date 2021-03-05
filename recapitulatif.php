<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// récupération de l'ID de la demande depuis le champs hidden de la page accueil.php : TESTE OK !!!
	$ID_dem = $_POST['ID_dem_visualiser'];
	// echo "id demande est $ID_dem"; // testé OK !
	// Création d'une variable de session pour récupérer l'ID de la demande concernée et l'utiliser sur d'autre page			
	$_SESSION["ID_dem"] = $ID_dem;
	// echo $_SESSION["ID_dem"]; // testé ok
	// sélectionner le nom de l'organisation qui a envoyé la demande (quand interface bureau RTA)
	$SelectOrg_dem = "SELECT ID_org, nom_org FROM tb_organisation, tb_demande WHERE FK_ID_org_dem = ID_org AND ID_dem = $ID_dem";
	$resultSelectOrg_dem = mysqli_query($GLOBALS["___mysqli_ston"], $SelectOrg_dem);						
	$lineSelectOrg_dem = mysqli_fetch_array($resultSelectOrg_dem);
	$nom_org_dem = $lineSelectOrg_dem ["nom_org"];
	// echo "org dema : $nom_org_dem"; // testé ok !
	// sélectionner le nom de l'organisation qui est loguée
	$SelectOrganisation = "SELECT nom_org FROM tb_organisation WHERE ID_org = '".$_SESSION["ID_org"]."'";
	$resultSelectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $SelectOrganisation);						
	$lineSelectOrganisation = mysqli_fetch_array($resultSelectOrganisation);
	$nom_org = $lineSelectOrganisation ["nom_org"];
	// echo "nom org :$nom_org "; // testé ok !
}
else
{
header("location: erreur.php");
exit;
} 
?>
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
		<div id="bloc_page">
			<?php include("entete.php"); ?>		
			<!--création zone section-->
			<section>				
				<h2>Récapitulatif de la demande de modifications du
					<?php
						$SelectDate_demande = "SELECT date_dem FROM tb_demande WHERE ID_dem = $ID_dem";
						$resultSelectDate_demande = mysqli_query($GLOBALS["___mysqli_ston"], $SelectDate_demande);						
						$lineSelectDate_demande = mysqli_fetch_array($resultSelectDate_demande);					
						// permet de découper la chaine date_dem et de changer l'odre d'affichage 
						$tab=explode("-",$lineSelectDate_demande['date_dem']);						
						$annee = explode(" ", $tab[2]);						
						$date_dem = $annee[0].".".$tab[1].".".$tab[0]." &agrave; ".$annee[1];
						echo $date_dem;
					?>
					<br>
					<?php
						if ($nom_org == 'Bureau RTA')
						{
							echo $nom_org_dem;
						}
						else
						{ 
							echo $nom_org;
						}
					?>
				</h2>			
				<hr color='red'></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
							<!--<form method="POST" action="pdf/DocumentPDF_DemandeModif.pdf">
							<input type="submit" value="Visualiser ma demande en pdf">
							</form>-->							
							<!--<INPUT type="button" value="Imprimer" onCLick="window.print()">-->
						</td>				
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
					<br><br>				
				<?php					
					// Tableau récapitulatif AJOUT DE SP
					// attention les boutons modifier et supprimer permettent de modifier ou de supprimer un ajoute de SP !
					$selectAjouter_sap = 
						"SELECT ID_sap, nom_sap, prenom_sap, datenaissance_sap, adresse_sap, nom_loc, nom_fonction, 
						GROUP_CONCAT(DISTINCT type_moyen, ' ', numero_moyen ORDER BY type_moyen ASC SEPARATOR ' <br /> ') AS moyens, 
						GROUP_CONCAT(DISTINCT nom_groupe ORDER BY nom_groupe ASC SEPARATOR ' <br /> ') AS groupes 
						FROM tb_sapeur_concerne, tb_localite, tb_fonction, tb_moyen_alarme, tb_groupe, tb_assigner 
						WHERE motif_dem_sap = 'A' AND FK_ID_loc_sap = ID_loc AND FK_ID_fonction_sap = ID_fonction AND FK_ID_sap_moyen = ID_sap 
						AND FK_ID_groupe_assigner = ID_groupe AND FK_ID_sp_assigner = ID_sap AND FK_ID_dem_sap = '".$_SESSION["ID_dem"]."' GROUP BY ID_sap";					
					$resultatSelectAjouter_sap = mysqli_query($GLOBALS["___mysqli_ston"], $selectAjouter_sap);
					//echo "AAA$selectAjouter_sap";					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=8 bgcolor='#585858' style=color:white height=40><b>Ajout d'une ressource</b>";
					echo "<form method='POST' action='ajouter_sap.php'>";
					echo "<td colspan=2 bgcolor='#585858' align='right'><input type='submit' value='Ajouter ressource'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th>Pr&eacute;nom</th>";
					echo "<th>Naissance</th>";
					echo "<th>Adresse</th>";
					echo "<th>Localit&eacute;</th>";
					echo "<th>Fonction</th>";
					echo "<th>Moyens</th>";
					echo "<th>Groupes</th>";
					echo "<th colspan=4>Traitement</th>";
					echo "</tr>";			
					while ($lineSelectAjouter_sap = mysqli_fetch_assoc($resultatSelectAjouter_sap))
					{
						$ID_sap = $lineSelectAjouter_sap ['ID_sap'];
						$nom_sap = $lineSelectAjouter_sap ['nom_sap'];
						$prenom_sap = $lineSelectAjouter_sap ['prenom_sap'];
						// changement de format pour la date de naissance
						$tab=explode("-",$lineSelectAjouter_sap['datenaissance_sap']);						
						$annee = explode(" ", $tab[2]);						
						$datenaissance_sap = $annee[0].".".$tab[1].".".$tab[0]." ".$annee[1];						
						$adresse_sap = $lineSelectAjouter_sap ['adresse_sap'];
						$nom_loc = $lineSelectAjouter_sap ['nom_loc'];
						$nom_fonction = $lineSelectAjouter_sap ['nom_fonction'];
						$moyens = $lineSelectAjouter_sap ['moyens'];
						$groupes = $lineSelectAjouter_sap ['groupes'];						
						echo "<tr>";
						echo "<td>$nom_sap</td>";
						echo "<td>$prenom_sap</td>";
						echo "<td>$datenaissance_sap</td>";
						echo "<td>$adresse_sap</td>";
						echo "<td>$nom_loc</td>";
						if($nom_fonction == 'Aucun')
						{
							echo "<td></td>";
						}
						else
						{
							echo "<td>$nom_fonction</td>";
						}
						echo "<td>$moyens</td>";
						echo "<td>$groupes</td>";
						//echo "<form method='POST' action='modifier_A_sap.php'>";
						//echo "<td align='right'><input type='submit' value='modifier'></td>";
						//echo "<input type='hidden' name='ID_sap_modifier_A' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur A concerné à modifier
						//echo "</form>";
						echo "<form method='POST' action='supprimer_A_sap.php'>";
						echo "<td align='right'><input type='submit' value='supprimer'></td>";
						echo "<input type='hidden' name='ID_sap_supprimer_A' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur A concerné à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}										
					echo "</table>";					
					// Tableau récapitulatif MODIFICATION DE SP
					// attention les boutons modifier et supprimer permettent de modifier ou de supprimer une modification de SP !
					$selectModifier_sap = 
						"SELECT ID_sap, nom_sap, prenom_sap, datenaissance_sap, adresse_sap, nom_loc, nom_fonction, 
						GROUP_CONCAT(DISTINCT type_moyen, ' ', numero_moyen ORDER BY type_moyen ASC SEPARATOR ' <br /> ') AS moyens, 
						GROUP_CONCAT(DISTINCT nom_groupe ORDER BY nom_groupe ASC SEPARATOR ' <br /> ') AS groupes 
						FROM tb_sapeur_concerne, tb_localite, tb_fonction, tb_moyen_alarme, tb_groupe, tb_assigner 
						WHERE motif_dem_sap = 'M' AND FK_ID_loc_sap = ID_loc AND FK_ID_fonction_sap = ID_fonction AND FK_ID_sap_moyen = ID_sap 
						AND FK_ID_groupe_assigner = ID_groupe AND FK_ID_sp_assigner = ID_sap AND FK_ID_dem_sap = '".$_SESSION["ID_dem"]."' GROUP BY ID_sap";					
					$resultatSelectModifier_sap = mysqli_query($GLOBALS["___mysqli_ston"], $selectModifier_sap);
					// echo "AAA$selectModifier_sap";			
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=8 bgcolor='#585858' style=color:white height=40><b>Modification d'une ressource existante</b>";
					echo "<form method='POST' action='modifier_sap.php'>";
					echo "<td colspan=2 bgcolor='#585858' align='right'><input type='submit' value='Modifier ressource'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th>Pr&eacute;nom</th>";
					echo "<th>Naissance</th>";
					echo "<th>Adresse</th>";
					echo "<th>Localit&eacute;</th>";
					echo "<th>Fonction</th>";
					echo "<th>Moyens</th>";
					echo "<th>Groupes</th>";
					echo "<th colspan=4>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectModifier_sap = mysqli_fetch_assoc($resultatSelectModifier_sap))
					{
						$ID_sap = $lineSelectModifier_sap ['ID_sap'];
						$nom_sap = $lineSelectModifier_sap ['nom_sap'];
						$prenom_sap = $lineSelectModifier_sap ['prenom_sap'];
						// changement de format pour la date de naissance
						$tab=explode("-",$lineSelectModifier_sap['datenaissance_sap']);						
						$annee = explode(" ", $tab[2]);						
						$datenaissance_sap = $annee[0].".".$tab[1].".".$tab[0]." ".$annee[1];
						
						$adresse_sap = $lineSelectModifier_sap ['adresse_sap'];
						$nom_loc = $lineSelectModifier_sap ['nom_loc'];
						$nom_fonction = $lineSelectModifier_sap ['nom_fonction'];
						$moyens = $lineSelectModifier_sap ['moyens'];
						$groupes = $lineSelectModifier_sap ['groupes'];						
						echo "<tr>";
						echo "<td>$nom_sap</td>";
						echo "<td>$prenom_sap</td>";
						echo "<td>$datenaissance_sap</td>";
						echo "<td>$adresse_sap</td>";
						echo "<td>$nom_loc</td>";
						if($nom_fonction == 'Aucun'){echo "<td></td>";}
						else{echo "<td>$nom_fonction</td>";}
						if($moyens == 'Aucun Aucun'){echo "<td></td>";}
						else{echo "<td>$moyens</td>";}
						if($groupes == 'Aucun'){echo "<td></td>";}
						else{echo "<td>$groupes</td>";};
						//echo "<form method='POST' action='modifier_A_sap.php'>";
						//echo "<td align='right'><input type='submit' value='modifier'></td>";
						//echo "<input type='hidden' name='ID_sap_modifier_A' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur A concerné à modifier
						//echo "</form>";
						echo "<form method='POST' action='supprimer_M_sap.php'>";
						echo "<td align='right'><input type='submit' value='supprimer'></td>";
						echo "<input type='hidden' name='ID_sap_supprimer_M' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur A concerné à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}										
					echo "</table>";					
					// Tableau récapitulatif SUPRESSION DE SP
					// attention les boutons modifier et supprimer permettent de modifier ou de supprimer une suppression de SP !					
					$selectSupprimer_sap = 
						"SELECT ID_sap, nom_sap, prenom_sap, datenaissance_sap, nom_loc
						FROM tb_sapeur_concerne, tb_localite 
						WHERE motif_dem_sap = 'S'
						AND FK_ID_loc_sap = ID_loc
						AND FK_ID_dem_sap = '".$_SESSION["ID_dem"]."'
						ORDER BY ID_sap";
					$resultatSelectSupprimer_sap = mysqli_query($GLOBALS["___mysqli_ston"], $selectSupprimer_sap);					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=4 bgcolor='#585858' style=color:white height=40><b>Suppression d'une ressource</b>";
					echo "<form method='POST' action='supprimer_sap.php'>";
					echo "<td colspan=2 bgcolor='#585858' align='right'><input type='submit' value='Supprimer ressource'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th>Pr&eacute;nom</th>";
					echo "<th>Naissance</th>";
					echo "<th>Localit&eacute;</th>";
					echo "<th colspan=4>Traitement</th>";
					echo "</tr>";					
					while ($lineSelectSupprimer_sap = mysqli_fetch_array($resultatSelectSupprimer_sap))
					{
						$ID_sap = $lineSelectSupprimer_sap ['ID_sap'];
						$nom_sap = $lineSelectSupprimer_sap ['nom_sap'];
						$prenom_sap = $lineSelectSupprimer_sap ['prenom_sap'];
						// changement de format pour la date de naissance
						$tab=explode("-",$lineSelectSupprimer_sap['datenaissance_sap']);						
						$annee = explode(" ", $tab[2]);						
						$datenaissance_sap = $annee[0].".".$tab[1].".".$tab[0]." ".$annee[1];						
						$nom_loc = $lineSelectSupprimer_sap ['nom_loc'];						
						echo "<tr>";
						echo "<td>$nom_sap</td>";
						echo "<td>$prenom_sap</td>";
						echo "<td>$datenaissance_sap</td>";
						echo "<td>$nom_loc</td>";
						/*echo "<form method='POST' action='modifier_S_sap.php'>";
						echo "<td align='right'><input type='submit' value='modifier'></td>";
						echo "<input type='hidden' name='ID_sap_modifier_S' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur S concerné à modifier
						echo "</form>";*/
						echo "<form method='POST' action='supprimer_S_sap.php'>";
						echo "<td align='right'><input type='submit' value='supprimer'></td>";
						echo "<input type='hidden' name='ID_sap_supprimer_S' value='$ID_sap'>"; // champ caché permettant de récupérer l'ID du sapeur S concerné à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}					
					echo "</table>";					
				?>
			</section><!--FIN de section-->
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr color='red'></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
							<!--<form method="POST" action="pdf/DocumentPDF_DemandeModif.pdf">
							<input type="submit" value="Visualiser ma demande en pdf">
							</form>-->
							<!--<form><INPUT type="button" value="Imprimer" onCLick="window.print()"></form>-->
						</td>				
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>