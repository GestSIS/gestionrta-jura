<?php
include "connexion.php";
session_start();
if(isset($_SESSION["login"]))
{	
	// Action 'modifier_acces.php?modifier' depuis la page modifier_acces.php
	if (isset ($_GET["modifier_acces"]))
	{
		// récupération d'ID de l'accès à modifier depuis page modifier_acces.php (champ hidden)
		$ID_acces = $_POST["ID_acces"];		
		// récupération des variables à modifier depuis modifier_acces.php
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
		// echo "$utilisateur_existe";
		if ($password_acces == "")
		{
			echo"<script language=\"javascript\">";
			echo"alert('Vous devez saisir le mot de passe !')";
			echo"</script>";
		}
		else
		{
			if ($utilisateur_existe == "" || $ID_acces == $utilisateur_existe)
			{
				// requête qui modifie l'accès
				$updateAcces = mysqli_query($GLOBALS["___mysqli_ston"], 
					"UPDATE tb_acces
					SET nom_acces='$nom_acces', prenom_acces='$prenom_acces', utilisateur_acces='$utilisateur_acces', 
					password_acces=CONCAT('*', UPPER(SHA1(UNHEX(SHA1('$password_acces'))))), mail_acces='$mail_acces', categorie_acces='$categorie_acces', remarque_acces='$remarque_acces', FK_ID_org_acces='$ID_org'
					WHERE ID_acces='$ID_acces'");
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
	// récupération d'ID de l'accès à modifier depuis la page gestion_droits.php
	$ID_acces = $_POST["ID_acces_modifier"];
	// echo "id de l'acces recuperer depuis gestion_droits.php = $ID_acces "; // testé OK !
	// requête qui selectionne l'accès à modifier testé Ok !
	$selectAcces = mysqli_query($GLOBALS["___mysqli_ston"],  
		"SELECT nom_acces, prenom_acces, utilisateur_acces, password_acces, mail_acces, categorie_acces, remarque_acces, ID_org, nom_org
		FROM tb_acces, tb_organisation
		WHERE ID_acces = '$ID_acces'
		AND ID_org = FK_ID_org_acces");
	$lineselectAcces = mysqli_fetch_array($selectAcces);
	$nom_acces = $lineselectAcces ['nom_acces'];
	$prenom_acces = $lineselectAcces ['prenom_acces'];
	$utilisateur_acces = $lineselectAcces ['utilisateur_acces'];
	$password_acces = $lineselectAcces ['password_acces'];
	$mail_acces = $lineselectAcces ['mail_acces'];
	$categorie_acces = $lineselectAcces ['categorie_acces'];
	$remarque_acces = $lineselectAcces ['remarque_acces'];
	$ID_org = $lineselectAcces ['ID_org'];
	$nom_org = $lineselectAcces ['nom_org'];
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
				<h2>Modifier un acc&egrave;s</h2>
				<font color='red'>* champs obligatoires</font>
				<br><br>
				<form method="POST" action="modifier_acces.php?modifier_acces">
					<table border="0">
						<tr><td>Cat&eacute;gorie d'acc&egrave;s</td> 
							<td>
                            	<select name="categorie_acces">
								<?php 							
                                    if($categorie_acces=='Bureau RTA')
									{
										echo "<option selected>Bureau RTA</option>";
										echo "<option>Responsable SIS</option>";
									}
									else
									{
										echo "<option>Bureau RTA</option>";
										echo "<option selected>Responsable SIS</option>";
									}			
                                ?>
                                </select></td> 
						</tr>
						<tr><td>Nom</td> <td><input type="text" name="nom_acces" size="68" value="<?php echo $nom_acces ?>"></td></tr>
						<tr><td>Pr&eacute;nom</td> <td><input type="text" name="prenom_acces" size="68" value="<?php echo $prenom_acces ?>"></td></tr>
						<?php
						// liste déroulante qui affiche l'organisation actuelle en 1er et les autres ensuite en évitant d'afficher 2x l'organisation sélectionnée (!=)
							echo "<tr><td>Organisation</td> 
								<td>
									<select name='ID_org'>
									<option value='$ID_org'>$nom_org</option>";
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
						<tr><td>Remarque</td> <td><input type="text" name="remarque_acces" size="68" value="<?php echo $remarque_acces ?>"></td></tr>
						<tr><td>Adresse e-mail</td> <td><input type="text" name="mail_acces" size="68" value="<?php echo $mail_acces ?>"></td></tr>
						<tr><td>Nom d'utilisateur</td> <td><input type="text" name="utilisateur_acces" size="68" value="<?php echo $utilisateur_acces ?>"></td></tr>
						<tr><td>Mot de passe<font color='red'>*</font></td> <td><input type="password" name="password_acces" size="68"></td></tr>						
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
								<input type="submit" value="Actualiser l'acc&egrave;s">
								<!--Champ caché permettant d'envoyer ID de l'accès à modifier à la page modifier_acces.php-->
								<input type="hidden" name="ID_acces" value="<?php echo $ID_acces ?>"> 
							</form></td>				
								<td align="right"><form method="POST" action="gestion_droits.php">
								<input type="submit" value="Retour &agrave; la page pr&eacute;c&eacute;dente">
							</form></td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>