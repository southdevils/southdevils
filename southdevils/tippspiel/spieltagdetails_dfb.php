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
    
    //Sessionvariable USER mit objekt belegen.
    $_SESSION["tippspielbenutzer"] = $tippspielbenutzer;
    
 
    $Saison = $formVars['saison']; //kennzeichnet die Saison, die angezeigt werden soll
    $Liga = $formVars['liga']; //kennzeichnet die Liga
    $Wettbewerb = $formVars['wettbewerb'];
    $Spieltagsauswahl = $formVars["spieltagsauswahl"];  //Spieltagsauswahl auf Tippspiel-Seite
    $Spieltaganzeige = "";
    $Spaltenzahl = 0; //Fürs Colspan
    $alignment = "center"; //Für die Fußzeile  
    
    if ($Saison == "")
    {
        $Saison = getAktuelleSaison($DBConn1);
    }
    if ($Spieltagsauswahl == "")
    {
        $Spieltagsauswahl = getAktuellenSpieltag($Saison, $Liga, $Wettbewerb, $DBConn1);
    }
    if ($Spieltagsauswahl == 0) // Gucken, ob es schon einen Spieltag gibt und wenn ja, wird der gesetzt
    {
        $Spieltagsauswahl = getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1);
    }
    
    echo $Spieltaganzeige = getDFBRundenbezeichnung($Spieltagsauswahl, $Saison); 
    
    // Breite muss dynamisch berechnet werden und in die Tabelle geschrieben werden.
    
    switch ($Spieltagsauswahl)
    {
        case 0:
            $breite= 3200;
            $Spaltenzahl = 34;
            $alignment = "left";
            break;
        case 1:
            $breite= 3200;
            $Spaltenzahl = 34;
            $alignment = "left";
            break;
        case 2:
            $breite= 1800;
            $Spaltenzahl = 18;
            $alignment = "left";
            break;
        case 3:
            $breite= 875;
            $Spaltenzahl = 10;
            $alignment = "center";
            break;
        case 4:
            $breite= 875;
            $Spaltenzahl = 6;
            $alignment = "center";
            break;
        case 5:
            $breite= 875;
            $Spaltenzahl = 4;
            $alignment = "center";
            break;
        case 6:
            $breite= 875;
            $Spaltenzahl = 3;
            $alignment = "center";
            break;
            
    }
    
    
    ?>
    <div style="width:880px; overflow-x: auto; display: block;">
	<table border="1" class="table" style="width:<?php echo $breite;?>px;" >
        <tr id="tr_Col_DBlue">
            <th style="width: 200px;">Paarungen</th>
            <th style="width: 90px;">Ergebnis</th>
	<?php 
    $erlaubt = 0; //Ist Tippabgabe noch möglich?
	$SQL = "SELECT * FROM saison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' AND Spieltag = $Spieltagsauswahl order by ID";
	$result = $DBConn1->query($SQL);
	$spieltagsarray = array();
	$spieltagscounter = 0;
	while ($row = $result->fetch_assoc())
	{ //01
	    $spieltagscounter++;
	    $SpielID = $row['ID'];
	    $Heim_Team_ID = $row['Heim_Team_ID'];
	    $Ausw_Team_ID = $row['Ausw_Team_ID'];
	    $Heim_Team = mb_convert_encoding($row['Heim_Team'], 'UTF-8', 'ISO-8859-1');
	    $Ausw_Team = mb_convert_encoding($row['Ausw_Team'], 'UTF-8', 'ISO-8859-1');
	    $Heim_Tore_90 = $row['Heim_Tore_90'];
	    $Heim_Tore = $row['Heim_Tore'];
	    $Ausw_Tore_90 = $row['Ausw_Tore_90'];
	    $Ausw_Tore = $row['Ausw_Tore'];
	    $Bemerkung = $row['Bemerkung'];
	    $Heim_Team_Kuerzel = mb_convert_encoding(getTeamkuerzel($Heim_Team_ID, $DBConn1), 'UTF-8', 'ISO-8859-1');
	    $Ausw_Team_Kuerzel = mb_convert_encoding(getTeamkuerzel($Ausw_Team_ID, $DBConn1), 'UTF-8', 'ISO-8859-1');
	    $Heim_Team_Icon_Link = getTeamIcon($Heim_Team_ID);
	    $Ausw_Team_Icon_Link = getTeamIcon($Ausw_Team_ID);
	    
	    If ($Heim_Team_Icon_Link == "")
        {
            $Heim_Team_Icon_Link = $Heim_Team_Kuerzel;
	    }
	    If ($Ausw_Team_Icon_Link == "")
	    {
	        $Ausw_Team_Icon_Link= $Ausw_Team_Kuerzel;
	    }
	    
	    $spieltagsarray[$spieltagscounter] = $SpielID; //Liste der SpielIDs
	?>
		    	<th style="vertical-align: top; width: 90px;">
	    		<?php echo $Heim_Team_Icon_Link;?> - <?php echo $Ausw_Team_Icon_Link;?><br>
	    		<br><?=$Heim_Tore_90;?> - <?=$Ausw_Tore_90;?><br><br><?php echo ($Bemerkung <> "" ?  $Heim_Tore . " - " . $Ausw_Tore . " " . $Bemerkung : "");?>
			</th>
	<?php 
	} //01
	?>
	   </tr>
	   	<?php 
	   	$SQL2 = "SELECT * FROM tippspielsaison WHERE Saison = $Saison and Wettbewerb = '$Wettbewerb' AND Spieltag = $Spieltagsauswahl";
	   	$result_paarungen = $DBConn2->query($SQL2);
	   	while ($row_paarungen = $result_paarungen->fetch_assoc())
	   	{ //02
	   	    $Heim_Team_Tipper = mb_convert_encoding($row_paarungen['Heim_Team'], 'UTF-8', 'ISO-8859-1');
	   	    $Ausw_Team_Tipper = mb_convert_encoding($row_paarungen['Ausw_Team'], 'UTF-8', 'ISO-8859-1');
	   	    $Heim_Team_ID_Tipper = $row_paarungen['Heim_Team_ID'];
	   	    $Ausw_Team_ID_Tipper= $row_paarungen['Ausw_Team_ID'];
	   	    $Heim_Tore_Tipper = $row_paarungen['Heim_Tore'];
	   	    $Ausw_Tore_Tipper = $row_paarungen['Ausw_Tore'];
	   	    $Bemerkung_Tipper = $row_paarungen['Bemerkung'];
	   	    $anzahlSpiele = $result_paarungen->num_rows;
    	   	$counterSpiele = 0;
	   	    
	   	?>
	   <tr>
	   	   <td style="vertical-align: middle; text-align: center;"><?php echo $Heim_Team_Tipper . " -<br>" . $Ausw_Team_Tipper;?></td>
	   	   <td style="vertical-align: middle; text-align: center; font-size:120%;"><?php echo $Heim_Tore_Tipper . ":" . $Ausw_Tore_Tipper . " " . ($Bemerkung_Tipper <> "" ? $Bemerkung_Tipper : "");?></td>
	   	   <?php 
 	   	   for ($i = 1; $i <= $anzahlSpiele; $i++)
 	   	   { //04
		   	   $counterSpiele++;
	 	   	   $SpielID = $spieltagsarray[$counterSpiele];
	 	   	   $erlaubt = isTippabgabeFuerSpielErlaubt($SpielID, $DBConn1);
	 	   	     
		   	    $heimarray = array();
		   	    $auswarray = array();
	 	   	   //$test = getTippdatenFromUserForSpieltag($SpielID, $Heim_Team_ID_Tipper, $DBConn1);
		   	    $heimarray = getTippdatenFromUserForSpieltag($SpielID, $Heim_Team_ID_Tipper, $DBConn1);
		   	    $auswarray = getTippdatenFromUserForSpieltag($SpielID, $Ausw_Team_ID_Tipper, $DBConn1);
		   	    
		   	    if ($heimarray[2] == 3)
		   	    {
		   	    	$bgcolorheim = 'darkblue';
		   	    	$colorheim = 'white';
		   	    }
		   	    elseif ($heimarray[2] == 2)
		   	    {
		   	    	$bgcolorheim = 'blue';
		   	    	$colorheim = 'white';
		   	    }
		   	    elseif ($heimarray[2] == 1)
		   	    {
		   	    	$bgcolorheim = 'lightblue';
		   	    	$colorheim = 'black';
		   	    }
		   	    else
		   	    {
		   	    	$bgcolorheim = 'white';
		   	    	$colorheim = 'black';
		   	    }
		   	    
		   	    if ($auswarray[2] == 3)
		   	    {
		   	    	$bgcolorausw = 'darkblue';
		   	    	$colorausw = 'white';
		   	    }
		   	    elseif ($auswarray[2] == 2)
		   	    {
		   	    	$bgcolorausw= 'blue';
		   	    	$colorausw = 'white';
		   	    }
		   	    elseif ($auswarray[2] == 1)
		   	    {
		   	    	$bgcolorausw= 'lightblue';
		   	    	$colorausw = 'black';
		   	    }
		   	    else
		   	    {
		   	    	$bgcolorausw= 'white';
		   	    	$colorausw = 'black';
		   	    }
	 	   	   
		   	    if ($erlaubt == 0)
		   	    {
		   	    	?>
		   	       <td style="vertical-align: middle; text-align: center;"><?php echo ($heimarray[0] <> "" ? $heimarray[0] : "--") . ":" . ($heimarray[1] <> "" ? $heimarray[1] : "--") . ($heimarray[2] <>"" ? ' <span style="color: ' . $colorheim .'; background-color: ' . $bgcolorheim . ';"> ( ' . $heimarray[2] . " )</span>" : "") . "<br>" . ($auswarray[0] <>"" ? $auswarray[0] : "--") . ":" . ($auswarray[1] <> "" ? $auswarray[1] : "--") . ( $auswarray[2] <> "" ? ' <span style="color: ' . $colorausw . '; background-color: ' . $bgcolorausw . ';">( ' . $auswarray[2] . " )</span>" : "");?></td>
					<?php 
		   	    }
		   	    else 
		   	    {
		   	    	?>
		   	       <td style="vertical-align: middle; text-align: center;"><?php echo ($heimarray[0] <> "" ? "?" : "--") . ":" . ($heimarray[1] <> "" ? "?" : "--") . ($heimarray[2] <>"" ? ' <span style="color: ' . $colorheim .'; background-color: ' . $bgcolorheim . ';"> ( ' . $heimarray[2] . " )</span>" : "") . "<br>" . ($auswarray[0] <>"" ? "?" : "--") . ":" . ($auswarray[1] <> "" ? "?" : "--") . ( $auswarray[2] <> "" ? ' <span style="color: ' . $colorausw . '; background-color: ' . $bgcolorausw . ';">( ' . $auswarray[2] . " )</span>" : "");?></td>
					<?php 
		   	    	
		   	    }
	   	    
	   	    } //04
	   	   ?>
  	   
	   	</tr> 	   
	   	<?php 
	   	} //02
	   	?>
	   		<form action="../dfb-pokal/spieltagsdetails-dfb" method="post">
		<tr>
		<td colspan="<?php echo $Spaltenzahl;?>" style="vertical-align: middle; text-align: <?php echo $alignment;?>;" >Spieltag: 
			<?php 
			$maxspieltag = 0;
			$maxspieltag = getAnzahlSpieltage($Saison, $Liga, $Wettbewerb, $DBConn1);
			for ($i = 1; $i <= $maxspieltag; $i++) 
			{
				$styletext = '';
			    if ($i == 18)
			    {
			       echo "<br>";
			    }
			    if ($i == getNaechstenSpielTag($Saison, $Wettbewerb, $Liga, $DBConn1))
			    {
			        $styletext = ' color:red ';
			    }
			?>
				<input type="hidden" name="liga" value="1" /></input>
				<input type="hidden" name="wettbewerb" value="dfb" /></input>
				<input class="btn" style="width: 30px;<?php echo $styletext;?>" type="submit"  name="spieltagsauswahl" value="<?php echo $i;?>" /></input>
			<?php 
			}
			
			?>
		</td>
	</tr>
	</form>
	   	<form action="../dfb-pokal" method="post">
			<tr>
				<td id="tablefooter" colspan="<?php echo $Spaltenzahl;?>" style="vertical-align: middle; text-align: <?php echo $alignment;?>;" ><input class="btn" type="submit" value="zur&uuml;ck zur &Uuml;bersicht" /></input></td>
			</tr>
		</form>
	</table>
	</div>