<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	// Action 'inserer_groupe.php?ajouter' depuis la page inserer_groupe.php
	if (isset ($_GET["inserer"]))
	{
		$nom_groupe = $_POST['nom_groupe'];
		
		$selectGroupe_existe = "SELECT ID_groupe FROM tb_groupe WHERE nom_groupe = '$nom_groupe'";
		// echo $selectGroupe_existe; ok testé
		$resultatselectGroupe_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectGroupe_existe);
		$lineresultatselectGroupe_existe = mysqli_fetch_array($resultatselectGroupe_existe);
		$groupe_existe = $lineresultatselectGroupe_existe ['ID_groupe'];
		// echo $groupe_existe; testé ok
		
		// par défaut l'état du groupe est toujours 'Actif'
		// test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($nom_groupe == "")
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			echo"<script language=\"javascript\">";
			echo"alert('le champ est vide !')";
			echo"</script>";
		}
		else
		{
			// test si le groupe existe déjà et affiche un message js
			if ($groupe_existe == "")
			{
				$insertGroupe = 
					"INSERT INTO tb_groupe (nom_groupe, etat_groupe) 
					VALUES ('$nom_groupe', 'Actif')";
				mysqli_query($GLOBALS["___mysqli_ston"], $insertGroupe);
				mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
				header("location: gestion_tables.php");
				exit;
			}
			else
			{	
				echo"<script language=\"javascript\">";
				echo"alert('Ce groupe existe déjà !')";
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
				<h2>Ins&eacute;rer un nouveau groupe</h2>
				<br>
				<form method="POST" action="inserer_groupe.php?inserer">
					<table border="0">
						<tr><td>Nom du groupe</td> <td><input type="text" name="nom_groupe" size="68"></td></tr>						
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr></hr>
					<table align='right'>
						<tr>
						<td></td>
						<td></td>
						<td></td>
						<td align="right">
								<input type="submit" value="Ins&eacute;rer le nouveau groupe"></form>
						</td>				
						<td align="right">
							<form method="POST" action="gestion_tables.php">
								<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form>
						</td>
						</tr>
					</table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>