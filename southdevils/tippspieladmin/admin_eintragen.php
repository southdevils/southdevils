<?
include_once 'southdevils/db.php';
include_once 'southdevils/funktionen.php';
include_once 'southdevils/sql/sql.php'; 
include_once 'southdevils/klassen.php';
    
    $user=JFactory::getUser(); #der aktuelle User
    $userid=$user->get('id');
    $usergruppe= $user->get('groups');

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
	
	$DBConn3 = new MySQLi($hostname, $username, $password, $databasename);
	if (mysqli_connect_errno())
	{
	    echo "Can't connect to MySQL Server. Errorcode: " . mysqli_connect_error();
	    exit;
	}
	
	foreach ($_REQUEST as $varname => $value)
	    $formVars[$varname] = $value;
	    
	    $isTippspieluser= 0;
	    $isFanclubmitglied= 0;
	    $isAdmin = 0;
	    
	    foreach ($usergruppe as $group)
	    {
	        if ($group == 3)
	        {
	            $isTippspieluser = 1;
	        }
	        if ($group == 4)
	        {
	            $isFanclubmitglied= 1;
	        }
	        if ($group == 7)
	        {
	            $isAdmin= 1; //Admin-gruppe
	        }
	    }
	    
	    $tippspielusername = get_TippspielUsernameFromCMSUserID($userid, $DBConn1);
	    $tippspieluserID = get_TippspielUserIDFromCMSUserID($userid, $DBConn1);
	    $tippspielbenutzer = new Tippspielbenutzer($tippspieluserID);
	    
	    $Saison = getAktuelleSaison($DBConn1);
	    
	    //Sessionvariable USER mit objekt belegen.
	    $_SESSION["tippspielbenutzer"] = $tippspielbenutzer;
	
	 $Saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
	 $Liga = $formVars['liga']; //kennzeichnet die Liga
	 $Wettbewerb = $formVars['wettbewerb'];
	 $Spieltagsauswahl = $formVars["Spieltagsauswahl_bearbeiten"];  //Spieltagsauswahl auf Tippspiel-Seite
	 $NeueRunde = $formVars["neuerunde"];  //Wenn neue Pokal-Runde erstellt werden soll
	 
	
	 
	 if ($Spieltagsauswahl == 0)
	 {
	     $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
	 }

?>
	 <table class="table" border="1">
	 	<tr id="tr_Col_Black">
	 		<th>Eintragen der Tipps </th>
	 	</tr>
	 	<tr id="tr_Col_DBlue">
	 		<td  style="vertical-align: middle; text-align: center;"><?=$Spieltagsauswahl;?>. Spieltag</td>
		</tr>	
