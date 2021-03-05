<?php
//header('Content-Type: text/html; charset=UTF-8');
//Inclusion des librairies
// dirname envoie le chemin parent d'un chemin représentant un fichier ou un dossier (ici connexion.php et fonctions.php).
include dirname(__FILE__).'/../connexion.php';
include dirname(__FILE__).'/fonctions.php';
//session_start();	

if (!isset($_SERVER['PHP_AUTH_USER'])) 
		{
			header('WWW-Authenticate: Basic realm="My Realm"');
			header('HTTP/1.0 401 Unauthorized');
			echo $_SERVER['PHP_AUTH_USER'];
			exit;
		} 
		else 
		{
			if ($_SERVER['PHP_AUTH_USER'] == '')
			{
  			echo "<font color=\"#ff0000\">[CNX]KO</font><br /><hr />";
				echo "Pas de nom d'utilisateur ! <br />";
				exit();
			} 
			else 
			{
				/*
				echo "<p>Bonjour, {$_SERVER['PHP_AUTH_USER']}.</p>";
				echo "<p>Votre mot de passe est {$_SERVER['PHP_AUTH_PW']}.</p>";
				*/
				
				$utilisateur = $_SERVER['PHP_AUTH_USER'];
				$password = $_SERVER['PHP_AUTH_PW'];
				/*
				echo "utilisateur :$utilisateur <br />";
				echo "password :$password <br />";
				*/
				// requête qui compte le nombre d'utilisateur de la table tb_acces
				$requeteutilisateurexist = 
					"SELECT COUNT(*) AS nbreutilisateur,
					FK_ID_org_acces as IdSIS, 
					concat(nom_acces, ' ', prenom_acces) as NomPrenom
					FROM tb_acces 
					WHERE utilisateur_acces = '$utilisateur' 
					AND password_acces = PASSWORD('$password')"; // la fonction PASSWORD permet de se loguer en cryptant le mot de passe
				$resultatSelectRequeteutilisateurexist = mysqli_query($GLOBALS["___mysqli_ston"], $requeteutilisateurexist);
				$lineSelectRequeteutilisateurexist = mysqli_fetch_array($resultatSelectRequeteutilisateurexist);
				$nbreutilisateur = $lineSelectRequeteutilisateurexist ['nbreutilisateur'];
				$ID_org          = $lineSelectRequeteutilisateurexist ['IdSIS'];
				$NomPrenom       = $lineSelectRequeteutilisateurexist ['NomPrenom'];
				/*
				echo "nombre utilisateur est : $nbreutilisateur <br />";
				echo "Id Organisation : $ID_org <br /><hr />";
				*/
			}
		}
?>
<html>
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
	</head>	
	<body>
		<?php
/*
		$url = 'http://gigon:rta@rta.gestsis.ch/gestionRtaJura/interfaceXML/transfert.php'; 
		if ($url === unparse_url(parse_url($url))) 
		{
		  echo "ça fonctionne!\n";
		}

		function unparse_url($parsed_url) 
		{
		  $user     = isset($parsed_url['user']) ? $parsed_url['user'] : '';
		  $pass     = isset($parsed_url['pass']) ? ':' . $parsed_url['pass']  : '';
		  return "$user$pass";
		}
*/		
		/* 
		 * Vérification des paramètres
		 */
		//echo phpinfo();
		//exit;
		if($nbreutilisateur == 1)
		{
			echo "<font color=\"#00ff00\">[CNX]OK</font><br /><hr />";
			echo "Utilisateur : $NomPrenom<br />";

			// Chemin final du fichier
			$chemin = 'upload/'.$_FILES['fichier']['name'];
			// chemin du fichier pour tester l'interface
			// $chemin = 'upload/MAJ-CET-20141006-224302.xml';
			$chemin = 'upload/MAJ-CET-ID_Org-'.$ID_org.'.xml';
			
			// chemin temporaire du fichier 
			$chemintemp = $_FILES['fichier']['tmp_name'];
			/*
			echo " chemin temp  est : $chemintemp <br />";
			echo " chemin final est : $chemin <br />";
			*/
			
			if(!is_uploaded_file($chemintemp))		// On enregistre temporairement
			{
				echo "<hr />";
				echo 'Fichier introuvable sur le r&eacute;pertoire temporaire du serveur !<br />';
			}
			else 
			{
				if(file_exists('upload/'.$chemin))	// Si le fichier existe déjà ...
				{
					//if(!move_uploaded_file($chemintemp, 'upload/'.$chemin))		// Alors Déplacement Fichier avec ecrasement de l'ancien
					if(!move_uploaded_file($chemintemp, $chemin))		// Alors Déplacement Fichier avec ecrasement de l'ancien
					{
						echo "<hr />";
						echo 'Impossible de d&eacute;placer le fichier !<br />';
					}
					else 
					{
						// echo 'Le Fichier "<b>'.$chemin. '</b>" a &eacute;t&eacute; <b>remplac&eacute;</b> avec succ&egrave;s !</p>';
						// traitement de la fonction avec en paramètre le fichier téléchargé		
						// echo "Traitement <br />";
						traitementFichierXML($chemin, $ID_org);
					}
				} 
				else 
				{
					//if(!move_uploaded_file($chemintemp, 'upload/'.$chemin))		// Sinon Déplacement Fichier
					if(!move_uploaded_file($chemintemp, $chemin))		// Sinon Déplacement Fichier
					{
						echo "<hr />";
						echo 'Impossible de d&eacute;placer le fichier !<br />';
					} 
					else 
					{
						// echo 'Ajout du fichier "<b>'.$chemin. '</b>" r&eacute;ussi !</p>';
						// traitement de la fonction avec en paramètre le fichier téléchargé		
						// echo "Traitement <br />";
						traitementFichierXML($chemin, $ID_org);
					}
				}
			}
			// Déplacement du fichier (si le fichier existe déjà il sera écrasé)
			//move_uploaded_file($_FILES['fichier']['tmp_name'],$chemin);				

			// redirection sur la page accueil.php		
			// header("location: '/../accueil.php'");
			// exit;
		}
		else
		{
			echo "<font color=\"#ff0000\">[CNX]KO</font><br /><hr />";
			echo "Utilisateur : $utilisateur<br /><hr />";
			echo "Erreur !<br />";
			echo "Utilisateur inconnu ou mauvais mot de passe !<br />";
			echo "<hr />";
			echo "<font color=\"#ff0000\">[TRS]KO</font><br /><hr />";
		}
		?>
	</body>
</html>