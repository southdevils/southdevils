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

	 $komplettAuswerten = false; //Bei 0 = nur Punkte rechnen, bei 1= auch weiterkommen berechnen.
	 $komplettAuswerten = $formVars['auswertungkomplett'];
	 
	 if ($Spieltagsauswahl == 0)
	 {
	     $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
	 }

?>
	 <table class="table" border="1">
	 	<tr id="tr_Col_Black">
	 		<th>Spieltagsauswertung</th>
	 	</tr>
	 	<tr id="tr_Col_DBlue">
	 		<td  style="vertical-align: middle; text-align: center;"><?=$Spieltagsauswahl;?>. Spieltag</td>
		</tr>	
<?php 		

	if (($Wettbewerb == 'dfb') or ($Wettbewerb == 'DFB'))
	{
		$SQL = "SELECT * FROM tippspieluser WHERE dfbteilnahme = 1 and aktiv <> 0 order by username";
	}
	elseif (($Wettbewerb == 'cl') or ($Wettbewerb == 'CL'))
	{
		$SQL = "SELECT * FROM tippspieluser WHERE clteilnahme = 1 and aktiv <> 0 order by username";
	}
	elseif (($Wettbewerb == 'el') or ($Wettbewerb == 'EL'))
	{
		$SQL = "SELECT * FROM tippspieluser WHERE elteilnahme = 1 and aktiv <> 0 order by username";
	}
	else // LIGA
	{
		$SQL = "SELECT * FROM tippspieluser WHERE status <= 2 and aktiv <> 0 order by username";
	}

	$affected = 0;
	$affected2 = 0;
	$affected3 = 0;
	$affected4 = 0;
	
	$Gesamtpunkte_Team = 0;
	
	$result_user = $DBConn1->query($SQL);
	$Text = "---";
	
	while ($row_user= $result_user->fetch_assoc())
	{
		
		$tippspieluser = $row_user["ID"];
		$tippspielusername = $row_user["username"];
		$tippspieluserLiga = $row_user["liga"];
		
		if (($Wettbewerb == 'liga') or ($Wettbewerb == 'Liga'))
		{
			$SQL1 = "SELECT * FROM tippspieltipps WHERE tippspieluserID = $tippspieluser AND spieltag = $Spieltagsauswahl and saison = $Saison and liga = $Liga and wettbewerb = '$Wettbewerb'  order by spieltag, SpielID";
		}
		else 
		{
			$SQL1 = "SELECT * FROM tippspieltipps WHERE tippspieluserID = $tippspieluser AND spieltag = $Spieltagsauswahl and saison = $Saison and wettbewerb = '$Wettbewerb'  order by spieltag, SpielID";
			
		}
		//echo $SQL1 . "<br>"; 
		$result_Spieltag= $DBConn1->query($SQL1);
		while ($row_Tipps= $result_Spieltag->fetch_assoc())
		{
			$SpielID = $row_Tipps["SpielID"];
			$tipptoreH = $row_Tipps["Heim_Tipp"];
			$tipptoreA = $row_Tipps["Ausw_Tipp"];
			
			$affected +=  SpieltagAuswerten($tippspieluser, $SpielID, $tippspielusername, $Saison, $Spieltagsauswahl, $tipptoreH, $tipptoreA, $Wettbewerb, $Liga, $DBConn2);
		}
		
		$Gesamtpunkte_Team = 0;
		//jetzt noch paarungen updaten
		if (($Wettbewerb == 'liga') or ($Wettbewerb == 'Liga'))
		{
			$SQL2 = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $tippspieluser AND spieltag = $Spieltagsauswahl and saison = $Saison and liga = $Liga and wettbewerb = '$Wettbewerb'";	
		}
		else
		{
			$SQL2 = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $tippspieluser AND spieltag = $Spieltagsauswahl and saison = $Saison and wettbewerb = '$Wettbewerb'";
		}
		//echo $SQL2 . "<br>"; 
		$spieltag_auswerten = 0;
		$result_Gesamtpunkte= $DBConn1->query($SQL2);
		while ($row_Gesamtpunkte= $result_Gesamtpunkte->fetch_assoc())
		{
			$Gesamtpunkte_Team = $row_Gesamtpunkte["Gesamtpunkte"];
			
			if ($Saison == 2009)
			{
				$Gesamtpunkte_Team = $Gesamtpunkte_Team / 4;
				$Gesamtpunkte_Team = round($Gesamtpunkte_Team);
			}
			
			IF ($Gesamtpunkte_Team == "")
			{
				$Gesamtpunkte_Team = 0;
				$spieltag_auswerten = 1;
			}
			else
			{
				$spieltag_auswerten = 1;
			}
		}
		if ($spieltag_auswerten == 1)
		{
			 $affected2 = $affected2 + TipppaarungenAuswerten($tippspieluser, $tippspielusername, $Saison, $Spieltagsauswahl, $Gesamtpunkte_Team, $Wettbewerb, $Liga, $DBConn2);
			
		}
		
		if ($komplettAuswerten == true)
		{
			//Was ist bei unentschieden:
			$affected3 = $affected3 + PokalEntscheidung($Saison, $Spieltagsauswahl, $Wettbewerb, $DBConn2);
			
			//Usertabelle update mit dfbRunde
			$affected4 = $affected4 + PokalWeiterkommen($Saison, $Spieltagsauswahl, $Wettbewerb, $DBConn2);
		}
	}


	$Text = "Die Daten wurden korrekt eingetragen !" . "<br>Es wurden " . $affected. " Tipps und ". $affected2 . " Paarngen aktualisiert."; 
	$Text .= "<br>Fürs Weiterkommen im Pokal wurden " . $affected3. " ENtscheidungen getroffen und ". $affected4 . " Paarngen aktualisiert.";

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