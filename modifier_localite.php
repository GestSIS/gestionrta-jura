<?php
include "connexion.php";
session_start();			
if(isset($_SESSION["login"]))
{
	// Action qui permet de modifier une localité
	if (isset ($_GET["modifier_loc"]))
	{
		// récupération d'ID de la localité à modifier depuis page modifier_localite.php (champ hidden)
		$ID_loc = $_POST['ID_loc'];	
		// récupération des variables à modifier depuis modifier_localite.php
		$npa = $_POST['npa'];
		$localite = $_POST['localite'];
		$ID_district = $_POST['ID_district'];
		$ID_org = $_POST['ID_org'];	
		// requête qui modifie la localité
		$updateLocalite = 
			"UPDATE tb_localite 
			SET npa_loc='$npa', nom_loc='$localite', FK_ID_district_loc='$ID_district', FK_ID_org_loc='$ID_org' 
			WHERE ID_loc='$ID_loc'";	
		mysqli_query($GLOBALS["___mysqli_ston"], $updateLocalite);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		header("location: gestion_tables.php");
		exit;
	}
	// récupération d'ID de la localité à modifier depuis la page gestion_tables.php
	$ID_loc = $_POST['ID_loc_modifier'];
	// requête qui selectionne la localité à modifier
	$selectLocalite = 
		"SELECT npa_loc, nom_loc, ID_district, nom_district, ID_org, nom_org
		FROM tb_localite, tb_district, tb_organisation
		WHERE ID_district = FK_ID_district_loc
		AND ID_org = FK_ID_org_loc
		AND ID_loc = '$ID_loc'";	
	$resultselectLocalite = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalite);
	$lineselectLocalite = mysqli_fetch_array($resultselectLocalite);
	$npa_loc = $lineselectLocalite ['npa_loc'];
	$nom_loc = $lineselectLocalite ['nom_loc'];
	$ID_district = $lineselectLocalite ['ID_district'];
	$nom_district = $lineselectLocalite ['nom_district'];
	$ID_org = $lineselectLocalite ['ID_org'];
	$nom_org = $lineselectLocalite ['nom_org'];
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
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_AMS_sap.css" rel="stylesheet" />		
	</head>
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>
			<!--création zone de contenu-->
			<section>
				<h2>Modifier une localit&eacute;</h2>
				<br>
				<form method="POST" action="modifier_localite.php?modifier_loc">
					<table border="0">
						<?php
							echo "<tr><td>NPA</td> <td><input type='text' name='npa' size='68' value=$npa_loc></td></tr>";
							echo "<tr><td>Localit&eacute;</td> <td><input type='text' name='localite' size='68' value='$nom_loc'></td></tr>";							
							// liste déroulante qui affiche le district actuel en 1er et les autres ensuite en évitant d'afficher 2x le district sélectionné (!=)
							echo "<tr><td>District</td> 
								<td>
									<select name='ID_district'>
									<option value=$ID_district>$nom_district</option>";									

										$selectDistrict = "SELECT ID_district, nom_district FROM tb_district WHERE ID_district != $ID_district ORDER BY nom_district";
										$resultatselectDistrict = mysqli_query($GLOBALS["___mysqli_ston"], $selectDistrict);
										
										while ($lineselectDistrict = mysqli_fetch_array($resultatselectDistrict))
										{
											$ID_district_nouv = $lineselectDistrict ["ID_district"];
											$nom_district_nouv = $lineselectDistrict ["nom_district"];
										
										echo "<option value=$ID_district_nouv>$nom_district_nouv</option>";
										}
									echo "</select>
								</td>
							</tr>";
							// liste déroulante qui affiche l'organisation actuelle en 1er et les autres ensuite en évitant d'afficher 2x l'organisation sélectionnée (!=)
							echo "<tr><td>Organisation</td> 
								<td>
									<select name='ID_org'>
									<option value=$ID_org>$nom_org</option>";

										$selectOrganisation = "SELECT ID_org, nom_org FROM tb_organisation WHERE ID_org != $ID_org ORDER BY nom_org";
										$resultatselectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $selectOrganisation);
										
										while ($lineselectOrganisation = mysqli_fetch_array($resultatselectOrganisation))
										{
											$ID_org_nouv = $lineselectOrganisation ["ID_org"];
											$nom_org_nouv = $lineselectOrganisation ["nom_org"];
										
										echo "<option value=$ID_org_nouv>$nom_org_nouv</option>";
										}
									echo "</select>
								</td>
							</tr>";
						?>
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
								<input type="submit" value="actualiser la localit&eacute;">
								<!--Champ caché permettant d'envoyer ID de la localité à modifier à la page modifier_localite.php-->
								<input type="hidden" name="ID_loc" value="<?php echo $ID_loc ?>"> 
						</form></td>				
						<td align="right">
							<form method="POST" action="gestion_tables.php">
								<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente"> 
							</form>
						</td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>