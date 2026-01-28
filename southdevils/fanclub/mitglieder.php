<?
include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 

	foreach ($_REQUEST as $varname => $value)
	$formVars[$varname] = $value;
				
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

	$SQL1 = SQL_getAnzahlMitglieder();
	$SQL2 = SQL_getMitgliederdaten();
	
	if ($stmt1 = $DBConn1->prepare($SQL1)) 
	{
	    $stmt1->execute(); /* execute statement */
	    $stmt1->bind_result($qry_mitgliederzahl); /* bind result variables */
	    while ($stmt1->fetch())/* fetch values */ 
	    {
	    	 $mitgliederzahl = utf8_encode($qry_mitgliederzahl);
	    }
	}
	echo "<h2>Aktuelle Mitgliederzahl: " . ($mitgliederzahl+4) . "</h2><br>";
	if ($stmt2 = $DBConn2->prepare($SQL2)) 
	{
	    $stmt2->execute(); /* execute statement */
	    $stmt2->bind_result($qry_mitgliedsnummer, $qry_eintrittsdatum, $qry_benutzerID, $qry_nachname, $qry_vorname, $qry_familienstand,$qry_ort,$qry_geburtstag, $qry_hobbies, $qry_freigabe, $qry_anmerkungen ); /* bind result variables */
	    while ($stmt2->fetch())/* fetch values */ 
	    {
    
	    		$freigabe = $qry_freigabe;
				$familienstand = $qry_familienstand;
				$geburtstag = $qry_geburtstag;
				$vorname = utf8_encode($qry_vorname);
				$nachname = utf8_encode($qry_nachname);
				$ort = utf8_encode($qry_ort);
				$eintrittsdatum = $qry_eintrittsdatum;
				$mitgliedsnummer = $qry_mitgliedsnummer;
				$benutzerID = $qry_benutzerID;
				$hobbies = utf8_encode($qry_hobbies);
				$anmerkungen = utf8_encode($qry_anmerkungen);
			
				if (stristr($familienstand, "verstorben") != "")
				{
				
					$Sterbetag = substr($familienstand, 14);
					
					//Geburtstagsstring aufteiln in Jahr monat und Tag --> Wegen 1970-Problem des Timestamps
					$text = $geburtstag;
					$jahr = strtok($text,"-");
					$monat = strtok("-");
					$tag = strtok("-");		
				
					{
						$heute_tag=strtok($Sterbetag,"."); //Aktueller Tag
						$heute_monat=strtok("."); //Aktueller Monat
						$heute_jahr=strtok("."); //Aktuelles Jahr
		
						$jahr_geb=$heute_jahr-$jahr; //Geburtsjahr vom Aktuellen Jahr Subtrahieren
						if (mktime(0,0,0,$heute_monat,$heute_tag,$heute_jahr) < mktime(0,0,0,$monat,$tag,$heute_jahr)) 
						//Abfrage ob im aktuellen Jahr der Geburtstag schon überschritten wurde
						{
							$jahr_geb--; //Wenn nicht, dann ein Jahr abziehen
						}
							$Alter = "verstorben im Alter von " . $jahr_geb . " Jahren"; //Ausgabe
					}
				
				}
				else
				{
					//Geburtstagsstring aufteiln in Jahr monat und Tag --> Wegen 1970-Problem des Timestamps
					$text = $geburtstag;
					$jahr = strtok($text,"-");
					$monat = strtok("-");
					$tag = strtok("-");
				
					{
						$heute_tag=date("d"); //Aktueller Tag
						$heute_monat=date("m"); //Aktueller Monat
						$heute_jahr=date("Y"); //Aktuelles Jahr
						$jahr_geb=$heute_jahr-$jahr; //Geburtsjahr vom Aktuellen Jahr Subtrahieren
						if (mktime(0,0,0,$heute_monat,$heute_tag,$heute_jahr) < mktime(0,0,0,$monat,$tag,$heute_jahr)) 
						//Abfrage ob im aktuellen Jahr der Geburtstag schon überschritten wurde
						{
							$jahr_geb--; //Wenn nicht, dann ein Jahr abziehen
						}
							$Alter = $jahr_geb; //Ausgabe
					}
				
				//Mitgliedsdauer als Zeit ausgaben !
				$Eintritt  = date("Y", strtotime($eintrittsdatum));	
				
				//Sonderzeichen im Dateinamen umwandeln
				$Dateiname = utf8_decode($vorname);
				
				$vari = $Dateiname;
				$array_1 = array("ä","ö","ü","ß","é");
				$array_2 = array("ae","oe","ue","ss","e");
				for($x=0;$x<5;$x++)
				{  
					$vari = str_replace($array_1[$x],$array_2[$x],$vari);
				}
				$Dateiname = strtolower($vari);
				
				if (file_exists("images/southdevils/fanclub/mitglieder/" . $mitgliedsnummer . "_" . $Dateiname . ".jpg") == 0)
				{
					$Dateiname = "00_teufel.png";
					$Dateiname_klein = "00_teufel_klein.png";
				}
				else 
				{
					$Dateiname_klein = $mitgliedsnummer . "_" . $Dateiname . "_klein.jpg";
					$Dateiname = $mitgliedsnummer . "_" . $Dateiname . ".jpg";
				}
				
				if (($freigabe == 1) or ($freigabe == 3))
				{ 
				
				?>
				<table border="0" class="table" style="text-align:left;">
					<tr id="tr_Col_DBlue">
						<th colspan="3">Mitglied Nr. <?=$mitgliedsnummer;?> </th>
					</tr>
					<tr>
						<td width="175px" valign="top" style="font-weight:bold;">Name:</td>
						<td width="350px"><?=$vorname;?>&nbsp;</td>
						<td width="175px" rowspan="7" align="center" valign="middle">
						<a rel="boxplus" href="images/southdevils/fanclub/mitglieder/<?=$Dateiname;?>" title="<?=$vorname;?>"><img src="images/southdevils/fanclub/mitglieder/<?=$Dateiname_klein;?>" border="0"></a>
						</td>
					</tr>
					<tr>
						<td valign="top" style="font-weight:bold;">Wohnort:</td>
						<td><?=$ort;?>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" style="font-weight:bold;">Alter:</td>
						<td><?=$Alter;?>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" style="font-weight:bold;">Familienstand:</td>
						<td><?=$familienstand;?>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" style="font-weight:bold;">Hobbies:</td>
						<td><?=nl2br($hobbies);?>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" style="font-weight:bold;">Mitglied seit:</td>
						<td><?=$Eintritt;?>&nbsp;</td>
					</tr>
					<tr>
						<td valign="top" class="links" style="font-weight:bold;">Meine Bemerkungen / Meinung &uuml;ber den Fanclub:</td>
						<td><?=nl2br($anmerkungen);?>&nbsp;</td>
					</tr>
				</table>
		<?
				}
				elseif ($freigabe == 0)
				{ 
				
				?>
				<table border="0" class="table" style="text-align:left;">
					<tr id="tr_Col_DBlue">
						<th colspan="3">Mitglied Nr. <?=$mitgliedsnummer;?> </th>
					</tr>
					<tr>
						<td width="175px;" valign="top" style="font-weight:bold;">Name:</td>
						<td width="350px;" valign="top"><?=$vorname;?>&nbsp;</td>
						<td width="175px;" align="center" valign="middle">
						<a rel="boxplus" href="images/southdevils/fanclub/mitglieder/<?=$Dateiname;?>" title="<?=$vorname;?>"><img src="images/southdevils/fanclub/mitglieder/<?=$Dateiname_klein;?>" border="0"></a>
						</td>
					</tr>
				</table>
		<?
				}
			}
		}
	}
?>