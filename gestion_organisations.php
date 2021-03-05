<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<!--Titre de l'application dans barre de titre-->
		<title>GestionRTA-Jura</title>
		<!--lien avec feuille de style CSS-->
		<link href="styles/styles_accueil.css" rel="stylesheet" />		
	</head>	
	<body>	
		<div id="bloc_page">
			<?php include("entete.php"); ?>	
			<!--création zone section-->
			<section>
				<h2>Gestion des organisations</h2>
				<hr color='red'></hr>
					<table align='right'><tr>			
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br><br>
				<?php				
				include "connexion.php";
				session_start();
				if(isset($_SESSION["login"]))
				{	
					// requête qui sélectionne toutes les organisations pour les placer dans un tableau
					$selectOrganisations = "SELECT ID_org, nom_org, type_org FROM tb_organisation ORDER BY nom_org";
					$resultatSelectOrganisations = mysqli_query($GLOBALS["___mysqli_ston"], $selectOrganisations);
					
					echo "<br>";
					echo "<table border CELLSPACING=0 width=900px>";
					echo "<tr><td colspan=2 bgcolor='#585858' style=color:white height=40><b>Liste des organisations</b>";
					echo "<form method='POST' action='inserer_organisation.php'>";
					echo "<td colspan=4 bgcolor='#585858' align='right'><input type='submit' value='Ins&eacute;rer une organisation'></td>";
					echo "</form>";
					echo "<tr>"; 
					echo "<th>Nom</th>";
					echo "<th>Type</th>";
					echo "<th colspan=3>Traitement</th>";
					echo "</tr>";
					
					while ($lineSelectOrganisations = mysqli_fetch_array($resultatSelectOrganisations))
					{
						$ID_org = $lineSelectOrganisations ['ID_org'];
						$nom_org = $lineSelectOrganisations ['nom_org'];
						$type_org = $lineSelectOrganisations ['type_org'];
						
						echo "<tr>";
						echo "<td>$nom_org</td>";
						echo "<td>$type_org</td>";
						echo "<form method='POST' action='visualiser_organisation.php'>";
						echo "<td align='right'><input type='submit' value='Visualiser'></td>";
						echo "<input type='hidden' name='ID_org_visualiser' value='$ID_org'>"; // champ caché permettant de récupérer l'ID de l'organisation à modifier
						echo "</form>";
						echo "<form method='POST' action='enconstruction.php'>";
						echo "<td align='right'><input type='submit' value='Modifier'></td>";
						echo "<input type='hidden' name='ID_org_modifier' value='$ID_org'>"; // champ caché permettant de récupérer l'ID de l'organisation à modifier
						echo "</form>";
						echo "<form method='POST' action='supprimer_organisation.php'>";
						echo "<td align='right'><input type='submit' value='Supprimer'></td>";
						echo "<input type='hidden' name='ID_org_supprimer' value='$ID_org'>"; // champ caché permettant de récupérer l'ID de l'organisation à supprimer
						echo "</form>";
						echo "</td>";
						echo "</tr>";
					}					
					echo "</table>";
				}
				else
				{
					header("location: erreur.php");
					exit;
				} 
				?>
			</section><!--FIN de section-->
			<!--création zone pied de page-->
			<footer>
				<br>
				<hr color='red'></hr>
					<table align='right'><tr>
						<td></td>
						<td></td>
						<td></td>				
						<td align="right">
							<form method="POST" action="accueil.php">
							<input type="submit" value="Retour &agrave; la page d'accueil">
							</form>
						</td>
					</tr></table>
				<br>		
			</footer><!--FIN de pied de page-->			
		</div>
	</body>
</html>