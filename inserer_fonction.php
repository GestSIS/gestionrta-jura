<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{			
	// Action qui permet d'insérer une nouvelle fonction
	if (isset ($_GET["inserer"]))
	{
		$nom_fonction = $_POST['nom_fonction'];		
		$selectFonction_existe = "SELECT ID_fonction FROM tb_fonction WHERE nom_fonction = '$nom_fonction'";
		$resultatselectFonction_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectFonction_existe);
		$lineresultatselectFonction_existe = mysqli_fetch_array($resultatselectFonction_existe);
		$fonction_existe = $lineresultatselectFonction_existe ['ID_fonction'];
		// echo $fonction_existe;
		// test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($nom_fonction == "")
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			echo"<script language=\"javascript\">";
			echo"alert('le champ est vide !')";
			echo"</script>";
		}
		else
		{
			// test si la fonction existe déjà et affiche un message js
			if ($fonction_existe == "")
			{
				if (is_numeric($nom_fonction))
				{
					echo"<script language=\"javascript\">";
					echo"alert('Les chaînes numériques ne sont pas admises !')";
					echo"</script>";
				}
				else
				{
					$insertFonction = 
						"INSERT INTO tb_fonction (nom_fonction) 
						VALUES ('$nom_fonction')";
					mysqli_query($GLOBALS["___mysqli_ston"], $insertFonction);
					mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
					header("location: gestion_tables.php");
					exit;
				}
			}
			else
			{	
				echo"<script language=\"javascript\">";
				echo"alert('Cette fonction existe déjà !')";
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
				<h2>Ins&eacute;rer une nouvelle fonction</h2>
				<br>
				<form method="POST" action="inserer_fonction.php?inserer">
					<table border="0">
						<tr><td>Nom de la fonction</td> <td><input type="text" name="nom_fonction" size="68"></td></tr>						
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
								<input type="submit" value="Ins&eacute;rer la nouvelle fonction">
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