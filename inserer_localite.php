<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{			
	// Action qui permet d'insérer une nouvelle localité
	if (isset ($_GET["inserer"]))
	{
		$npa = $_POST['npa'];
		$localite = $_POST['localite'];
		$ID_district = $_POST['ID_district'];
		$ID_org = $_POST['ID_org'];
		
		$selectLocalite_existe = 
		"SELECT ID_loc 
		FROM tb_localite 
		WHERE npa_loc = '$npa' 
		AND nom_loc = '$localite' 
		AND FK_ID_district_loc = '$ID_district' 
		AND FK_ID_org_loc = '$ID_org'";
		$resultatselectLocalite_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectLocalite_existe);
		$lineresultatselectLocalite_existe = mysqli_fetch_array($resultatselectLocalite_existe);
		$localite_existe = $lineresultatselectLocalite_existe ['ID_loc'];
		//echo $localite_existe;//testé ok				
		if ($localite_existe == "")
		{
			// que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
			if ($npa == "" || $localite == "" || $ID_district == "" || $ID_org == "") 
			{
				// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
				echo"<script language=\"javascript\">";
				echo"alert('un ou plusieurs champs obligatoires ne sont pas remplis !')";
				echo"</script>";
			}
			else
			{
				if (is_numeric($npa))
				{
					if (is_numeric($localite))
					{
						echo"<script language=\"javascript\">";
						echo"alert('Le nom de la localité ne doit pas être numérique !')";
						echo"</script>";
					}
					else
					{						
						$insertLocalite = 
						"INSERT INTO tb_localite (npa_loc, nom_loc, FK_ID_district_loc, FK_ID_org_loc) 
						VALUES ('$npa', '$localite', '$ID_district', '$ID_org')";
						mysqli_query($GLOBALS["___mysqli_ston"], $insertLocalite);
						mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
					}
					header("location: gestion_tables.php");
					exit;
				}
				else
				{
					echo"<script language=\"javascript\">";
					echo"alert('Le NPA doit être numérique !')";
					echo"</script>";
				}
			}
		}
		else
		{
			echo"<script language=\"javascript\">";
			echo"alert('Cette localité existe déjà !')";
			echo"</script>";
		}
	}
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
				<h2>Ins&eacute;rer une nouvelle localit&eacute;</h2>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="inserer_localite.php?inserer">
					<table border="0">
						<tr><td>NPA<font color='red'>*</font></td> <td><input type="text" name="npa" size="68"></td></tr>
						<tr><td>Localit&eacute;<font color='red'>*</font></td> <td><input type="text" name="localite" size="68"></td></tr>
						<tr><td>District<font color='red'>*</font></td> 
							<td>
								<select name="ID_district"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									$selectDistrict = "SELECT ID_district, nom_district FROM tb_district ORDER BY nom_district";
									$resultatselectDistrict = mysqli_query($GLOBALS["___mysqli_ston"], $selectDistrict);
									
									while ($lineselectDistrict = mysqli_fetch_array($resultatselectDistrict))
									{
										$ID_district = $lineselectDistrict ["ID_district"];
										$nom_district = $lineselectDistrict ["nom_district"];
									
									echo "<option value=$ID_district>$nom_district</option>";
									}
									?>
								</select>
							</td>
						</tr>
						<tr><td>Organisation<font color='red'>*</font></td> 
							<td>
								<select name="ID_org"><option value="null" selected='selected'>(Aucun)</option>
									<?php
									$selectOrganisation = "SELECT ID_org, nom_org FROM tb_organisation ORDER BY nom_org";
									$resultatselectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $selectOrganisation);
									
									while ($lineselectOrganisation = mysqli_fetch_array($resultatselectOrganisation))
									{
										$ID_org = $lineselectOrganisation ["ID_org"];
										$nom_org = $lineselectOrganisation ["nom_org"];
									
									echo "<option value=$ID_org>$nom_org</option>";
									}
									?>
								</select>
							</td>
						</tr>						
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
								<input type="submit" value="Ins&eacute;rer la nouvelle localit&eacute;">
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