<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{	
	if (isset ($_GET["inserer"]))
	{
		$categorie_acces = $_POST['categorie_acces'];
		$nom_acces = $_POST['nom_acces'];
		$prenom_acces = $_POST['prenom_acces'];
		$ID_org = $_POST['ID_org'];
		$remarque_acces = $_POST['remarque_acces'];
		$mail_acces = $_POST['mail_acces'];
		$utilisateur_acces = $_POST['utilisateur_acces'];
		$password_acces = $_POST['password_acces'];		
		$selectUtilisateur_existe = 
			"SELECT ID_acces 
			FROM tb_acces 
			WHERE utilisateur_acces = '$utilisateur_acces'";
		$resultatselectUtilisateur_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectUtilisateur_existe);
		$lineresultatselectUtilisateur_existe = mysqli_fetch_array($resultatselectUtilisateur_existe);
		$utilisateur_existe = $lineresultatselectUtilisateur_existe ['ID_acces'];
		// echo $utilisateur_existe; //testé ok		
		// Test que les champs obligatoires soient bien remplis et affiche une alerte js avec un message d'erreur
		if ($categorie_acces != "Bureau RTA" && $categorie_acces != "Responsable SIS" || $nom_acces == "" || $prenom_acces == "" || $ID_org == "" || $mail_acces == "" || $utilisateur_acces == "" || $password_acces == "") 
		{
			// echo "<font color='red'>un ou plusieurs champs obligatoires ne sont pas remplis !</font>";
			echo"<script language=\"javascript\">";
			echo"alert('un ou plusieurs champs obligatoires ne sont pas remplis !')";
			echo"</script>";
		}
		else
		{
			if ($utilisateur_existe == "")
			{
				// la fonction PASSWORD permet d'insérer le nouveau mot de passe dans la BDD en le chiffrant
				$insertAcces = 
				"INSERT INTO tb_acces 	(nom_acces, prenom_acces, utilisateur_acces, password_acces, mail_acces, categorie_acces, remarque_acces, FK_ID_org_acces) 
				VALUES 					('$nom_acces', '$prenom_acces', '$utilisateur_acces', CONCAT('*', UPPER(SHA1(UNHEX(SHA1('$password_acces'))))), 
										'$mail_acces', '$categorie_acces', '$remarque_acces', '$ID_org')";
				mysqli_query($GLOBALS["___mysqli_ston"], $insertAcces);
				mysqli_query($GLOBALS["___mysqli_ston"], 'COMMIT');
				header("location: gestion_droits.php");
				exit;
			}
			else
			{
				echo"<script language=\"javascript\">";
				echo"alert('Cet utilisateur existe déjà !')";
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
				<h2>Ins&eacute;rer un nouvel acc&egrave;s</h2>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="inserer_acces.php?inserer">
					<table border="0">
						<tr><td>Cat&eacute;gorie d'acc&egrave;s<font color='red'>*</font></td> 
							<td><select name="categorie_acces">
								<option value="null" selected='selected'>(Aucun)</option>
								<option>Bureau RTA</option>
								<option>Responsable SIS</option>
							</select></td> 
						</tr>
						<tr><td>Nom<font color='red'>*</font></td> <td><input type="text" name="nom_acces" size="68"></td></tr>
						<tr><td>Pr&eacute;nom<font color='red'>*</font></td> <td><input type="text" name="prenom_acces" size="68"></td></tr>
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
						<tr><td>Remarque</td> <td><input type="text" name="remarque_acces" size="68"></td></tr>
						<tr><td>Adresse e-mail<font color='red'>*</font></td> <td><input type="text" name="mail_acces" size="68"></td></tr>
						<tr><td>Nom d'utilisateur<font color='red'>*</font></td> <td><input type="text" name="utilisateur_acces" size="68"></td></tr>
						<tr><td>Mot de passe<font color='red'>*</font></td> <td><input type="text" name="password_acces" size="68"></td></tr>						
					</table>
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
			<br>
			<hr></hr>						
				<table>
					<tr>
						<td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td>
						<td >
							<input type="submit" value="Ins&eacute;rer le nouvel acc&egrave;s"></form>
						</td>
						<td align="right">
							<form method="POST" action="gestion_droits.php">
							<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente"></form>
						</td>
					</tr>
				</table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>