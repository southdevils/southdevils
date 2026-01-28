<?php
// Verbindung Öffnen
	include_once 'southdevils/db.php';
	include_once 'southdevils/funktionen.php';
	include_once 'southdevils/sql/sql.php';

	$DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
	if (mysqli_connect_errno())
	{
	    return 0;
	}

	$DBConn2 = new MySQLi($hostname, $username, $password, $databasename);
	if (mysqli_connect_errno())
	{
	    return 0;
	}
	
	$saison = 2024;
	$liga = 2;
	$wettbewerb = 'liga';
	$aktuellerSpieltag = 1;
	
	if ($spieltagsanzeige == "")
	{
	   $spieltagsanzeige = getAktuellenSpieltag($saison, $liga, $wettbewerb, $DBConn1);
	}
	
	$SQL1 = SQL_getAktuelleSaison($DBConn1);
	if ($stmt1 = $DBConn1->prepare($SQL1))
	{
	    $stmt1->execute(); /* execute statement */
	    $stmt1->bind_result($saison); /* bind result variables */
	    while ($stmt1->fetch())/* fetch values */
	    {
	        $saison= $saison;
	    }
	}
	$stmt1->close();/* close statement */
	
	$SQL2 = SQL_getAktuellenSpieltag($saison, $liga, $wettbewerb);
	if ($stmt1 = $DBConn1->prepare($SQL2))
	{
	    $stmt1->execute(); /* execute statement */
	    $stmt1->bind_result($aktuellerSpieltag); /* bind result variables */
	    while ($stmt1->fetch())/* fetch values */
	    {
	        $aktuellerSpieltag = $aktuellerSpieltag;
	    }
	}
	
	if ($aktuellerSpieltag == "")
	{
	    $aktuellerSpieltag = 1;
	}
	
	$stmt1->close();/* close statement */
	
	// Nach der Saison
	if ($aktuellerSpieltag == 34)
	{
	    $anzeigetext = "Is noch ne Weile";
	}
	
	$Platz_Hertha = getAktuellenPlatzVonTeam($saison, $liga, $aktuellerSpieltag, 'Hertha BSC', $DBConn1);
	
//Ausgabe der Tabelle:
?>

<div id="tr_Col_DBlue" style="height:30px; padding-top:3px; font-size: 170%; font-family: Tahoma, Arial, Helvetica, Sans-Serif; text-align: center;"><span id="c0">Count-Down<br></span></div>
<div id="tr_Col_LBlue" style="font-size:110%; margin-top: -20px;  text-align: center;font-family: Tahoma, Arial, Helvetica, Sans-Serif;"><span id="c1"></span> <span id="c2"><?php echo $anzeigetext;?></span><br>bis zum n&auml;chsten Spiel.<br></div>
<h3>Tabelle</h3>
<table class="table">
        	<tr id="tr_Col_DBlue" style="line-height:110%; font-weight: bold; border-collapse: collapse; border: solid 1px #038BB5;">
				<td align="left" style="border-collapse: collapse; border: solid 1px #038BB5; font-size:13px; font-family: Arial;">Pl.</td>
				<td align="left" style="border-collapse: collapse; border: solid 1px #038BB5; font-size:13px; font-family: Arial;">Team</td>
				<td align="center" style="border-collapse: collapse; border: solid 1px #038BB5; font-size:13px; font-family: Arial;">Pkt.</td>
			</tr>
<?
				
			$SQL1 = SQL_getTabelleFromSaisonUndLiga($saison, $liga, $spieltagsanzeige);
			
			//Team-Counter
			$Teamnummer = 0;
			$Platz = 0;
			
			if ($stmt1 = $DBConn1->prepare($SQL1))
			{
			    $stmt1->execute(); /* execute statement */
			    $stmt1->bind_result($Platz, $saison,$teamname,$gesamtpunkte,$gesamtgegenpunkte,$gesamtpunktemitabzug,$heimpunkte,$auswpunkte,$heimgegenpunkte,$auswgegenpunkte,$Toregesamt,$Gegentoregesamt,$Tordifferenz,$Siege,$Unentschieden,$Niederlagen,$heimsiege,$heimniederlagen,$heimunentschieden,$auswsiege,$auswniederlagen,$auswunentschieden); /* bind result variables */
			    while ($stmt1->fetch())/* fetch values */
			    {
			        If (($Platz >= $Platz_Hertha-3 ) AND ($Platz <= $Platz_Hertha+3 ))
			        {
			            // Einzelne Felder farbig markieren
			            if ($Platz == $Platz_Hertha)
			            {
			                $tab_id= 'id="tr_Col_LBlue"';
			                $styletext ="font-size:100%; font-weight:bold; line-height:110%; border-collapse: collapse; border: solid 1px #038BB5; font-size:11px; font-family: Arial;";
			            }
			            else
			            {	$tab_id='id="tr_Col_VLBlue"';
			                $styletext ="font-size:80%; font-weight:normal; line-height:110%; border-collapse: collapse; border: solid 1px #038BB5; font-size:11px; font-family: Arial;";
			            }
			        
			        
			        // Jetzt folgt die Ausgabe von allem
			    ?>
					<tr <?=$tab_id;?> style="text-align:left; <?=$styletext;?> ">
						<td style="text-align: center;"><?=$Platz;?></td>
						<td><?php echo mb_convert_encoding($teamname, 'UTF-8', 'ISO-8859-1');?></td>
						<td style="text-align: center;"><?=$gesamtpunktemitabzug;?></td>
					</tr>
				<?
			        }		  
			     }
							
			}
