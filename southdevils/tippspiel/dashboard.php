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
 	
 	//Ermiiteln, ob für den nächsten regulären Spieltag schon getippt wurde	
 	
	// In der Funktion muss jetzt verglichen werden, ob die Anzahl getippt = anzahl Spiele
	// weniger als SPiele --> gelb (fehlt noch was)
	// gleich --> grün (alles getippt)
	// Wenn Zeit abgelaufen (alle Spiele bereits begonnen), dann rot (über tippenerlaubt prüfen)
	
	
 	$tippstatus_Liga1 = getUserTippabgabestatus($tippspielbenutzer->getTippspieluserID(), $naechster_Spieltag_Liga1, 'Liga', $Saison, $anpfiff_nextgame_Liga1, 1, $DBConn1);
 	$tippstatus_Liga2 = getUserTippabgabestatus($tippspielbenutzer->getTippspieluserID(), $naechster_Spieltag_Liga2, 'Liga', $Saison, $anpfiff_nextgame_Liga2, 2, $DBConn1);
 	$tippstatus_DFB = getUserTippabgabestatus($tippspielbenutzer->getTippspieluserID(), $naechster_Spieltag_DFB, 'DFB', $Saison, $anpfiff_nextgame_DFB, 0, $DBConn1);
 	$tippstatus_CL = getUserTippabgabestatus($tippspielbenutzer->getTippspieluserID(), $naechster_Spieltag_CL, 'cl', $Saison, $anpfiff_nextgame_CL, 0, $DBConn1);
 	$tippstatus_EL = getUserTippabgabestatus($tippspielbenutzer->getTippspieluserID(), $naechster_Spieltag_EL, 'el', $Saison, $anpfiff_nextgame_EL, 0, $DBConn1);
	
	
	
	
?>

