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
	 $Spieltagsauswahl = $formVars["Spieltagsauswahl_tippen"];  //Spieltagsauswahl auf Tippspiel-Seite
	 $erlaubt_count_tippen = $formVars["erlaubt_count"];  //Wieviele SPiele sind von der tippseite gültig
	 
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
	$erlaubt_count = 0;
	
	while ($row = $result_Spieltag->fetch_assoc())
		{
		    
		    $ID = $row['ID']; // Erste ID des Spieltags aus Spieletabelle
			$counter++;
			
			$Datum_anzeige =  $row["Datum"] . " " . $row["Uhrzeit"];
			$erlaubt = isTippabgabeErlaubt($row["Datum"], $row["Uhrzeit"]);
			
			$varheim = $ID . "_" . "Heim_Tore"; // Varname der Heimtore 1. Spiel -> 604_Heim_Tore
			$varausw = $ID . "_" . "Ausw_Tore"; // Varname der Auswtore 1. Spiel -> 604_Ausw_Tore
			
			$Tore_Heim  = $formVars[$varheim]; // Heimtore des 1. Spiels -> z.B. 0
			$Tore_Ausw  = $formVars[$varausw]; // Auswtore des 1. Spiels -> z.B. 1

	
			// Abgabeschluss überprüfen
			if  ($erlaubt == 1) 
			{
			    $erlaubt_count++;
				//Prüfen,ob Update oder Insert
			    $affected = $affected + SQLTippsEintragen($tippspieluserID, $ID, $tippspielusername, $Saison, $Spieltagsauswahl, $Tore_Heim, $Tore_Ausw, $Wettbewerb, $Liga, $DBConn2);
			    $Text = "Die Daten wurden korrekt eingetragen !";  
			}
		}

		if  ($erlaubt_count == $erlaubt_count_tippen) 
		{
	?>
		<tr id="tr_Col_DBlue">
			<th><?php echo $Text;?></th>
		</tr>
	<?
		}
		else
		{
		    $Text = "Mindestens 1 Spiel konnte nicht eingetragen werden, da die Spiele bereits laufen!"; 
	?>	
		<tr id="tr_Col_Red">
			<th><font color="#FFFFFF"><?php echo $Text;?></font></th>
		</tr>
	<?
		}
	
	?>	
		<tr id="tr_Col_LBlue">
			<td style="text-align: center;">
				 <form action="../dashboard" method="post">
					<input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input>
		 		 </form>
			</td>
		</tr>
	<?
		If ($Spieltagsauswahl < 34 AND $Wettbewerb == 'liga')
		{

	?>
		<tr id="tr_Col_LBlue">
			<td style="text-align: center;">
				<form action="https://southdevils.de/southdevils5/index.php/<?=$Liga;?>-liga/tipps-abgeben-<?=$Liga;?>-liga" method="post">
        			<input type="hidden"  name="Spieltagsauswahl_tippen" value="<?=$Spieltagsauswahl+1;?>"></input>
        			<input type="hidden"  name="saison" value="<?=$Saison;?>"></input>
        			<input type="hidden"  name="liga" value="<?=$Liga;?>"></input>
        			<input type="hidden"  name="wettbewerb" value="<?=$Wettbewerb;?>"></input>
					<input class="btn" type="submit" value="n&auml;chsten Spieltag tippen" /></input>
        		</form>
			</td>
		</tr>
	<?
		}
	?>
	</table>