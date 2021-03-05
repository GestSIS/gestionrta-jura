<?php
include "../connexion.php";
session_start();
if(isset($_SESSION["login"]))
{
	/*function upload_fichiers($nom_fichier, $destination, $extension, $taille_fichier, $chemin_fichier){ 	
		 // Taille maximale de l'upload 
		$taille_maxi = 1000000000;
		$extensions = array('.doc', '.docx', '.xls', '.xlsx', '.pdf');	
		//Début des vérifications de sécurité...
		if(!in_array($extension, $extensions)) //Si l'extension n'est pas dans le tableau
		{
			 $erreur = $extension.'<font color="red">Vous devez t&eacute;l&eacute;charger un fichier de type doc, docx, xls, xlsx, pdf ou txt !</font>';
		}
		if($taille_fichier>$taille_maxi)
		{
			 $erreur = '<font color="red">Le fichier est trop gros !</font>';
		}
		if(!isset($erreur)) //S'il n'y a PAS d'erreur, on upload
		{
			 //On formate le nom du fichier ici...
			 $nom_fichier = strtr($nom_fichier, 
				  'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÒÓÔÕÖÙÚÛÜÝàáâãäåçèéêëìíîïðòóôõöùúûüýÿ', 
				  'AAAAAACEEEEIIIIOOOOOUUUUYaaaaaaceeeeiiiioooooouuuuyy');
			 $nom_fichier = preg_replace('/([^.a-z0-9]+)/i', '-', $nom_fichier);
			 if(move_uploaded_file($chemin_fichier, $destination . $nom_fichier)) //Si la fonction renvoie TRUE, c'est que ça a fonctionné...
			 {
				  //echo "chemin_fichier $chemin_fichier";
				  //echo "destination_nom_fichier ".$destination . $nom_fichier;
				  echo '<font color="red">t&eacute;l&eacute;chargement effectu&eacute; avec succ&egrave;s !</font>';
			 }
			 else //Sinon (la fonction renvoie FALSE).
			 {
				  echo '<font color="red">Echec de t&eacute;l&eacute;chargement !</font>';
			 }
		}
		else
		{
			 echo $erreur;
		}
	}*/
	function GetExtensionName($File, $Dot)
	{
	  if ($Dot == true) { $Ext = strtolower(substr($File, strrpos($File, '.')));}
	  else                     { $Ext = strtolower(substr($File, strrpos($File, '.') + 1));}
	  return $Ext;
	}
	if (isset ($_GET["upload"]))
	{
		$ID_org = $_POST['ID_org'];
		$type_fichier = $_POST['type_fichier'];
		$maintenant=date("Y-m-d H:i:s",time());	
		$destination = "./telechargement/";
		$taille_fichier = $_FILES['doc_cdmt']['size'];
		$chemin_fichier = $_FILES['doc_cdmt']['tmp_name'];
		$nom_fichier = basename($_FILES['doc_cdmt']['name']);
		$extension = GetExtensionName($nom_fichier, true);// echo "org $ID_org type fichier $type_fichier date $maintenant"; // testé OK !
		//echo "fichier $fichier<br>extention $extension";	
		//upload_fichiers($nom_fichier, $destination, $extension, $taille_fichier, $chemin_fichier);
		 // Taille maximale de l'upload 
		$taille_maxi = 1000000000;
		$extensions = array('.doc', '.docx', '.xls', '.xlsx', '.pdf');	
		//Début des vérifications de sécurité...
		if(!in_array($extension, $extensions)) //Si l'extension n'est pas dans le tableau
		{
			 //$erreur = '<font color="red">Vous devez t&eacute;l&eacute;charger un fichier de type doc, docx, xls, xlsx, pdf ou txt !</font>';
			echo"<script language=\"javascript\">";
			echo"alert('Vous devez télécharger un fichier de type doc, docx, xls, xlsx, pdf ou txt !')";
			echo"</script>";
		}
		if($taille_fichier>$taille_maxi)
		{
			//$erreur = '<font color="red">Le fichier est trop gros !</font>';
			echo"<script language=\"javascript\">";
			echo"alert('Le fichier est trop gros !')";
			echo"</script>";
			 
		}
		if(!isset($erreur)) //S'il n'y a PAS d'erreur, on upload
		{
			//On formate le nom du fichier ici...
			/*$nom_fichier = strtr($nom_fichier, 
			  'ÀÁÂÃÄÅÇÈÉÊËÌÍÎÏÒÓÔÕÖÙÚÛÜÝàáâãäåçèéêëìíîïðòóôõöùúûüýÿ', 
			  'AAAAAACEEEEIIIIOOOOOUUUUYaaaaaaceeeeiiiioooooouuuuyy');
			$nom_fichier = preg_replace('/([^.a-z0-9]+)/i', '-', $nom_fichier);*/
			// Si le fichier de destination existe déjà, il sera écrasé
			if(move_uploaded_file($chemin_fichier, $destination . $nom_fichier)) //Si la fonction renvoie TRUE, c'est que ça a fonctionné...
			{
				//echo "chemin_fichier $chemin_fichier";
				//echo "destination_nom_fichier ".$destination . $nom_fichier;
				// echo '<font color="red">t&eacute;l&eacute;chargement effectu&eacute; avec succ&egrave;s !</font>';
				//echo"<script language=\"javascript\">";
				//echo"alert('téléchargement effectué avec succès !')";
				//echo"</script>";
				$result=mysqli_query($GLOBALS["___mysqli_ston"], "
					INSERT INTO tb_fichier (date_fichier, url_fichier, type_fichier, FK_ID_org_fichier) 
					VALUES ('".$maintenant."', '".$nom_fichier."', '".$type_fichier."', '".$ID_org."')");
				mail('christine.gigon@jura.ch', 'GestionRTA-Jura', 'Le Bureau RTA a effectué des mise à jour dans GestionRTA-Jura');
				header("location: consulter_bureauRTA.php");
				exit;				
			}
			else
			{
			echo "ce fichier exite déjà !";
			}
		}
		else //Sinon (la fonction renvoie FALSE).
		{
			//echo '<font color="red">Echec de t&eacute;l&eacute;chargement !</font>';
			echo"<script language=\"javascript\">";
			echo"alert('Echec de téléchargement !')";
			echo"</script>";
		}
	}
	else
	{
		 echo $erreur;
	}
	//$result=mysql_query("INSERT INTO tb_fichier (date_fichier, url_fichier, type_fichier, FK_ID_org_fichier) VALUES ('".$maintenant."', '".$nom_fichier."', '".$type_fichier."', '".$ID_org."')");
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
		<link href="../styles/styles_autre.css" rel="stylesheet" />		
	</head>
	<body>		
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone contenu-->
			<section>
				<h2>Téléchargement de fichiers</h2>
				<br>
					<form enctype="multipart/form-data" action="fichier.php?upload" method="post">
					<table border=0>
						<tr><td>Organisation</td>
							<td><select name="ID_org"><option value="null" selected='selected'>(Aucun)</option>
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
							</select></td>
						</tr>
						<tr><td>Type de document</td>
							<td><select name="type_fichier">
								<option>(Aucun)</option>
								<option>Document de commandement</option>
                <option>Commune</option>
								<option>Dispositif</option>
								<option>Transport eau</option>
								<option>Détection incendie</option>
							</select></td>	
						</tr>
						<tr>
							<td>Fichier</td>
							<td>
								<input type="hidden" name="MAX_FILE_SIZE" value="1000000000" />
								<input type="file" name="doc_cdmt" /> <!--affiche le bouton Choisissez un fichier-->	
							</td>
						</tr>
					</table>
			<br><br>	
			</section><!--FIN de contenu-->			
			<!--création zone pied de page-->
			<footer>
				<hr color="red"></hr>
					<table align='right'>
						<tr>
							<td></td>
							<td></td>
							<td></td>
							<td align="right"><input type="submit"> <!--affiche le bouton Valider--></form></td>
							<td align="right"><form method="POST" action="../accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil"></form></td>
						</tr>
					</table>
				<br>		
			</footer><!--FIN de pied de page-->
		</div>
	</body>
</html>

