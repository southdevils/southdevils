<?php

include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 

	foreach ($_REQUEST as $varname => $value)
	$formVars[$varname] = $value;
	$spielID = $formVars['SpielID']; //kennzeichnet die ID des Spiels für die Suche nach Statistiken dieser Teams

				
	$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);								 
	if (mysqli_connect_errno()) 
	{
	  echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	  exit;
	}
	
	$DBConn2 = new MySQLi($hostname, $username, $password, $databasename);								 
	if (mysqli_connect_errno()) 
	{
	  echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	  exit;
	}


	
	$DFB = false;
	$DFB = $formVars["DFB"]; //Wenn DFB-Pokal-Spiel
	
	if ($DFB == true)
	{
		//Ermittelt alle Daten zum ausgewählten Spiel im DFB-Pokal für weitere Suchen
		$SQL1 = SQL_getSpielStatistikFromSpielIDundWettbewerb($spielID, "DFB");
	}
	else
	{
		//Ermittelt alle Daten zum ausgewählten Spiel für weitere Suchen
		$SQL1 = SQL_getSpielStatistikFromSpielIDundWettbewerb($spielID, "Liga");
	}
	
	$Heim_Team = "";
	$Ausw_Team = "";
	
	if ($stmt1 = $DBConn1->prepare($SQL1)) 
	{
	    $stmt1->execute(); /* execute statement */
	    $stmt1->bind_result($spielID, $spieltag, $datum, $uhrzeit, $heim_team, $ausw_team, $heim_tore, $ausw_tore, $saison, $wettbewerb, $heim_team_id, $ausw_team_id, $heim_tore_90, $ausw_tore_90, $bemerkung, $liga, $gruppe, $OpenDBID ); /* bind result variables */
	    while ($stmt1->fetch())/* fetch values */ 
	    {
			$Heim_Team = $heim_team;
			$Ausw_Team = $ausw_team;	
	    }
	}

