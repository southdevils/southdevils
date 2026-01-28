<?php


include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 

	foreach ($_REQUEST as $varname => $value)
	$formVars[$varname] = $value;

	
	$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);								 
	$DBConn2 = new MySQLi($hostname, $username, $password, $databasename);
	$DBConn3 = new MySQLi($hostname, $username, $password, $databasename);
	$DBConn4 = new MySQLi($hostname, $username, $password, $databasename);
	if (mysqli_connect_errno()) 
	{
	  echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	  exit;
	}

	$HeimAusw = $formVars["HeimAusw"];	//Anzeige der Heim- oder Auswärts-tabelle
	$Saison = getAktuelleSaison($DBConn1);
	$liga = 1;  
	$wettbewerb = 'Liga';
		
?>
				<table border="1" class="table" style="width: 100%;">
					<tr id="tr_Col_DBlue">
						<th>Platz</th>
						<th>Verein</th>
						<th>Saisons</th>
						<th>Spiele</th>
						<th>Punkte</th>
						<th colspan=2>Tore</th>
						<th>S</th>
						<th>U</th>
						<th>N</th>
					</tr>
<?
					//Alle Vereine der Saison ermitteln
					$SQL1 = SQL_getEwigeTeamsEinerLiga($liga);
					
					//Team-Counter					
					$Teamnummer = 0;

					if ($stmt1 = $DBConn1->prepare($SQL1)) 
					{
					    $stmt1->execute(); /* execute statement */
					    $stmt1->bind_result($Team_Name, $Team_ID); /* bind result variables */
					    while ($stmt1->fetch())/* fetch values */ 
					    {

							//name ermitteln und Counter hochzählen
							$TEAMNAME = utf8_encode($Team_Name);
							$TeamID = $Team_ID;
							$Teamnummer++;
							
							$heimpunkte=0;
							$heimS=0;
							$heimU=0;
							$heimN=0;
							$heimtore=0;
							$heimgegentore=0;
							$auswS=0;
							$auswU=0;
							$auswN=0;
							$auswtore=0;
							$auswgegentore=0;
							$auswpunkte=0;
							$punkte=0;
							
							
					    
							//Anzahl Saisons ermitteln
							$SQL4 = SQL_getAnzahlSaisonsInLiga($TeamID, $liga);
							if ($stmt4 = $DBConn4->prepare($SQL4)) 
							{
								$stmt4->execute(); /* execute statement */
							    $stmt4->bind_result($anzahl_saisons); /* bind result variables */
							    while ($stmt4->fetch())/* fetch values */ 
						    	{
						    		$Saisonzahl = $anzahl_saisons;
						    	}
							}
							
							
							
							
							//Heimspiele auswerten für aktuelles Team
							$SQL2 = SQL_getHeimspiele4Team($TeamID, $liga, "Liga");
							if ($stmt2 = $DBConn2->prepare($SQL2)) 
							{
								$stmt2->execute(); /* execute statement */
							    $stmt2->bind_result($datum, $uhrzeit, $spieltag, $heim_team, $ausw_team, $heim_team_id, $ausw_team_id, $heim_tore, $ausw_tore, $wettbewerb, $saison); /* bind result variables */
							    while ($stmt2->fetch() AND ($HeimAusw <> 'ausw'))/* fetch values */ 
						    	{
						    		// Alle fertigen Spieltage durchlaufen
									if (is_int($heim_tore))
									{
										if ($heim_tore > $ausw_tore) // Siege/UE/Niederlagen ermitteln
											$heimS++;
										else
											if ($heim_tore == $ausw_tore)
												$heimU++;
											else 
												$heimN++;
							
									$heimtore = $heimtore + $heim_tore;
									$heimgegentore = $heimgegentore + $ausw_tore;
									$heimpunkte = $heimS*3 + $heimU;
									
									}
									$lastSaison = $saison;
						    	}			
							}
					
							//Auswärtsspiele auswerten
							$SQL3 = SQL_getAuswaertsspiele4Team($TeamID, $liga, "Liga");
					
							if ($stmt3 = $DBConn3->prepare($SQL3)) 
							{
							    $stmt3->execute(); /* execute statement */
							    $stmt3->bind_result($datum2, $uhrzeit2, $spieltag2, $heim_team2, $ausw_team2, $heim_team_id2, $ausw_team_id2, $heim_tore2, $ausw_tore2, $wettbewerb2, $saison2); /* bind result variables */
							    while ($stmt3->fetch() AND ($HeimAusw <> 'heim'))/* fetch values */ 
						    	{

						    		// Alle fertigen Spieltage durchlaufen
									if (is_int($heim_tore2))
									{	
										if ($heim_tore2 < $ausw_tore2) // Siege/UE/Niederlagen ermitteln
											$auswS++;
										else
											if ($heim_tore2 == $ausw_tore2)
												$auswU++;
											else 			
												$auswN++;

										$auswtore = $auswtore + $ausw_tore2;
										$auswgegentore = $auswgegentore + $heim_tore2;
										$auswpunkte = $auswS*3 + $auswU;

									}
									
									$punkte = $heimpunkte + $auswpunkte;
									$lastSaison = $saison2;
						    	}
							}
					
						//Das Vereinsarray füllen 
						$data_Vereine[] = array("Team" => $TEAMNAME, 
											"Platz" => 0,
											"Saison" => $lastSaison,
											"Saisonzahl" => $Saisonzahl,
											"Heimpunkte" => $heimpunkte,
											"Heimsiege" => $heimS,
											"Heimunentschieden" => $heimU,
											"Heimniederlagen" => $heimN,
											"Heimtore" => $heimtore,
											"Heimgegentore" => $heimgegentore,
											"Auswärtssiege" => $auswS,
											"Auswärtsunentschieden" => $auswU,
											"Auswärtsniederlagen" => $auswN,
											"Auswärtstore" => $auswtore,
											"Auswärtsgegentore" => $auswgegentore,
											"Auswärtspunkte" => $auswpunkte,
											"Gesamtpunkte" => $auswpunkte + $heimpunkte - $Abzug,
											"Tordifferenz" => ($heimtore + $auswtore)-($heimgegentore + $auswgegentore),
											"Toregesamt" => ($heimtore + $auswtore)
										   );

					
					}
					
					if ($data_Vereine <> null)
					{
						// Hole eine Liste von Spalten
						foreach ($data_Vereine as $key => $row_Vereine) 
						{
							$Verein[$key]  = $row_Vereine['Team'];
							$Gesamtpunkte[$key] = $row_Vereine['Gesamtpunkte'];
							$Tordifferenz[$key] = $row_Vereine['Tordifferenz'];
							$Toregesamt[$key] = $row_Vereine['Toregesamt'];
						}
						// Sortieren nach Gesamtpunkten, Tordifferenz, Gesamttoren und dann Vereinsname
						array_multisort($Gesamtpunkte, SORT_DESC, $Tordifferenz, SORT_DESC, $Toregesamt, SORT_DESC, $data_Vereine);
					
						$Platz = 0; //Platzierungscounter
						
						//jetzt denen Array-Datensatz durchlaufen
						foreach ($data_Vereine as $index_data_Vereine=>$wert_data_Vereine)
						{
							$Platz++;
							
						if ($data_Vereine[$index_data_Vereine]["Saison"] == $Saison)
							{
								$tab_id = "id=tr_Col_VLBlue";
							}
							else
							{
								$tab_id = "";
							}
							
					// Jetzt folgt die Ausgabe von allem
					?>
					<tr <?=$tab_id;?>>
						<td align="center"><?=$Platz;?></td>
						<td><?=$data_Vereine[$index_data_Vereine]['Team'];?></td>
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Saisonzahl'];?></td>
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Heimsiege']+$data_Vereine[$index_data_Vereine]['Heimunentschieden']+$data_Vereine[$index_data_Vereine]['Heimniederlagen']+$data_Vereine[$index_data_Vereine]['Auswärtssiege']+$data_Vereine[$index_data_Vereine]['Auswärtsunentschieden']+$data_Vereine[$index_data_Vereine]['Auswärtsniederlagen'];?></td>		
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Gesamtpunkte'];?></td>
						<td align="center" colspan="2"><?=$data_Vereine[$index_data_Vereine]['Heimtore'] + $data_Vereine[$index_data_Vereine]['Auswärtstore'];?> : <?=$data_Vereine[$index_data_Vereine]['Heimgegentore']+$data_Vereine[$index_data_Vereine]['Auswärtsgegentore'];?></td>
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Heimsiege']+$data_Vereine[$index_data_Vereine]['Auswärtssiege'];?></td>
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Heimunentschieden']+$data_Vereine[$index_data_Vereine]['Auswärtsunentschieden'];?></td>
						<td align="center"><?=$data_Vereine[$index_data_Vereine]['Heimniederlagen']+$data_Vereine[$index_data_Vereine]['Auswärtsniederlagen'];?></td>
					</tr>
				<?
								
						}
					}
				}
				?>
				</table>
					<?
					//Extratext anzeigen, wenn vorhanden
					$Extratext = "* Arminia Bielefeld wurde die Lizenz entzogen und alle Spiele 1971/1972 f&uuml;r den Verein nicht gewertet!";
					$Extratext .= "<BR>* 4 Punkte Abzug f&uuml;r Dynamo Dresden in der Saison 1993";			
					$Extratext .= "<BR>* Eintracht Frankfurt wurden am Saisonende 1999/2000 2 Punkte abgezogen!";
					$Extratext .= "<BR>* Dem 1. FC Kaiserslautern wurden vor der Saison 2003/2004 wegen Lizenz-Verst&ouml;&szlig;en 3 Punkte abgezogen!";
					$Extratext .= "<BR>* Arminia Bielefeld wurden nach Inanspruchnahme des Sicherungsfonds des Ligaverbandes am 19.4.2011 drei Punkte abgezogen.";
					$Extratext .= "<BR>* Dem TSV 1860 München wurden am 19.10.2010 zwei Punkte wegen unzureichender Angaben im Lizenzierungsverfahren abgezogen.";
					echo $Extratext;
					?>
				
	<?
	$DBConn1->close();
	$DBConn2->close();
	$DBConn3->close();
	$DBConn4->close();
	$data_Vereine = null;
	?>
					