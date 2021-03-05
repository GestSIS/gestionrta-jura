<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action qui permet de supprimer un groupe
	if (isset ($_GET["supprimer_groupe"]))
	{
		// récupération d'ID du groupe à supprimer depuis page modifier_groupe.php (champ hidden)
		$ID_groupe = $_POST['ID_groupe'];	
		$selectGroupe_attacheOrganisation = "SELECT FK_ID_org_posseder FROM tb_posseder WHERE FK_ID_groupe_posseder = '$ID_groupe'";
		$resultatselectGroupe_attacheOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupe_attacheOrganisation);
		$lineresultatselectGroupe_attacheOrganisation = mysqli_fetch_array($resultatselectGroupe_attacheOrganisation);
		$Groupe_attacheOrganisation = $lineresultatselectGroupe_attacheOrganisation ['FK_ID_org_posseder'];
		// echo $Groupe_attacheOrganisation; testé ok	
		// test si le groupe est attaché à une organisation si oui un message js s'affiche et on ne peut pas supprimer le groupe
		if ($Groupe_attacheOrganisation == "")
		{
			// requête qui supprime le groupe
			$deletegroupe =
				"DELETE FROM tb_groupe WHERE ID_groupe='$ID_groupe'";
			mysqli_query($GLOBALS["___mysqli_ston"], $deletegroupe);
			mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
		}
		else
		{	
			echo"<script language=\"javascript\">";
			echo"alert('Ce groupe est attaché à une organisation, vous ne pouvez pas le supprimer !')";
			echo"</script>";
		}
		header("location: gestion_tables.php");
		exit;
	}	
	// récupération de l'ID du groupe à supprimer depuis la page gestion_tables.php
	$ID_groupe = $_POST['ID_groupe_supprimer'];
	// requête qui selectionne le groupe à supprimer
	$selectgroupe = 
		"SELECT nom_groupe
		FROM tb_groupe
		WHERE ID_groupe = '$ID_groupe'";	
	$resultselectgroupe = mysqli_query($GLOBALS["___mysqli_ston"], $selectgroupe);
	$lineselectgroupe = mysqli_fetch_array($resultselectgroupe);
	$nom_groupe = $lineselectgroupe ['nom_groupe'];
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
				<h2>Supprimer un groupe</h2>
				<br>
				<form method="POST" action="supprimer_groupe.php?supprimer_groupe">
					<table border="0">
						<?php
							echo "<tr><td>Nom du groupe</td> <td><input type='text' name='groupe' size='68' value='$nom_groupe'></td></tr>";							
						?>
					</table>
			</section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
				<br><hr></hr>
					<table align='right'><tr>
						<td><font color='red'>Voulez-vous vraiment supprimer ce groupe ?</font></td>
						<td align="right">
								<input type="submit" value="supprimer le groupe">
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