?>
<?  
					
		//Alle Spiele der Liga-Historie abfragen dieser beiden Teams
				//initialisierung der Bilanz-Variablen
		$HeimSiege = 0;
		$AuswSiege = 0;
		$UE = 0;
		$HeimTeamsiege = 0;
		$AuswTeamsiege = 0;
		$TeamUE = 0;
		$HeimTore = 0;
		$AuswTore = 0;
		$HeimTeamTore = 0;
		$AuswTeamTore = 0;
		
		$HeimSiege2 = 0;
		$AuswSiege2 = 0;
		$UE2 = 0;
		$HeimTeamsiege2 = 0;
		$AuswTeamsiege2 = 0;
		$TeamUE2 = 0;
		$HeimTore2 = 0;
		$AuswTore2 = 0;
		$HeimTeamTore2 = 0;
		$AuswTeamTore2 = 0;
		
		$HeimSiege_dfb = 0;
		$AuswSiege_dfb = 0;
		$UE_dfb = 0;
		$HeimTeamsiege_dfb = 0;
		$AuswTeamsiege_dfb = 0;
		$TeamUE_dfb = 0;
		$HeimTore_dfb = 0;
		$AuswTore_dfb = 0;
		$HeimTeamTore_dfb = 0;
		$AuswTeamTore_dfb = 0;
		
		$wettbewerb = "";
		$liga = 0;

		$SQL2 = SQL_getAlleSpieleEinerPaarungFromSaison($Heim_Team, $Ausw_Team);
		if ($stmt2 = $DBConn2->prepare($SQL2)) 
		{
		    $stmt2->execute(); /* execute statement */
		    $stmt2->bind_result($spielID, $spieltag, $datum, $uhrzeit, $heim_team, $ausw_team, $heim_tore, $ausw_tore, $saison, $wettbewerb, $heim_team_id, $ausw_team_id, $heim_tore_90, $ausw_tore_90, $bemerkung, $liga, $gruppe, $openDBID ); /* bind result variables */
		    while ($stmt2->fetch())/* fetch values */ 
		    {
		        if ($wettbewerb == "Liga" or $wettbewerb == "liga") 
						{
							if ($liga == 1)
							{
							
								//Zählt die Siege, Niederlagen und Unentschieden
								if ($heim_team == $Heim_Team AND $heim_tore > $ausw_tore )  //HeimSiege der Heimmannschaft
								{
									$HeimTeamsiege = $HeimTeamsiege + 1; // Siege der Heimmannschaft
									$HeimSiege = $HeimSiege + 1 ; // Siege der Heimmannschaft zu hause
									$HeimTeamTore = $HeimTeamTore + $heim_tore; // Tore der Heimmannschaft
									$HeimTore = $HeimTore + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTeamTore = $AuswTeamTore + $ausw_tore; // Gegentore der Heimmannschaft 
									$AuswTore = $AuswTore + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
								if ($heim_team == $Ausw_Team AND $heim_tore > $ausw_tore ) //HeimSiege der Auswärtsmannschaft
								{
									$AuswTeamsiege = $AuswTeamsiege + 1;
									$HeimTeamTore = $HeimTeamTore + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore = $AuswTeamTore + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($heim_team == $Heim_Team AND $heim_tore == $ausw_tore ) // Unentschieden Heimmannschaft
								{
									$TeamUE = $TeamUE + 1;
									$UE = $UE + 1;
									$HeimTeamTore = $HeimTeamTore + $heim_tore; // Tore der Heimmannschaft
									$HeimTore = $HeimTore + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTeamTore = $AuswTeamTore + $ausw_tore; // Gegentore der Heimmannschaft 
									$AuswTore = $AuswTore + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
								if ($ausw_team == $Heim_Team AND $ausw_tore == $heim_tore ) // Unentschieden Auswärtsmannschaft
								{
									$TeamUE = $TeamUE + 1;
									$HeimTeamTore = $HeimTeamTore + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore = $AuswTeamTore + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($ausw_team == $Heim_Team AND $ausw_tore > $heim_tore )  //Auswärtssiege der Heimmannschaft
								{
									$HeimTeamsiege = $HeimTeamsiege + 1;
									$HeimTeamTore = $HeimTeamTore + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore = $AuswTeamTore + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($ausw_team == $Ausw_Team AND $ausw_tore > $heim_tore ) //Auswärtssiege der Auswärtsmannschaft
								{
									$AuswTeamsiege = $AuswTeamsiege + 1;
									$AuswSiege = $AuswSiege + 1 ;
									$HeimTeamTore = $HeimTeamTore + $heim_tore; // Tore der Heimmannschaft
									$AuswTeamTore = $AuswTeamTore + $ausw_tore; // Gegentore der Heimmannschaft 
									$HeimTore = $HeimTore + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTore = $AuswTore + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
							}
							elseif ($liga == 2)
							{
								//Zählt die Siege, Niederlagen und Unentschieden
								if ($heim_team == $Heim_Team AND $heim_tore > $ausw_tore )  //HeimSiege der Heimmannschaft
								{
									$HeimTeamsiege2 = $HeimTeamsiege2 + 1; // Siege der Heimmannschaft
									$HeimSiege2 = $HeimSiege2 + 1 ; // Siege der Heimmannschaft zu hause
									$HeimTeamTore2 = $HeimTeamTore2 + $heim_tore; // Tore der Heimmannschaft
									$HeimTore2 = $HeimTore2 + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTeamTore2 = $AuswTeamTore2 + $ausw_tore; // Gegentore der Heimmannschaft 
									$AuswTore2 = $AuswTore2 + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
								if ($heim_team == $Ausw_Team AND $heim_tore > $ausw_tore ) //HeimSiege der Auswärtsmannschaft
								{
									$AuswTeamsiege2 = $AuswTeamsiege2 + 1;
									$HeimTeamTore2 = $HeimTeamTore2 + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore2 = $AuswTeamTore2 + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($heim_team == $Heim_Team AND $heim_tore == $ausw_tore ) // Unentschieden Heimmannschaft
								{
									$TeamUE2 = $TeamUE2 + 1;
									$UE2 = $UE2 + 1;
									$HeimTeamTore2 = $HeimTeamTore2 + $heim_tore; // Tore der Heimmannschaft
									$HeimTore2 = $HeimTore2 + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTeamTore2 = $AuswTeamTore2 + $ausw_tore; // Gegentore der Heimmannschaft 
									$AuswTore2 = $AuswTore2 + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
								if ($ausw_team == $Heim_Team AND $ausw_tore == $heim_tore ) // Unentschieden Auswärtsmannschaft
								{
									$TeamUE2 = $TeamUE2 + 1;
									$HeimTeamTore2 = $HeimTeamTore2 + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore2 = $AuswTeamTore2 + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($ausw_team == $Heim_Team AND $ausw_tore > $heim_tore )  //Auswärtssiege der Heimmannschaft
								{
									$HeimTeamsiege2 = $HeimTeamsiege2 + 1;
									$HeimTeamTore2 = $HeimTeamTore2 + $ausw_tore; // Tore der Heimmannschaft
									$AuswTeamTore2 = $AuswTeamTore2 + $heim_tore; // Gegentore der Heimmannschaft 
								}
								if ($ausw_team == $Ausw_Team AND $ausw_tore > $heim_tore ) //Auswärtssiege der Auswärtsmannschaft
								{
									$AuswTeamsiege2 = $AuswTeamsiege2 + 1;
									$AuswSiege2 = $AuswSiege2 + 1 ;
									$HeimTeamTore2 = $HeimTeamTore2 + $heim_tore; // Tore der Heimmannschaft
									$AuswTeamTore2 = $AuswTeamTore2 + $ausw_tore; // Gegentore der Heimmannschaft 
									$HeimTore2 = $HeimTore2 + $heim_tore; // Tore der Heimmannschaft zu Hause
									$AuswTore2 = $AuswTore2 + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								}
							}
							
						}
						elseif ($wettbewerb == "DFB" or $wettbewerb == "dfb") 
						{
						
							//Zählt die Siege, Niederlagen und Unentschieden
							
							if ($heim_team == $Heim_Team AND $heim_tore > $ausw_tore )  //HeimSiege der Heimmannschaft
							{
								$HeimTeamsiege_dfb = $HeimTeamsiege_dfb + 1; // Siege der Heimmannschaft
								$HeimSiege_dfb = $HeimSiege_dfb + 1 ; // Siege der Heimmannschaft zu hause
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $heim_tore; // Tore der Heimmannschaft
								$HeimTore_dfb = $HeimTore_dfb + $heim_tore; // Tore der Heimmannschaft zu Hause
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft 
								$AuswTore_dfb = $AuswTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								
							}
							if ($heim_team == $Ausw_Team AND $heim_tore > $ausw_tore ) //HeimSiege der Auswärtsmannschaft
							{
								$AuswTeamsiege_dfb = $AuswTeamsiege_dfb + 1;
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $ausw_tore; // Tore der Heimmannschaft
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $heim_tore; // Gegentore der Heimmannschaft 
					
							}
							if ($heim_team == $Heim_Team AND $heim_tore == $ausw_tore ) // Unentschieden Heimmannschaft
							{
								$TeamUE_dfb = $TeamUE_dfb + 1;
								$UE_dfb = $UE_dfb + 1;
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $heim_tore; // Tore der Heimmannschaft
								$HeimTore_dfb = $HeimTore_dfb + $heim_tore; // Tore der Heimmannschaft zu Hause
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft 
								$AuswTore_dfb = $AuswTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
								
							}
							if ($ausw_team == $Heim_Team AND $ausw_tore == $heim_tore ) // Unentschieden Auswärtsmannschaft
							{
								$TeamUE_dfb = $TeamUE_dfb + 1;
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $ausw_tore; // Tore der Heimmannschaft
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $heim_tore; // Gegentore der Heimmannschaft 
					
					
							}
							if ($ausw_team == $Heim_Team AND $ausw_tore > $heim_tore )  //Auswärtssiege der Heimmannschaft
							{
								$HeimTeamsiege_dfb = $HeimTeamsiege_dfb + 1;
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $ausw_tore; // Tore der Heimmannschaft
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $heim_tore; // Gegentore der Heimmannschaft 
							}
							if ($ausw_team == $Ausw_Team AND $ausw_tore > $heim_tore ) //Auswärtssiege der Auswärtsmannschaft
							{
								$AuswTeamsiege_dfb = $AuswTeamsiege_dfb + 1;
								$AuswSiege_dfb = $AuswSiege_dfb + 1 ;
								$HeimTeamTore_dfb = $HeimTeamTore_dfb + $heim_tore; // Tore der Heimmannschaft
								$AuswTeamTore_dfb = $AuswTeamTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft 
								$HeimTore_dfb = $HeimTore_dfb + $heim_tore; // Tore der Heimmannschaft zu Hause
								$AuswTore_dfb = $AuswTore_dfb + $ausw_tore; // Gegentore der Heimmannschaft zu Hause
							}
						}
		    	
		    }
		}

?>			
		<table border="1" class="table">  
		<tr id="tr_Col_DBlue" align="center">
			<td width="15%">&nbsp;</td>
			<td width="30%">Siege <?=utf8_encode($Heim_Team);?></td>
			<td width="15%">Unentschieden</td>
			<td width="30%">Siege <?=utf8_encode($Ausw_Team);?></td>
			<td width="10%">Torverh&auml;ltnis</td>
		</tr>
		<tr id="tr_Col_Blue" align="center">
			<td colspan="5">Statistik 1. Liga</td>
		</tr>
		<tr align="center">
			<td>Bilanz gesamt</td>
			<td><?=$HeimTeamsiege;?></td>
			<td><?=$TeamUE;?></td>
			<td><?=$AuswTeamsiege;?></td>
			<td><?=$HeimTeamTore;?> : <?=$AuswTeamTore;?></td>
		</tr>
 		<tr align="center">
			<td>Heim-Bilanz</td>
			<td><?=$HeimSiege;?></td>
			<td><?=$UE;?></td>
			<td><?=$AuswSiege;?></td>
			<td><?=$HeimTore;?> : <?=$AuswTore;?></td>
		</tr>
		<tr id="tr_Col_Blue" align="center">
			<td colspan="5">Statistik 2. Liga</td>
		</tr>
		<tr align="center">
			<td>Bilanz gesamt</td>
			<td><?=$HeimTeamsiege2;?></td>
			<td><?=$TeamUE2;?></td>
			<td><?=$AuswTeamsiege2;?></td>
			<td><?=$HeimTeamTore2;?> : <?=$AuswTeamTore2;?></td>
		</tr>
 		<tr align="center">
			<td>Heim-Bilanz</td>
			<td><?=$HeimSiege2;?></td>
			<td><?=$UE2;?></td>
			<td><?=$AuswSiege2;?></td>
			<td><?=$HeimTore2;?> : <?=$AuswTore2;?></td>
		</tr>
		<tr id="tr_Col_Blue" align="center">
			<td colspan="5">Statistik DFB-Pokal</td>
		</tr>
		<tr align="center">
			<td>Bilanz gesamt</td>
			<td><?=$HeimTeamsiege_dfb;?></td>
			<td><?=$TeamUE_dfb;?></td>
			<td><?=$AuswTeamsiege_dfb;?></td>
			<td><?=$HeimTeamTore_dfb;?> : <?=$AuswTeamTore_dfb;?></td>
		</tr>
 		<tr align="center">
			<td>Heim-Bilanz</td>
			<td><?=$HeimSiege_dfb;?></td>
			<td><?=$UE_dfb;?></td>
			<td><?=$AuswSiege_dfb;?></td>
			<td><?=$HeimTore_dfb;?> : <?=$AuswTore_dfb;?></td>
		</tr>
		<tr id="tr_Col_Blue" align="center">
			<td colspan="5">Statistik f&uuml;r alle Wettbewerbe</td>
		</tr>
		<tr align="center" id="tr_Col_VLBlue">
			<td>Bilanz f&uuml;r alle</td>
			<td><?=$HeimTeamsiege+$HeimTeamsiege2+$HeimTeamsiege_dfb;?></td>
			<td><?=$TeamUE+$TeamUE2+$TeamUE_dfb;?></td>
			<td><?=$AuswTeamsiege+$AuswTeamsiege2+$AuswTeamsiege_dfb;?></td>
			<td><?=$HeimTeamTore+$HeimTeamTore2+$HeimTeamTore_dfb;?> : <?=$AuswTeamTore+$AuswTeamTore2+$AuswTeamTore_dfb;?></td>
		</tr>
		<tr>
			<th id="tr_Col_Black" colspan="5"><a style="Color:White;" href="javascript:history.back()">zur&uuml;ck zur letzten Seite</a></th>
		</tr>	
	</table>
	
	
	
	<? // Jetzt alle Spiele anzeigen
	?>	
		<P>&nbsp;</P>
		<table border="1" class="table" width="100%">
		<tr>
			<th id="tr_Col_DBlue" colspan="5">Alle Spiele gegeneinander</th>
		</tr>  	
		<tr id="tr_Col_LBlue">
			<th>Datum</th>
			<th>Heim</th>
			<th>Ausw&auml;rts</th>
			<th>Erg.</th>
			<th>Wettbewerb</th>
		</tr>
	<?		
		
	if ($stmt2 = $DBConn2->prepare($SQL2)) 
	{
	    $stmt2->execute(); /* execute statement */
	    $stmt2->bind_result($spielID, $spieltag, $datum, $uhrzeit, $heim_team, $ausw_team, $heim_tore, $ausw_tore, $saison, $wettbewerb, $heim_team_id, $ausw_team_id, $heim_tore_90, $ausw_tore_90, $bemerkung, $liga, $gruppe, $openDBID ); /* bind result variables */
	    while ($stmt2->fetch())/* fetch values */ 
	    {

	    	//Datum in Deutsches Format umwandeln
			$datum = date("d.m.Y", strtotime($datum));
	?>
		<tr>
			<td style="text-align: center;"><?=$datum;?></td>
			<td><?=utf8_encode($heim_team);?></td>
			<td><?=utf8_encode($ausw_team);?></td>
			<td style="text-align: center;"><?=$heim_tore;?> : <?=$ausw_tore;?></td>
	<? 
			if ($wettbewerb == "DFB")
			{
		?>
				<td><?=$wettbewerb;?></td>
		<?	
			}
			else
			{
		?>
				<td><?=$wettbewerb . " (" . $liga . ")";?></td>
		<?	
			}
			
	?>
		</tr>
	<?		
	    }
	}
	?>	
		<tr>
			<th id="tr_Col_Black" colspan="5"><a style="Color:White;" href="javascript:history.back()">zur&uuml;ck zur letzten Seite</a></th>
		</tr>	
	</table>