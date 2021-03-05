<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{	
	// Action 'modifier_organisation.php?modifier_org' depuis la page modifier_organisation.php
	if (isset ($_GET["modifier_org"]))
	{
		// récupération d'ID de l'organisation à modifier depuis page modifier_organisation.php (champ hidden)
		$ID_org = $_POST["ID_org"];		
		// récupération des variables à modifier depuis modifier_organisation.php
		$nom_org = $_POST['nom_org'];
		$type_org = $_POST['type_org'];		
		// requête qui modifie l'organisation
		$updateOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], 
			"UPDATE tb_organisation
			SET nom_org='$nom_org', type_org='$type_org' 
			WHERE ID_org='$ID_org'");		
		// permet de récupérer les groupes cochés par la méthode POST
		if(isset($_POST['groupe_assigner']))
		{			
			// Boucle permettant de récupérer les ID des groupes cochés et d'insérer dans BD
			foreach ($_POST['groupe_assigner'] as $ID_groupe_selectionne)	
			{
				$insertPossederGroupe = mysqli_query($GLOBALS["___mysqli_ston"], "INSERT INTO tb_posseder (FK_ID_groupe_posseder, FK_ID_org_posseder) VALUES ('".$ID_groupe_selectionne."', '".$ID_org."')");
			}
		}			
	}
	// récupération d'ID de l'organisation à modifier depuis la page gestion_organisations.php champ hidden
	$ID_org = $_POST["ID_org_modifier"];
	// echo "id de l'org recuperer depuis gestion_organisations.php = $ID_org "; //testé OK !
	// requête qui selectionne l'organisation à modifier // testé Ok
	$selectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT nom_org, type_org
		FROM tb_organisation
		WHERE ID_org = '$ID_org'");
	$lineselectOrganisation = mysqli_fetch_array($selectOrganisation);	
	$nom_org = $lineselectOrganisation ['nom_org'];
	$type_org = $lineselectOrganisation ['type_org'];
	// requête qui sélectionne tous les ID des groupe de l'organisation // testé Ok
	$selectGroupe = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT ID_groupe,nom_groupe
		FROM tb_posseder, tb_groupe
		WHERE FK_ID_org_posseder = '$ID_org'
		AND FK_ID_groupe_posseder = ID_groupe");
	while ($lineselectGroupe = mysqli_fetch_array($selectGroupe))
	{
		$ID_groupe_selected = $lineselectGroupe ["ID_groupe"];
		$nom_groupe_selected = $lineselectGroupe ["nom_groupe"];
		//echo "$ID_groupe_selected $nom_groupe_selected"; // testé ok !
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
			<!--création zone d'entête-->
			<!--impossible de mettre include("entete.php") sinon ne reprend pas l'ID de la ressource à supprimer-->
			<header>
				<table border="0"><tr>
					<td><img SRC="image/logo_ECA.png"></td>
					<td><h1>&nbsp;GestionRTA-Jura</h1></td>
				</tr></table>
			</header><!--FIN de entête-->			
			<!--création zone de contenu-->
			<section>
				<h2>Modifier une organisation</h2>
				<hr></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="gestion_organisations.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form>
						</td>
					</tr></table>
				<br><br><br><br>
				<form method="POST" action="modifier_organisation.php?modifier_org">
					<table border="0">
						<tr><td>Nom</td> <td><input type="text" name="nom_org" size="68" value="<?php echo $nom_org ?>"></td></tr>
						<tr><td>Type</td> 
							<td>
								<select name="type_org">
									<?php 							
										if($type_org=='SIS')
										{
											echo "<option selected>SIS</option>";
											echo "<option>SIS entreprise</option>";
											echo "<option>Centre de renfort</option>";
											echo "<option>Autre</option>";
										}	
										if($type_org=='SIS entreprise')
										{
											echo "<option>SIS</option>";
											echo "<option selected>SIS entreprise</option>";
											echo "<option>Centre de renfort</option>";
											echo "<option>Autre</option>";
										}	
										if($type_org=='Centre de renfort')
										{
											echo "<option>SIS</option>";
											echo "<option>SIS entreprise</option>";
											echo "<option selected>Centre de renfort</option>";
											echo "<option>Autre</option>";
										}									
										if($type_org=='Autre')
										{
											echo "<option>SIS</option>";
											echo "<option>SIS entreprise</option>";
											echo "<option>Centre de renfort</option>";
											echo "<option selected>Autre</option>";
										}			
									?>	
								</select>
							</td> 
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
							$selectGroupe = "SELECT ID_groupe, nom_groupe FROM tb_groupe ORDER BY nom_groupe";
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
								<input type="submit" value="Modifier l'organisation">
								<!--Champ caché permettant d'envoyer ID de l'accès à modifier à la page modifier_acces.php-->
								<input type="hidden" name="ID_org" value="<?php echo $ID_org ?>"> 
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