<?php 		

    if ($NeueRunde <> 1)
    {
	    if ($Wettbewerb == 'liga')
	    {
	        $SQL = "SELECT * FROM saison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' and Liga = $Liga AND Spieltag = $Spieltagsauswahl order by Datum, Uhrzeit";        
	    }
	    else 
	    {
	        $SQL = "SELECT * FROM saison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' AND Spieltag = $Spieltagsauswahl order by Datum, Uhrzeit";
	    }
	
		$result_Spieltag = $DBConn1->query($SQL);
	
		$row_cnt = $result_Spieltag->num_rows; //Anzahl übergebener Spiele
		$affected = 0;
		$Text = "---";
	
		
		while ($row = $result_Spieltag->fetch_assoc())
			{
			    
			    $ID = $row['ID']; // Erste ID des Spieltags aus Spieletabelle
				$counter++;
										
				
				$varheim = $ID . "_" . "Heim_Tore"; // Varname der Heimtore 1. Spiel -> 604_Heim_Tore
				$varausw = $ID . "_" . "Ausw_Tore"; // Varname der Auswtore 1. Spiel -> 604_Ausw_Tore
				$varheim_90 = $ID . "_" . "Heim_Tore_90"; // Varname der Heimtore nach 90 min 1. Spiel -> 604_Heim_Tore
				$varausw_90 = $ID . "_" . "Ausw_Tore_90"; // Varname der Auswtore nach 90 min 1. Spiel -> 604_Ausw_Tore
				
				$vardatum = $ID . "_" . "Datum"; // varname des Datum
				$varzeit = $ID . "_" . "Uhrzeit"; // varname der Uhrzeit
				$varbemerkung = $ID . "_" . "Bemerkung"; // varname der Bemerkungen des Spiels
				
				
				$Datum  = $formVars[$vardatum]; // Datum des Spiels aus Vorseite holen
				$Uhrzeit  = $formVars[$varzeit]; // Uhrzeit des Spiels aus Vorseite holen
				
				$Tore_Heim  = $formVars[$varheim]; // Heimtore des 1. Spiels -> z.B. 0
				$Tore_Ausw  = $formVars[$varausw]; // Auswtore des 1. Spiels -> z.B. 1
				$Tore_Heim_90  = $formVars[$varheim_90]; // Heimtore nach 90 min des 1. Spiels -> z.B. 0
				$Tore_Ausw_90  = $formVars[$varausw_90]; // Auswtore nach 90 min des 1. Spiels -> z.B. 1
				$Bemerkung = $formVars[$varbemerkung]; // n.V. oder n.E. als Bemerkung aus Vorseite holen
				
				//Vorbelegen, damit die Felder nicht unbedigt gefüllt werden müssen.
				if ($Tore_Heim_90 == "")
				{
					$Tore_Heim_90 = $Tore_Heim;
				}
				if ($Tore_Ausw_90 == "")
				{
					$Tore_Ausw_90 = $Tore_Ausw;
				}
				
				
				if ($Tore_Heim == "")
				{
					$SQL = "UPDATE saison SET Datum = '$Datum', Uhrzeit = '$Uhrzeit' WHERE Wettbewerb = '$Wettbewerb' AND Saison = $Saison AND Spieltag = $Spieltagsauswahl AND ID=$ID";
				}
				else
				{
					$SQL = "UPDATE saison SET Datum = '$Datum', Uhrzeit = '$Uhrzeit', Heim_Tore = $Tore_Heim, Ausw_Tore = $Tore_Ausw, Heim_Tore_90 = $Tore_Heim_90, Ausw_Tore_90 = $Tore_Ausw_90, Bemerkung = '$Bemerkung' WHERE Wettbewerb = '$Wettbewerb' AND Saison = $Saison AND Spieltag = $Spieltagsauswahl AND ID=$ID";
				}
				
				
				//echo $SQL . "<br>";
				$result = $DBConn1->query($SQL);
				$betroffeneZeilen += $DBConn1->affected_rows;
	
			}
			$logtext = $username . " - " . $SQL . " - " . $betroffeneZeilen. "\r\n";
			$Text = "Die Daten wurden korrekt eingetragen !" . "<br>Es wurden " . $betroffeneZeilen. " Datensätze aktualisiert."; 
    } //neueRunde == 1
    else 
    {
    
    	$anzahlpaarungen = 0;
    	
    	if ( (strtolower($Wettbewerb) == 'cl') OR (strtolower($Wettbewerb) == 'el'))
    	{
    		
    		switch ($Spieltagsauswahl)
    		{
    			case 9:
    				$anzahlpaarungen= "8";
    				break;
    			case 10:
    				$anzahlpaarungen= "4";
    				break;
    			case 11:
    				$anzahlpaarungen= "2";
    				break;
    			case 12:
    				$anzahlpaarungen= "1";
    				break;
    				
    		}
    	}
    	else //dfb
    	{
    		switch ($Spieltagsauswahl)
    		{
    			case 1:
    				$anzahlpaarungen= "32";
    				break;
    			case 2:
    				$anzahlpaarungen= "16";
    				break;
    			case 3:
    				$anzahlpaarungen= "8";
    				break;
    			case 4:
    				$anzahlpaarungen= "4";
    				break;
    			case 5:
    				$anzahlpaarungen= "2";
    				break;
    			case 6:
    				$anzahlpaarungen= "1";
    				break;
    				
    		}
    	}
    	
    	for ($i = 1; $i <= ($anzahlpaarungen); $i++)
    	{
    		
    		//Fürs merken der Tipps
    		$ID = $i; // Erste ID des Spieltags

    		$vardatum = $ID . "_" . "Datum"; // varname des Datum
    		$varzeit = $ID . "_" . "Uhrzeit"; // varname der Uhrzeit
    		$varheimteamid = $ID . "_" . "Heim_Team"; // varname der HeimteamID
    		$varauswteamid = $ID . "_" . "Ausw_Team"; // varname der AuswteamID
    		$varIDOpenDB = $ID . "_" . "IDOpenDB"; // varname der ID von OpenDB
    		
    		$Datum  = $formVars[$vardatum]; // Datum des Spiels auslesen
    		$Uhrzeit  = $formVars[$varzeit]; // Uhrzeit des Spiels auslesen
    		$IDOpenDB  = $formVars[$varIDOpenDB]; // ID von OpenDB des Spiels auslesen
    		if ($IDOpenDB == "")
    		{
    			$IDOpenDB = 0;
    		}
    		$HeimTeamID= $formVars[$varheimteamid]; // HeimTeamID auslesen
    		$AuswTeamID= $formVars[$varauswteamid]; // AuswTeamID auslesen
    		
    		$HeimTeamName= getTeamname($HeimTeamID, $DBConn1);    
    		$AuswTeamName= getTeamname($AuswTeamID, $DBConn1);   
    		
    		$SQL2 = "insert into saison (Datum, Uhrzeit, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Wettbewerb, Saison, Spieltag, Liga, IDOpenDB) ";
    		$SQL2 .=" values('$Datum', '$Uhrzeit', '$HeimTeamName', '$AuswTeamName', $HeimTeamID, $AuswTeamID, '$Wettbewerb', $Saison, $Spieltagsauswahl, null, $IDOpenDB);";
    		
    		$SQL2 . '<br>';
    		$result = $DBConn2->query($SQL2);
    		$betroffeneZeilen += $DBConn2->affected_rows;
    		
    		
    	}
    	
    	$logtext = $username . " - " . $SQL2 . " - " . $betroffeneZeilen. "\r\n";
    	$Text = "Die neue Runde wurde erstellt !" . "<br>Es wurden " . $betroffeneZeilen. " Paarungen erstellt."; 
    	
    }

	?>	
		<tr id="tr_Col_LBlue">
			<td style="text-align: center;"><?php echo $Text;?>
			</td>
		</tr>
		<tr>
			<td style="text-align: center;">
				 <form action="admin-dashboard" method="post">
					<input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input>
		 		 </form>		 		 
			</td>
		</tr>
	</table>