<form action="dashboard" method="POST" target="_self">
<table class="table" border="1">
	<tr>
    	<td colspan="3" id="tablehead" style="font-size:160%; height:30px;">Deine Daten</td>
    </tr>
	<tr>
    	<td colspan="3" id="tr_Col_DBlue" style="height:20px;">Aktuelle Saison <?php echo $Saison;?></td>
    </tr>
	<tr style="line-height:120%; background-color: #CBF2F9;">
		<td rowspan="8" style="text-align: center; vertical-align:middle; width: 150px;"><img src="images/southdevils/icons/meister1.png" style="width: 90px;"></img></td>
		<td align="left">Deine Platzierung Liga 1</td>
		<td style="width: 250px;"><?echo $tippspielbenutzer->getAktuelleplatzierung();?></td>
	</tr>
		<tr id="tr_Col_Liga2" style="line-height:120%;">
		<td align="left">Deine Platzierung Liga 2</td>
		<td><?echo $tippspielbenutzer->getAktuelleplatzierung2();?></td>
	</tr>
	<tr style="line-height:120%; background-color: #CBF2F9;">
		<td align="left">Punkte Einzelwertung</td>
		<td><?echo getPunkteEinzelwertungFromUserID($tippspielbenutzer->getTippspieluserID(), $Saison, $DBConn1);?></td>
	</tr>
	<tr style="line-height:120%; background-color: #CBF2F9;">
		<td align="left">Platz Einzelwertung</td>
		<td><?echo getPlatzEinzelwertungFromUserID($tippspielbenutzer->getTippspieluserID(), $Saison, $DBConn1);?></td>
	</tr>
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left"><b>Aktueller Spieltag Liga 1</b></td>
		<td><?echo $aktueller_Spieltag_Liga1;?></td>
	</tr>
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left"><b>N&auml;chster Tipp Liga 1 (<?php echo $naechster_Spieltag_Liga1 . ". Spieltag)"?></b></td>
		<td><?
		  echo  (getAnpfiffNaechstesSpiel($Saison, 'liga', 1, $DBConn1))>0 ? date("d.m.Y H:i:s",  getAnpfiffNaechstesSpiel($Saison, 'liga', 1, $DBConn1)) . '&nbsp;&nbsp;<a href="index.php/1-liga/tipps-abgeben-1-liga"><img width="12px" src="images/southdevils/icons/pfeil_gruen_rechts.png"></a>' : 'steht noch nicht fest' ;
		  		if ($tippstatus_Liga1 == 0) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_fehler.png">';
	           	if ($tippstatus_Liga1 == 1) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_achtung.png">';
	           	if ($tippstatus_Liga1 == 2) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_ok.png">';
	       ?>
	   </td>	
	</tr>	
	<tr id="tr_Col_Liga2" style="line-height:120%;">
		<td align="left"><b>Aktueller Spieltag Liga 2</b></td>
		<td><?echo $aktueller_Spieltag_Liga2;?></td>
	</tr>		
	<tr id="tr_Col_Liga2" style="line-height:120%;">
		<td align="left"><b>N&auml;chster Tipp Liga 2 (<?php echo $naechster_Spieltag_Liga2 . ". Spieltag)"?></b></td>
		<td><?
		  echo  (getAnpfiffNaechstesSpiel($Saison, 'liga', 2, $DBConn1))>0 ? date("d.m.Y H:i:s",  getAnpfiffNaechstesSpiel($Saison, 'liga', 2, $DBConn1)) . '&nbsp;&nbsp;<a href="index.php/2-liga/tipps-abgeben-2-liga"><img width="12px" src="images/southdevils/icons/pfeil_gruen_rechts.png"></a>': 'steht noch nicht fest' ;
		       if ($tippstatus_Liga2 == 0) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_fehler.png">';
	           if ($tippstatus_Liga2 == 1) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_achtung.png">';
	           if ($tippstatus_Liga2 == 2) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_ok.png">';
	       ?>
	   </td>
	</tr>
	</table>
	<p></p>
	<table class="table" border="1">
	<tr id="tr_Col_DFB" style="line-height:120%;">
		<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/pokal.png" style="width: 45px;"></img></td>
		<td align="left">meine DFB-Pokal-Runde</td>
		<td style="width: 250px;"><?echo getDFBRundenbezeichnung($tippspielbenutzer->getDfbrunde(), $Saison);?></td>
	</tr>
		<tr id="tr_Col_DFB" style="line-height:120%;">
		<td align="left"><b>Aktueller Spieltag DFB-Pokal</b></td>
		<td><?echo getDFBRundenbezeichnung($aktueller_Spieltag_DFB, $Saison);?></td>
	</tr>		
	<tr id="tr_Col_DFB" style="line-height:120%;">
		<td align="left"><b>N&auml;chster DFB-Tipp (<?php echo getDFBRundenbezeichnung($naechster_Spieltag_DFB, $Saison);?>)</b></td>
		<td>
		<?php
		if ($tippspielbenutzer->getDfbrunde()== 0)
		{
		    echo "Du nimmst nicht teil!";
		}
		elseif ($tippspielbenutzer->getDfbrunde() < $aktueller_Spieltag_DFB)
		{
		    echo 'Du bist bereits ausgeschieden. &nbsp;<img width="12px" src="images/southdevils/icons/status_ausgeschieden.png">';
		}
		else
		{
		   echo  (getAnpfiffNaechstesSpiel($Saison, 'dfb', 0, $DBConn1))>0 ? date("d.m.Y H:i:s",  getAnpfiffNaechstesSpiel($Saison, 'dfb', 0, $DBConn1)) . '&nbsp;&nbsp;<a href="index.php/dfb-pokal/tipps-abgeben-dfb"><img width="12px" src="images/southdevils/icons/pfeil_gruen_rechts.png"></a>' : 'steht noch nicht fest';
	       if ($tippstatus_DFB == 0) echo '&nbsp;<img width="12px" src="images/southdevils/icons/status_fehler.png">';
           if ($tippstatus_DFB == 1) echo '&nbsp;<img width="12px" src="images/southdevils/icons/status_achtung.png">';
           if ($tippstatus_DFB == 2) echo '&nbsp;<img width="12px" src="images/southdevils/icons/status_ok.png">';
        }
        ?>
	   </td>
		
	</tr>
	</table>
	<p></p>
	<table class="table" border="1">		
	<tr id="tr_Col_CL" style="line-height:120%;">
		<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/cl.png" style="width: 40px;"></img></td>
		<td align="left">meine Champions League-Runde bis</td>
		<td style="width: 250px;"><?echo getEuropaRundenbezeichnung($tippspielbenutzer->getClrunde(), $Saison, "cl");?></td>
	</tr>
		<tr id="tr_Col_CL" style="line-height:120%;">
		<td align="left"><b>Aktueller Spieltag Champions League</b></td>
		<td><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_CL, $Saison, "cl");?></td>
	</tr>		
	<tr id="tr_Col_CL" style="line-height:120%;">
		<td align="left"><b>N&auml;chster CL-Tipp (<?php echo getEuropaRundenbezeichnung($naechster_Spieltag_CL, $Saison, 'cl');?>)</b></td>
		<td><?php
		if ($tippspielbenutzer->getClrunde() == 0)
		{
		    echo "Du nimmst nicht teil!";
		}
		elseif ($tippspielbenutzer->getClrunde() < $aktueller_Spieltag_CL)
		{
		    echo 'Du bist bereits ausgeschieden. &nbsp;<img width="12px" src="images/southdevils/icons/status_ausgeschieden.png">';
		}
		else
		{
    		echo  (getAnpfiffNaechstesSpiel($Saison, 'cl', 0, $DBConn1))>0 ? date("d.m.Y H:i:s",  getAnpfiffNaechstesSpiel($Saison, 'cl', 0, $DBConn1)) . '&nbsp;&nbsp;<a href="index.php/champions-league/tipps-abgeben-cl"><img width="12px" src="images/southdevils/icons/pfeil_gruen_rechts.png"></a>' : 'steht noch nicht fest' ;
    		if ($tippstatus_CL == 0) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_fehler.png">';
    	    if ($tippstatus_CL == 1) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_achtung.png">';
    	    if ($tippstatus_CL == 2) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_ok.png">';
		}
	   ?>
	   </td>
	</tr>
	</table>
	<p></p>
	<table class="table" border="1">
	<tr id="tr_Col_EL" style="line-height:120%;">
		<td rowspan="3" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/el.png" style="width: 35px;"></img></td>
		<td align="left">meine Europa League-Runde bis</td>
		<td style="width: 250px;"><?echo ($tippspielbenutzer->getElrunde() > 0) ? getEuropaRundenbezeichnung($tippspielbenutzer->getElrunde(), $Saison, "el"): "Du nimmst nicht teil.";?></td>
	</tr>
		<tr id="tr_Col_EL" style="line-height:120%;">
		<td align="left"><b>Aktueller Spieltag Europa League</b></td>
		<td><?echo getEuropaRundenbezeichnung($aktueller_Spieltag_EL, $Saison, "el");?></td>
	</tr>		
	<tr id="tr_Col_EL" style="line-height:120%;">
		<td align="left"><b>N&auml;chster EL-Tipp (<?php echo getEuropaRundenbezeichnung($naechster_Spieltag_EL, $Saison, 'el' );?>)</b></td>
		<td><?php
		if ($tippspielbenutzer->getElrunde() == 0) 
		{
		    echo "Du nimmst nicht teil!";
		}
		elseif ($tippspielbenutzer->getElrunde() < $aktueller_Spieltag_EL)
		{
		    echo 'Du bist bereits ausgeschieden. &nbsp;<img width="12px" src="images/southdevils/icons/status_ausgeschieden.png">';
		}
		else 
		{
		    echo  (getAnpfiffNaechstesSpiel($Saison, 'el', 0, $DBConn1))>0 ? date("d.m.Y H:i:s",  getAnpfiffNaechstesSpiel($Saison, 'el', 0, $DBConn1)) . '&nbsp;&nbsp;<a href="index.php/europa-league/tipps-abgeben-el"><img width="12px" src="images/southdevils/icons/pfeil_gruen_rechts.png"></a>' : 'steht noch nicht fest' ;
		    if ($tippstatus_EL == 0) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_fehler.png">';
		    if ($tippstatus_EL == 1) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_achtung.png">';
		    if ($tippstatus_EL == 2) echo '&nbsp;&nbsp;<img width="12px" src="images/southdevils/icons/status_ok.png">';
		}
		
		
	   ?>
	   </td>
	</tr>
	</table>
	<p><hr></p>
	<table class="table" border="1">
	<tr>
    	<td colspan="3" id="tr_Col_DBlue" style="height:20px;">Historische Erfolge</td>
    </tr>
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td rowspan="5" style="text-align: center; width: 150px;"><img src="images/southdevils/icons/meister1.png" style="width: 90px;"></img></td>
		<td align="left">Meisterschaft</td>
		<td style="width: 250px;"><?echo $tippspielbenutzer->getMeistertitel1();?></td>
	</tr>
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left">Meister 2. Liga</td>
		<td><?echo $tippspielbenutzer->getMeistertitel2();?></td>
	</tr>
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left">Meister 3. Liga</td>
		<td><?echo $tippspielbenutzer->getMeistertitel3();?></td>
	</tr>	
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left">Sieger Einzelwertung</td>
		<td><?echo $tippspielbenutzer->getEinzelsieger();?></td>
	</tr>	
	<tr id="tr_Col_Liga1" style="line-height:120%;">
		<td align="left">Beste Spieltagswertung</td>
		<td><?echo $tippspielbenutzer->getPunkterekorde();?></td>
	</tr>
	<tr id="tr_Col_DFB" style="line-height:120%;">
		<td style="text-align: center; width: 150px;"><img src="images/southdevils/icons/pokal.png" style="width: 35px;"></img></td>
		<td align="left">DFB-Pokal-Sieger</td>
		<td><?echo $tippspielbenutzer->getPokalsiege();?></td>
	</tr>	
	<tr id="tr_Col_CL" style="line-height:120%;">
		<td style="text-align: center; width: 150px;"><img src="images/southdevils/icons/cl.png" style="width: 30px;"></img></td>
		<td align="left">Champions League Sieger</td>
		<td><?echo $tippspielbenutzer->getClsiege();?></td>
	</tr>
	<tr id="tr_Col_EL" style="line-height:120%;">
		<td style="text-align: center; width: 150px;"><img src="images/southdevils/icons/el.png" style="width: 30px;"></img></td>
		<td align="left">Europa League Sieger</td>
		<td><?echo $tippspielbenutzer->getElsiege();?></td>
	</tr>
	</table>
	
	<p><hr></p>
	
	<table class="table" border="1">	
	<tr>
    	<td colspan="3" id="tr_Col_DBlue" style="height:20px;">LOG-In Daten</td>
    </tr>
    <tr style="line-height:120%;">
		<td align="left"><b>Username</b></td>
		<td align="left" colspan="2"><?echo $tippspielbenutzer->getUsername();?></td>
	</tr>
	<tr style="line-height:120%;">
		<td align="left"><b>Mein Name</b></td>
		<td align="left" colspan="2">
			<?echo $tippspielbenutzer->getVorname() . " " . $tippspielbenutzer->getName() . " " . $tippspielbenutzer->getUser_email();?>
		</td>
	<tr style="line-height:120%;">
		<td align="left"><b>Dabei seit</b></td>
		<td colspan="2"><?echo getDatumFromDateTime($tippspielbenutzer->getUser_regdate());?></td>
	</tr>
	<tr style="line-height:120%;">
		<td align="left"><b>Letzter Log-In am</b></td>
		<td colspan="2"><?echo getDatumFromDateTime($tippspielbenutzer->getUser_lastvisit());?></td>
	</tr>
</table>
</form>


