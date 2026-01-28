<? 
use Joomla\Registry\Format\Php;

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
	
	//aktuelle Spieltage
	$aktueller_Spieltag_Liga1 = (getAktuellenSpieltag($Saison, 1, "liga", $DBConn1) == 0 ? '1' : getAktuellenSpieltag($Saison, 1, "liga", $DBConn1));
	$aktueller_Spieltag_Liga2 = (getAktuellenSpieltag($Saison, 2, "liga", $DBConn1) == 0 ? '1' : getAktuellenSpieltag($Saison, 2, "liga", $DBConn1));
	$aktueller_Spieltag_DFB = (getAktuellenSpieltag($Saison, 0, "dfb", $DBConn1) == 0 ? '1' : getAktuellenSpieltag($Saison, 0, "dfb", $DBConn1));
	$aktueller_Spieltag_CL = (getAktuellenSpieltag($Saison, 0, "cl", $DBConn1) == 0 ? '1' : getAktuellenSpieltag($Saison, 0, "cl", $DBConn1));
	$aktueller_Spieltag_EL = (getAktuellenSpieltag($Saison, 0, "el", $DBConn1) == 0 ? '1' : getAktuellenSpieltag($Saison, 0, "el", $DBConn1));
	
	//nächste Spieltage
	$naechster_Spieltag_Liga1 = (getAktuellenSpieltag($Saison, 1, "liga", $DBConn1) == 0 ? '1' : getNaechstenSpielTag($Saison, "liga", 1, $DBConn1));
	$naechster_Spieltag_Liga2 = (getAktuellenSpieltag($Saison, 2, "liga", $DBConn1) == 0 ? '1' : getNaechstenSpielTag($Saison, "liga", 2, $DBConn1));
	$naechster_Spieltag_DFB = (getAktuellenSpieltag($Saison, 0, "dfb", $DBConn1) == 0 ? '1' : getNaechstenSpielTag($Saison,  "dfb", 0, $DBConn1));
	$naechster_Spieltag_CL = (getAktuellenSpieltag($Saison, 0, "cl", $DBConn1) == 0 ? '1' : getNaechstenSpielTag($Saison,  "cl", 0, $DBConn1));
	$naechster_Spieltag_EL = (getAktuellenSpieltag($Saison, 0, "el", $DBConn1) == 0 ? '1' : getNaechstenSpielTag($Saison,  "el", 0, $DBConn1));
	
	
	//Timestamps des nächsten Spiels, ggf. Nachholspiele	
	$anpfiff_nachholspiel_Liga1 = getAnpfiffNaechstesSpiel($Saison, 'liga', 1, $DBConn1);
	$anpfiff_nachholspiel_Liga2 = getAnpfiffNaechstesSpiel($Saison, 'liga', 2, $DBConn1);
	$anpfiff_nachholspiel_DFB = getAnpfiffNaechstesSpiel($Saison, 'dfb', 0, $DBConn1);
	$anpfiff_nachholspiel_CL = getAnpfiffNaechstesSpiel($Saison, 'cl', 0, $DBConn1);
	$anpfiff_nachholspiel_EL = getAnpfiffNaechstesSpiel($Saison, 'el', 0, $DBConn1);
	
	//Timestamps des nächsten regulären Wettbewerbs-Spiel	
	$anpfiff_nextgame_Liga1 = getAnpfiffSpieltag($Saison, 'liga', 1, $naechster_Spieltag_Liga1, $DBConn1);
	$anpfiff_nextgame_Liga2 = getAnpfiffSpieltag($Saison, 'liga', 2, $naechster_Spieltag_Liga2, $DBConn1);
	$anpfiff_nextgame_DFB = getAnpfiffSpieltag($Saison, 'dfb', 0, $naechster_Spieltag_DFB, $DBConn1);
	$anpfiff_nextgame_CL = getAnpfiffSpieltag($Saison, 'cl', 0, $naechster_Spieltag_CL, $DBConn1);
	$anpfiff_nextgame_EL = getAnpfiffSpieltag($Saison, 'el', 0, $naechster_Spieltag_EL, $DBConn1);
 	
	if ($isAdmin == 1)
	{
	?>

	<form action="dashboard" method="POST" target="_self">
	<table class="table" border="1">
		<tr>
	    	<td colspan="3" id="tablehead" style="font-size:160%; height:30px;">Administration</td>
	    </tr>
		<tr>
	    	<td colspan="3" id="tr_Col_DBlue" style="height:20px;">Aktuelle Saison <?php echo $Saison;?></td>
	    </tr>
		<tr style="line-height:120%; background-color: #CBF2F9;">
			<td rowspan="8" style="text-align: center; vertical-align:middle; width: 150px;"><img src="images/southdevils/icons/meister1.png" style="width: 90px;"></img></td>
			<td align="left">Spieltag Liga 1 bearbeiten</td>
			<td style="width: 250px;"><?echo $aktueller_Spieltag_Liga1;?></td>
		</tr>
			<tr id="tr_Col_Liga2" style="line-height:120%;">
			<td align="left">Spieltag Liga 2 bearbeiten</td>
			<td><?echo $aktueller_Spieltag_Liga2;?></td>
		</tr>
		<tr style="line-height:120%; background-color: #CBF2F9;">
			<td align="left">Auswertung Liga 1</td>
			<td><?echo $aktueller_Spieltag_Liga1;?></td>
		</tr>
		<tr style="line-height:120%; background-color: #CBF2F9;">
			<td align="left">Auswertung Liga 2</td>
			<td><?echo $aktueller_Spieltag_Liga2;?></td>
		</tr>
	</table>
		<p></p>
	<table class="table" border="1">
		<tr id="tr_Col_DFB" style="line-height:120%;">
			<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/pokal.png" style="width: 45px;"></img></td>
			<td align="left">Pokalrunde bearbeiten</td>
			<td style="width: 250px;"><?echo getDFBRundenbezeichnung($aktueller_Spieltag_DFB, $Saison);?></td>
		</tr>
			<tr id="tr_Col_DFB" style="line-height:120%;">
			<td align="left"><b>Auswertung DFB-Pokal</b></td>
			<td><?echo getDFBRundenbezeichnung($aktueller_Spieltag_DFB, $Saison);?></td>
		</tr>		
		<tr id="tr_Col_DFB" style="line-height:120%;">
			<td align="left"><b>Pokal auslosen</b></td>
			<td><?echo getDFBRundenbezeichnung($aktueller_Spieltag_DFB, $Saison);?></td>
			
		</tr>
	</table>
		<p></p>
	<table class="table" border="1">		
		<tr id="tr_Col_CL" style="line-height:120%;">
			<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/cl.png" style="width: 40px;"></img></td>
			<td align="left">Champions League-Runde bearbeiten</td>
			<td style="width: 250px;"><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_CL, $Saison, "cl");?></td>
		</tr>
			<tr id="tr_Col_CL" style="line-height:120%;">
			<td align="left"><b>Auswertung Champions League</b></td>
			<td><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_CL, $Saison, "cl");?></td>
		</tr>		
		<tr id="tr_Col_CL" style="line-height:120%;">
			<td align="left"><b>Champions League auslosen</b></td>
			<td><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_CL, $Saison, "cl");?></td>
		</tr>
	</table>
		<p></p>
	<table class="table" border="1">
		<tr id="tr_Col_EL" style="line-height:120%;">
			<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/el.png" style="width: 35px;"></img></td>
			<td align="left">Europa League-Runde bearbeiten</td>
			<td style="width: 250px;"><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_EL, $Saison, "el");?></td>
		</tr>
			<tr id="tr_Col_EL" style="line-height:120%;">
			<td align="left"><b>Auswertung Europa League</b></td>
			<td><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_EL, $Saison, "el");?></td>
		</tr>		
		<tr id="tr_Col_EL" style="line-height:120%;">
			<td align="left"><b>Europa League auslosen</b></td>
			<td></td>
		</tr>
	</table>	
	</form>
	<?php 
	
	}
	else // 	if ($isAdmin == 1)
	{
		echo "keine Berechtigung";
	}
	?>