?>

		</table>
		<h3 style="margin-top: -25px;">Spiele</h3>
		<table class="table" style="margin-top: -25px; border-collapse: collapse; border: solid 1px #038BB5; font-family: Tahoma, Arial, Helvetica, Sans-Serif;">
       	<tr style="border-collapse: collapse; border: solid 1px #038BB5;">
       		<th id="tr_Col_DBlue" colspan="2" style="font-size: 16px; border-collapse: collapse; border: solid 1px #038BB5; height:30px; text-align: center;">aktuelle Spiele:</td>
        </tr>
<?	
		
		//Spieltage anzeigen
		
		$startdatum = time(); //Zeitstempel von JETZT
		If ($aktuellerSpieltag <= 1)
		{
			$enddatum = strtotime("+14 weeks", $startdatum); // JETZT + 4 Wochen
			$startdatum = strtotime("-20 days", $startdatum); // JETZT - 10 Tage
		}
		else 
		{
			$enddatum = strtotime("+4 weeks", $startdatum); // JETZT + 4 Wochen
			$startdatum = strtotime("-14 days", $startdatum); // JETZT - 10 Tage
		}
			
		//Formatieren für SQL-Abfrage
		$startdatum = date("Y-m-d", $startdatum); 
		$enddatum = date("Y-m-d", $enddatum); 
			
		
		$SQL6 = "SELECT * FROM saison WHERE datum between '$startdatum' AND '$enddatum' AND saison = $saison and (Heim_Team_ID = 1 or Ausw_Team_ID = 1) Order By Datum, ID limit 5";
		$result6 = $DBConn1->query($SQL6);
		while ($row = $result6->fetch_assoc())
		{

			//Datum in Zeitstempel wandeln und dann ins korrekte Format umwandeln
			$DATUM= strtotime($row["Datum"]);
			$ZEIT = substr($row["Uhrzeit"],0,5);
			$wettbewerb = $row["Wettbewerb"];
			
			$tag[0] = "So";
			$tag[1] = "Mo";
			$tag[2] = "Di";
			$tag[3] = "Mi";
			$tag[4] = "Do";
			$tag[5] = "Fr";
			$tag[6] = "Sa";
			$tagnummer = date("w", $DATUM); // Tag ermitteln
						
			$DATUM= $tag[$tagnummer] . ", " . date("d.m.Y", $DATUM) . " " . $ZEIT . "h"; 
		
			if ($wettbewerb == "DFB" or $wettbewerb == "dfb")
			{
				$idtag = "tr_Col_DFB";
			}
			elseif ($wettbewerb == 'el')
			{
			    $idtag = "tr_Col_EL";
			}
			elseif ($wettbewerb == 'cl')
			{
			    $idtag = "tr_Col_CL";
			} 
			else
			{
				$idtag = "tr_Col_LBlue";
			}
			?>
		<tr>
			<td colspan="2" id="<?=$idtag;?>" style="font-size:100%; font-weight:bold; line-height:140%; border-collapse: collapse; border: solid 1px #038BB5;"><u><?=$DATUM;?>,<br><?=$row["Spieltag"]?>.Spieltag (<?=$wettbewerb;?>)</u></td>
		</tr>
		<tr id="tr_Col_VLBlue" style="text-align:left; font-weight:normal; line-height:140%;">
			<td width="80%" style="font-size:100%; border-collapse: collapse; border: solid 1px #038BB5;"><?=mb_convert_encoding($row["Heim_Team"], 'UTF-8', 'ISO-8859-1');?> -<br /><?=mb_convert_encoding($row["Ausw_Team"], 'UTF-8', 'ISO-8859-1');?></td>
			<td width="20%" style="font-size:100%; border-collapse: collapse; border: solid 1px #038BB5; text-align: center;" align="center"><strong><?=$row["Heim_Tore"];?> : <?=$row["Ausw_Tore"];?></strong></td>
		</tr>
<?
		}
?>
		</table>
<? 
	// Für Counter
	$counter_datum_nextgame = getNaechstesHerthaSpiel($saison, $DBConn1); 
	$counter_datum_nextgame = date("F d, Y H:i:s", $counter_datum_nextgame);
?>
<script type='text/javascript'>
// Erstellt mit dem Countdown-Generator - Homepage-Total.de
// Die Monatsnamen bitte in englisch eintragen (Monatsname, Tag, Jahr, Uhrzeit)
var end = new Date('<?=$counter_datum_nextgame;?>');

function toSt2(n) {
  var s = '';
  if (n < 10) {
   s += '0';
  }
  return (s + n).toString();
}

function toSt3(n) {
  var s = '';
  if (n < 10) {
   s += '00';
  }
  else if (n < 100) {
   s += '0';
  }
  return (s + n).toString();
}

function countdown() {
  var d = new Date();
  var count = Math.floor(end.getTime() - d.getTime());
  if (count > 0) {
    var miliseconds = toSt3(count%1000); count = Math.floor(count/1000);
    var seconds = toSt2(count%60); count = Math.floor(count/60);
    var minutes = toSt2(count%60); count = Math.floor(count/60);
    var hours = toSt2(count%24); count = Math.floor(count/24);
    var days = count;
    document.getElementById('c1').innerHTML = days + ' Tage';
    document.getElementById('c2').innerHTML = hours + ':' + minutes + ':' + seconds
    setTimeout('countdown()', 100);
  }
}
countdown();
</script>