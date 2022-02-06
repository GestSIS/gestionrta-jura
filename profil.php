<?php
include "connexion.php";
// initialise la session
session_start();
if(isset($_SESSION["login"]))
{		
	// requête qui sélectionne l'id de l'accès en fonction de l'utilisateur connecté
	$selectID_utilisateur = mysqli_query($GLOBALS["___mysqli_ston"], 
			"SELECT ID_acces 
			FROM tb_acces 
			WHERE utilisateur_acces = '".$_SESSION["login"]."'");
	$lineSelectRequeteInterface = mysqli_fetch_array($selectID_utilisateur);
	$ID_acces = $lineSelectRequeteInterface ['ID_acces'];
	// echo "id accès = $ID_acces"; // testé OK
	// echo "id accès : $ID_acces id org : '".$_SESSION["ID_org"]."'"; // testé OK !

	// requête qui sélectionne les données de l'utilisateur connecté
	$selectAcces = mysqli_query($GLOBALS["___mysqli_ston"], 
		"SELECT nom_org, nom_acces, prenom_acces, utilisateur_acces, password_acces, mail_acces 
		FROM tb_acces, tb_organisation 
		WHERE FK_ID_org_acces = ID_org
		AND	FK_ID_org_acces = '".$_SESSION["ID_org"]."'
		AND ID_acces = '".$ID_acces."'");
	$lineselectAcces = mysqli_fetch_array($selectAcces);

	$nom_org = $lineselectAcces ['nom_org'];
	$nom_acces = $lineselectAcces ['nom_acces'];
	$prenom_acces = $lineselectAcces ['prenom_acces'];
	$utilisateur_acces = $lineselectAcces ['utilisateur_acces'];
	$mail_acces = $lineselectAcces ['mail_acces'];

	// Action 'profil.php?enregistrer' depuis la page profil.php
	if (isset ($_GET["enregistrer"]))
	{
		$mail_utilisateur = $_POST['mail_utilisateur'];
		$utilisateur = $_POST['utilisateur'];
		$password_nouveau = $_POST['password_nouveau'];
		$password_confirmation = $_POST['password_confirmation'];
		//echo "mail $mail_utilisateur";
		//echo "utilisateur $utilisateur";
		//echo "password_nouveau $password_nouveau";
		//echo "password_confirmation $password_confirmation";	
		// boucle qui compare que le nouveau mot de passe et la confirmation du mot de passe sont bien identiques
		if ($password_nouveau != $password_confirmation || $password_nouveau == "" || $password_confirmation == "")
		{
			//echo "<font color='red'>mot de passe incorrect ! R&eacute;essayer </font>";
			echo"<script language=\"javascript\">";
			echo"alert('Mot de passe incorrect ! Réessayer')";
			echo"</script>";
		}
		else
		{			
			if ($password_nouveau == $password_confirmation)
			{
				$selectUtilisateur_existe = 
				"SELECT ID_acces 
				FROM tb_acces 
				WHERE utilisateur_acces = '$utilisateur'";
				$resultatselectUtilisateur_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectUtilisateur_existe);
				$lineresultatselectUtilisateur_existe = mysqli_fetch_array($resultatselectUtilisateur_existe);
				$utilisateur_existe = $lineresultatselectUtilisateur_existe ['ID_acces'];
				//echo "utilisateur existe $utilisateur_existe"; //testé ok
				$selectPassword_existe = 
				"SELECT ID_acces 
				FROM tb_acces 
				WHERE password_acces = CONCAT('*', UPPER(SHA1(UNHEX(SHA1('$password_nouveau')))))";
				$resultatselectPassword_existe = mysqli_query($GLOBALS["___mysqli_ston"], $selectPassword_existe);
				$lineresultatselectPassword_existe = mysqli_fetch_array($resultatselectPassword_existe);
				$password_existe = $lineresultatselectPassword_existe ['ID_acces'];
				//echo "password existe $password_existe"; //testé ok
				if ($utilisateur_existe == "" && $password_existe ==  "" || $utilisateur_existe == $ID_acces && $password_existe ==  "")
				{
					$updateUtilisateur = mysqli_query($GLOBALS["___mysqli_ston"], 
						"UPDATE tb_acces 
						SET utilisateur_acces='$utilisateur', password_acces=CONCAT('*', UPPER(SHA1(UNHEX(SHA1('$password_nouveau'))))), mail_acces='$mail_utilisateur' 
						WHERE ID_acces = '".$ID_acces."'");
					mysqli_query($GLOBALS["___mysqli_ston"], "COMMIT");
					header("location: index.php");
					exit;
				}
				else
				{
					echo"<script language=\"javascript\">";
					echo"alert('Cet utilisateur ou ce mot de passe existe déjà !')";
					echo"</script>";
				}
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
		<link href="styles/styles_autre.css" rel="stylesheet" />		
	</head>
	<body>
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone de contenu-->
			<section>
				<h2>Mon profil</h2>
				<br>
				<font color='red'>* Pour modifier ces données, veuillez vous adresser directement au bureau RTA</font>
				<br><br><br>
				<form method="POST" action="profil.php?enregistrer">					
					<table border="0">
						<?php
							// la propriété readonly='readonly' permet de vérouiller le champ organisation 
							echo "<tr><td>Organisation<font color='red'>*</font></td> <td><input type='text' name='org_utilisateur' size='68' value='$nom_org' readonly='readonly'></td></tr>";
							echo "<tr><td>Nom<font color='red'>*</font></td> <td><input type='text' name='nom_utilisateur' size='68' value='$nom_acces' readonly='readonly'></td></tr>";
							echo "<tr><td>Pr&eacute;nom<font color='red'>*</font></td> <td><input type='text' name='prenom_utilisateur' size='68' value='$prenom_acces' readonly='readonly'></td></tr>";
							echo "<tr><td>Adresse mail</td> <td><input type='text' name='mail_utilisateur' size='68' value='$mail_acces'></td></tr>";
							echo "<tr><td></td></tr>";
							echo "<tr><td>Nom d''utilisateur</td> <td><input type='text' name='utilisateur' size='68' value='$utilisateur_acces'></td></tr>";
							echo "<tr><td></td></tr>";	
							echo "<tr><td><h2>Mot de passe</h2></td></tr>";		
							echo "<tr><td></td></tr>";								
							echo "<tr><td>Mot de passe</td> <td><input type='password' name='password_nouveau' size='68'></td></tr>";
							echo "<tr><td>Confirmer le mot de passe</td> <td><input type='password' name='password_confirmation' size='68'></td></tr>";
						?>
					</table>				
			</section><!--FIN de contenu-->				
			<!--création zone pied de page-->
			<footer>
				<hr></hr>
					<table align='right'>
						<tr>
							<td></td>
							<td></td>
							<td></td>
							<td></td>
							<td align="right">
								<input type="submit" value="Enregistrer les modifications"></form>
							</td>			
							<td align="right">
								<form method="POST" action="accueil.php">
									<input type="submit" value="Retour &agrave; la page d'accueil">
								</form>
							</td>
						</tr>
					</table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>