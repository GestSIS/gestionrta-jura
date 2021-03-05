<?php
include "connexion.php";
session_start();			
if(isset($_SESSION["login"]))
{
	// Action qui permet de modifier un groupe
	if (isset ($_GET["modifier_groupe"]))
	{
		// récupération d'ID du groupe à modifier depuis page modifier_localite.php (champ hidden)
		$ID_groupe = $_POST['ID_groupe'];
		// récupération des variables à modifier depuis modifier_groupe.php
		$nom_groupe = $_POST['nom_groupe'];
		// requête qui modifie le groupe
		$updateGroupe = 
			"UPDATE tb_groupe 
			SET nom_groupe='$nom_groupe'
			WHERE ID_groupe='$ID_groupe'";
		
		mysqli_query($GLOBALS["___mysqli_ston"], $updateGroupe);
		mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		header("location: gestion_tables.php");
		exit;
	}
	// récupération d'ID du groupe à modifier depuis la page gestion_tables.php
	$ID_groupe = $_POST['ID_groupe_modifier'];
	// requête qui selectionne le groupe à modifier
	$selectGroupe = 
		"SELECT nom_groupe
		FROM tb_groupe
		WHERE ID_groupe = '$ID_groupe'";	
	$resultselectGroupe = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupe);
	$lineselectGroupe = mysqli_fetch_array($resultselectGroupe);
	$nom_groupe = $lineselectGroupe ['nom_groupe'];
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
				<h2>Modifier un groupe</h2>
				<br>
				<form method="POST" action="modifier_groupe.php?modifier_groupe">
					<table border="0">
						<?php
							echo "<tr><td>Nom du groupe</td> <td><input type='text' name='nom_groupe' size='68' value='$nom_groupe'></td></tr>";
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
								<input type="submit" value="actualiser le groupe">
								<!--Champ caché permettant d'envoyer ID du groupe à modifier à la page gestion_tables.php-->
								<input type="hidden" name="ID_groupe" value="<?php echo $ID_groupe ?>"> 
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