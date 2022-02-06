<?php
// coding: utf-8
//********************************************************
//*                                                      *
//*              (c) 2007 by MfxSoftware                 *
//*                                                      *
//*                                                      *
//*    |  OOO  |   |   |   O      OOOOOOOOO       O      *
//*    |O | | O|   |   |  OO    OOO        O    O        *
//*    O  | |  O   |   | O O   O O          O O          *
//*    O  | |  O   |   |O  O OO  OOOOO      OO           *
//*    |  | |  O   |   O   OO    O         O  O          *
//*    |  | |  |O  |  O|   O    O        O     O         *
//*    |  | |  |  OOO  |   O    O      O        OOOOO    *
//*                                                      *
//*                                                      *
//*                Marius  Froidevaux                    *
//*                 CH-2800 Delémont                     *
//*                                                      *
//*            http://www.mfxsoftware.ch                 *
//*                                                      *
//********************************************************
//**** Projet ********************************************
//********************************************************
//*                                                      *
//* Nom :         MfxSoftware                            *
//* URL :         http://www.mfxsoftware.ch              *
//* Description : Site internet de MfxSoftware           *
//*                                                      *
//********************************************************
//**** Fichier *******************************************
//********************************************************
//*                                                      *
//* Description : test envoi RTA                         *
//*                                                      *
//********************************************************


$uploadfile="test.xml";
$ch = curl_init("http://rta.gestsis.ch/gestionRtaJura/interfaceXML/transfert.php");  
$username="gigon";
$password="rta";

curl_setopt($ch, CURLOPT_POSTFIELDS, array('fichier'=>"@$uploadfile"));
curl_setopt($ch, CURLOPT_USERPWD, $username.":".$password);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
$postResult = curl_exec($ch);
curl_close($ch);
echo $postResult;

echo "test";

?>