<?php
	include "connexion.php";
	session_start();
	$_SESSION["ID_org"];
	$_SESSION["nom_acces"];
	$_SESSION["prenom_acces"];
?>
<!DOCTYPE html>
<html>
	<!--zone entête-->
	<header>
		<table border="0">
			<tr>
				<td width='450px'><img SRC="image/logo_ECA.png"></td>
				<td width='450px'><h1>&nbsp;GestionRTA-Jura</h1></td>
			</tr>
			<tr>
				<td width='450px'></td>			
				<td width='450px'>			
				<?php
				// requête qui permet d'afficher l'organisation et la personne loguée
				$SelectOrganisation = 
					"SELECT nom_org 
					FROM tb_organisation 
					WHERE ID_org = '".$_SESSION["ID_org"]."'";
				$resultSelectOrganisation = mysqli_query($GLOBALS["___mysqli_ston"], $SelectOrganisation);						
				$lineSelectOrganisation = mysqli_fetch_array($resultSelectOrganisation);
				$nom_org = $lineSelectOrganisation ["nom_org"];
				$nom_acces = $_SESSION["nom_acces"];
				$prenom_acces = $_SESSION["prenom_acces"];		
				echo "Organisation : $nom_org - $nom_acces $prenom_acces";						
				?>
				</td> 
			</tr>				
		</table>
	</header><!--FIN entête-->
</html>