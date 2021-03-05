<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{	
	if (isset ($_GET["inserer"]))
	{
		$nom_org = $_POST['nom_org'];
		$type_org = $_POST['type_org'];
		$selectOrganisation_existe = 
		"SELECT ID_org 
		FROM tb_organisation 
		WHERE nom_org = '$nom_org'";
		$resultatselectOrganisation_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectOrganisation_existe);
		$lineresultatselectOrganisation_existe = mysqli_fetch_array($resultatselectOrganisation_existe);
		$organisation_existe = $lineresultatselectOrganisation_existe ['ID_org'];	
		// Test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($nom_org == "" || $type_org == "") 
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			echo"<script language=\"javascript\">";
			echo"alert('Le champ obligatoire est vide !')";
			echo"</script>";
		}
		else
		{
			if ($organisation_existe == "")
			{
				$insertOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], 
					"INSERT INTO tb_organisation (nom_org, type_org) 
					VALUES ('$nom_org', '$type_org')");
				
				$ID_nouvelle_org = ((is_null($___mysqli_res = mysqli_insert_id($GLOBALS["___mysqli_ston"]))) ? false : $___mysqli_res); // retourne l'ID de l'organisation qu'on vient d'insérer			
				for($i=0;$i<count($_POST['groupe_assigner']);$i++)
				{
					$cocher = $_POST['groupe_assigner'][$i];	
					
					$insertPossedergroupe = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO tb_posseder (FK_ID_groupe_posseder, FK_ID_org_posseder)
					VALUES ('".$cocher."', '$ID_nouvelle_org')");		
				}
				header("location: gestion_organisations.php");
				exit;
			}
			else
			{
				echo"<script language=\"javascript\">";
				echo"alert('Cette organisation existe déjà !')";
				echo"</script>";
			}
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
				<h2>Ins&eacute;rer une nouvelle organisation</h2>
				<hr></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form>
						</td>
					</tr></table>
				<br><br>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="inserer_organisation.php?inserer">
					<table border="0">
						<tr><td>Nom<font color='red'>*</font></td> <td><input type="text" name="nom_org" size="68"></td></tr>
						<tr><td>Type</td> 
							<td><select name="type_org">
								<option value="null" selected='selected'>(Aucun)</option>
								<option>SIS</option>
								<option>SIS entreprise</option>
								<option>Centre de renfort</option>
								<option>Autre</option>
							</select></td> 
						</tr>
					</table>
					<br>
					<hr></hr>
					<h3>Assignation des groupes dans l'organisation</h3>
					<br>
					<table border="1">	
						<tr>
							<th>Groupes</th>
						</tr>	
						<?php						
						$selectGroupe = "SELECT ID_groupe, nom_groupe FROM tb_groupe WHERE nom_groupe NOT LIKE 'Aucun' ORDER BY nom_groupe";
						$resultatselectGroupe = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupe);										
						while ($lineselectGroupe = mysqli_fetch_array($resultatselectGroupe))
							{
								$ID_groupe = $lineselectGroupe ["ID_groupe"];
								$nom_groupe = $lineselectGroupe ["nom_groupe"];										
							echo "<tr>";
							echo "<td>";
							echo "<input type='checkbox' name='groupe_assigner[]' value='$ID_groupe'>$nom_groupe";
							echo "</td>";
							echo "</tr>";
							}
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
								<input type="submit" value="Ins&eacute;rer la nouvelle organisation">
							</form></td>				
							<td align="right"><form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->		
		</div>
	</body>
</html>