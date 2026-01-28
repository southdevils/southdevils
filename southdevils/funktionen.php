<?php
function __________FUNKTIONENFUERJOOMLA()
{
    return 0;
}

//Ermittelt den Usernamen anhand der UserID
function checkJoomlauserID($userID, $connection)
{
    $SQL = "SELECT joomlauserID FROM benutzer WHERE joomlauserID = $userID";
    
    $result_getJoomlauserID = mysql_query($SQL, $connection);
    while ($row_getJoomlauserID = mysql_fetch_array($result_getJoomlauserID))
    {
        $ID = $row_getJoomlauserID["joomlauserID"];
    }
    
    if ($ID > 0 )
    {
        return $ID;
    }
    else
    {
        return 0;
    }
}

function __________TIPPSPIELUSERFUNKTIONEN()
{
	return 0;
}

//Ermittelt den Usernamen anhand der UserID
function getUsername($userID, $connection)
	{
		$SQL = "SELECT username FROM tippspieluser WHERE ID = $userID";
	
		$result_getUsername = mysql_query($SQL, $connection);
		while ($row_getUsername = mysql_fetch_array($result_getUsername))
		{
			$username = $row_getUsername["username"];
		}
		
		if ($username == "" )
		{
			return 0;
		}
		else
		{
			return $username;
		}
	}


//Ermittelt den Usernamen anhand der UserID
function getUserID($username, $connection)
	{
		$SQL = "SELECT ID FROM tippspieluser WHERE username = '$username'";
	
		$result_getUsername = mysql_query($SQL, $connection);
		while ($row_getUsername = mysql_fetch_array($result_getUsername))
		{
			$ID = $row_getUsername["ID"];
		}
		
		if ($ID == "" )
		{
			return 0;
		}
		else
		{
			return $ID;
		}
	}

//Prüft anhand des spielernamens und Kennwort, ob Zugang oder nicht
function getUserIDFromUserName($userName, $userPassword, $connection)
	{
	
		$userPassword = md5($userPassword);
		$SQL = "SELECT ID FROM tippspieluser WHERE username = '$userName' and user_password = '$userPassword'";
		
		$result_getUserIDFromUserName = mysql_query($SQL, $connection);
		while ($row_getUserIDFromUserName = mysql_fetch_array($result_getUserIDFromUserName))
		{
			$ID = $row_getUserIDFromUserName["ID"];
		}
		
		if ($ID == "" )
		{
			return 0;
		}
		else
		{
			return $ID;
		}
	}

//Prüft anhand des spielernamens und Kennwort, ob Zugang oder nicht
function getEmailFromUserName($userName, $connection)
	{
	
		$SQL = "SELECT user_email FROM tippspieluser WHERE username = '$userName'";
		
		$result_getEmailFromUserName = mysql_query($SQL, $connection);
		while ($row_getEmailFromUserName = mysql_fetch_array($result_getEmailFromUserName))
		{
			$email = $row_getEmailFromUserName["user_email"];
		}
		
		if ($email == "" )
		{
			return 0;
		}
		else
		{
			return $email;
		}
	}
	
	
//Prüft anhand der userID und Kennwort, ob Zugang oder nicht
function checkUser($userID, $userPassword, $connection)
	{
		$SQL = "SELECT ID FROM tippspieluser WHERE ID = $userID and user_password = '$userPassword'";
	
		$result_checkUser = mysql_query($SQL, $connection);
		while ($row_checkUser = mysql_fetch_array($result_checkUser))
		{
			$ID = $row_checkUser["ID"];
		}
		
		if ($ID > 0)
		{
			return $ID;
		}
		else
		{
			return 0;
		}
	}
	


//Prüft anhand der ID die Liga
function getLigaFromUserID($userID, $connection)
	{
		$SQL = "SELECT liga FROM tippspieluser WHERE ID = $userID";
		$result_getLigaFromUserID = mysql_query($SQL, $connection);
		while ($row_getLigaFromUserID = mysql_fetch_array($result_getLigaFromUserID))
		{
			$liga = $row_getLigaFromUserID["liga"];
		}
		
		if ($liga == "" )
		{
			return 0;
		}
		else
		{
			return $liga;
		}
	}


//ermittelt die aktuelle Platzierung
function getPlatzFromUserID($userID, $connection)
	{
		$SQL = "SELECT aktuelleplatzierung FROM tippspieluser WHERE ID = $userID";
		$result_getPlatzFromUserID = mysql_query($SQL, $connection);
		while ($row_getPlatzFromUserID = mysql_fetch_array($result_getPlatzFromUserID))
		{
			$platz = $row_getPlatzFromUserID["aktuelleplatzierung"];
		}
		
		if ($platz == "" )
		{
			return "-";
		}
		else
		{
			return $platz;
		}
	}

	//ermittelt die aktuelle Platzierung
	function getPlatzFromUserIDLiga2($userID, $connection)
	{
	    $SQL = "SELECT aktuelleplatzierung2 FROM tippspieluser WHERE ID = $userID";
	    $result_getPlatzFromUserID = mysql_query($SQL, $connection);
	    while ($row_getPlatzFromUserID = mysql_fetch_array($result_getPlatzFromUserID))
	    {
	        $platz = $row_getPlatzFromUserID["aktuelleplatzierung2"];
	    }
	    
	    if ($platz == "" )
	    {
	        return "-";
	    }
	    else
	    {
	        return $platz;
	    }
	}



//ermittelt die aktuelle Platzierung der Einzelwertung
function getAnzahlAktiveTipper($Saison, $connection)
{
	$result_aktivetipper = mysql_query ("SELECT count(*) AS aktivetipper FROM tippspieluser WHERE aktiv = -1 AND status = 1", $connection);
	while ($row4 = mysql_fetch_array($result_aktivetipper))
	{	
		$aktiveTipper = $row4["aktivetipper"];
	}
	if ($aktiveTipper == "" )
	{
		return 0;
	}
	else
	{
		return $aktiveTipper;
	}
}


	
	//ermittelt die aktuelle Platzierung
function getVorherigerPlatzFromUserID($userID, $connection)
	{
		$SQL = "SELECT vorherigeplatzierung FROM tippspieluser WHERE ID = $userID";
		$result_getPlatzFromUserID = mysql_query($SQL, $connection);
		while ($row_getPlatzFromUserID = mysql_fetch_array($result_getPlatzFromUserID))
		{
			$platz = $row_getPlatzFromUserID["vorherigeplatzierung"];
		}
		
		if ($platz == "" )
		{
			return "-";
		}
		else
		{
			return $platz;
		}
	}
	
	//ermittelt die aktuelle Platzierung
	function getVorherigerPlatzFromUserIDLiga2($userID, $connection)
	{
	    $SQL = "SELECT vorherigeplatzierung2 FROM tippspieluser WHERE ID = $userID";
	    $result_getPlatzFromUserID = mysql_query($SQL, $connection);
	    while ($row_getPlatzFromUserID = mysql_fetch_array($result_getPlatzFromUserID))
	    {
	        $platz = $row_getPlatzFromUserID["vorherigeplatzierung2"];
	    }
	    
	    if ($platz == "" )
	    {
	        return "-";
	    }
	    else
	    {
	        return $platz;
	    }
	}
	
//Gibt den Namen der ID
function getBenutzernameFromUserID($userID, $connection)
	{
		$SQL = "SELECT vorname, name FROM tippspieluser WHERE ID = $userID";
		$result_getBenutzernameFromUserID = mysql_query($SQL, $connection);
		while ($row_getBenutzernameFromUserID = mysql_fetch_array($result_getBenutzernameFromUserID))
		{
			$name = $row_getBenutzernameFromUserID["vorname"] . " " . $row_getBenutzernameFromUserID["name"]; 
		}
		
		if ($name == "" )
		{
			return 0;
		}
		else
		{
			return $name;
		}
	}
	
//Gibt den Namen der ID
function getPasswordFromUserID($userID, $connection)
	{
		$SQL = "SELECT user_password FROM tippspieluser WHERE ID = $userID";
		$result_getPasswordFromUserID = mysql_query($SQL, $connection);
		while ($row_getPasswordFromUserID = mysql_fetch_array($result_getPasswordFromUserID))
		{
			$password = $row_getPasswordFromUserID["user_password"];
		}
		
		if ($password == "" )
		{
			return 0;
		}
		else
		{
			return $password;
		}
	}



function __________LOG_DESIGN_FUNKTIONEN()
{
	return 0;
}


//Schreibt was in die Log-Datei
function writeLogFileData($logtext, $logtype)
	{
	    $logfile = fopen($_SERVER['DOCUMENT_ROOT'] . "/southdevils5/southdevils/logs/logfile.log", "a"); // wird die Logdatei geöffnet
		fwrite($logfile, $logtext); // in die Logdatei geschrieben
		fclose($logfile); // und zum Schluss wird die Logdatei wieder geschlossen
	}

//Schreibt was in die Log-Datei
function writeErrorLogFileData($logtext, $logtype)
	{
		$datum = date('Y-m-d', time());
		$datum = (string) $datum;
		$zeit = date('H:i', time());
		$zeit = (string) $zeit;
		
		$logfile = fopen($_SERVER['DOCUMENT_ROOT'] . "/fanclub/logs/fehler.log", "a"); // wird die Logdatei geöffnet
		fwrite($logfile, $datum . " " . $zeit . " : " . $logtext); // in die Logdatei geschrieben
		fclose($logfile); // und zum Schluss wird die Logdatei wieder geschlossen
	}

function getHeader($headline1, $headline2, $headline3)
{
	//$bild1 = $_SESSION['bild1'];
	//$bild2 = $_SESSION['bild2'];
	
	$bild1 = "/southdevils/images/teufel.gif";
	$bild2 = "/southdevils/images/teufel.gif";
?>	
	    	<div id="abstand1">
            <div id="headleft">
                <img src="<?=$bild1;?>" id="imgteufel" alt=""/>        
            </div>
            <div id="headright">
                <img src="<?=$bild2;?>" id="imgteufel" alt="" />        
            </div>
            <div id="headcenter">
                <h1><?=$headline1;?></h1>
                <h2><?=$headline2;?></h2>
            </div>
	  	</div>
		<div id="trenner">
			<div id="trenner_links"><?=$lang['INFOS'];?></div>
            <div id="trenner_rechts"><?=$headline3;?></div>
        </div>
<?
}

function getHeaderTippspiel($headline1, $headline2, $headline3)
{
	$bild1 = "/southdevils/images/teufel.gif";
	$bild2 = "/southdevils/images/teufel.gif";
?>	
	    	<div id="abstand1">
            <div id="headleft">
                <img src="<?=$bild1;?>" id="imgteufel" alt=""/>        
            </div>
            <div id="headright">
                <img src="<?=$bild2;?>" id="imgteufel" alt="" />        
            </div>
            <div id="headcenter">
                <h1><?=$headline1;?></h1>
                <h2><?=$headline2;?></h2>
            </div>
	  	</div>
		<div id="trenner">
            <div id="trenner_mitte"><?=$headline3;?></div>
        </div>
<?
}

function __________CHECKFUNKTIONEN()
{
	return 0;
}


function check_email($email, $tdl_check = 1)
	{

		// Die Überprüfung auf Zusatszeichen ist für die de-Domain optmiert und wird bei de Domains verwendet!!
		// $tdl_check = 1 -> Es werden alle gültigen TLD überprüft
		// $tdl_check = 0 -> Es wird sind eingetragene TLD gültig
		
		// Die Liste der TLD kann erweitert werden, einfach weitere anfügen immer mit einem | dazwischen
		$tld = ($tdl_check == 1) ? '([a-zA-Z]{2,4})' : 'de|com|org|biz|info|net';
		
		// Ab hier nichts mehr ändern
		
		// Sonderzeichen
		$tld_s_zeichen = preg_match('/\.de$/isU', $email) ? 'áàâåäãæcçéèêëíìîïñóòoôöoõøoúùûüuýyÿzðþß' : '';
				
		// Allgemeine Überprüfung auf Format, Zeichenlänge und TLD
		$pattern[0] = '/^[_a-z0-9]+(\.[_a-z0-9-]+)*@[_a-z0-9-'. $tld_s_zeichen .']{3,63}+(\.[_a-z0-9-'. $tld_s_zeichen .']{3,63}+)*\.'. $tld .'$/isU';
		
		// Überprüfung auf - am Anfang und Ende und an dritter vierter Position
		$pattern[1] = '/@[-]|[-]\.|\.[-]|@..[-]{2,}|\...[-]{2,}/U';
		
		// Überprüfung auf min. ein Buchstabe
		$pattern[2] = '/@(.*[a-z'. $tld_s_zeichen .']+.*)(\..*[a-z'. $tld_s_zeichen .']+.*)*\.'. $tld .'$/isU';
		
		return (!preg_match($pattern[0], $email) || preg_match($pattern[1], $email) || !preg_match($pattern[2], $email)) ? false : true;
	}

   function check_number($nummer)
   {
      if (preg_match("=^[0-9]+$=i",$nummer)) {
         return "true";
      } 
      else {
         return "false";
      }
   }

   function check_checkbox_state($value)
   {
      if (($value == 1) or ($value == -1))
      {
         return 'checked="checked"';
      } 
      else 
      {
         return "";
      }
   }
   
   
   function checkbox_convert_state($value)
   {
      if (($value == "on") or ($value == "true") or ($value == 1) or ($value == -1) )
      {
         return 1;
      } 
      else 
      {
         return 0;
      }
   }
   
	//Datum prüfen
	function checkdatum($datum)
	{
		$res = preg_match ("/^([0-9]{1,2})[.]([0-9]{1,2})[.]([0-9]{2,4})$/", $datum, $matches);
		if (!$res) 
		{
		  	return "false";
		}
		
		$tag = $matches[1];
		$monat = $matches[2];
		$jahr = $matches[3];
		
		if (checkdate($monat, $tag, $jahr)) 
		{
		  	return "true";
		}
		else
		{
			return "false";

		}
	}

	//Wandelt ein DB-Date in ein Datum TT-MM-YYYY um
	function getDatumFromDate($date)
	{
		if ($date == "")
		{
			return "";
		}
		else 
		{
			$datumtimestamp = strtotime ($date);
			$datum = date("d.m.Y", $datumtimestamp);
			
			if ($datum <> null)
			{
				return $datum;	
			}
			else 
			{
				return 0;
			}
		}
	}
	
	function getDateStringFromDate($date)
	{
		if ($date == "")
		{
			return " ";
		}
		else 
		{
			$datumtimestamp = strtotime ($date);
			$datum = date("Ymd", $datumtimestamp);
			
			if ($datum <> null)
			{
				return $datum;	
			}
			else 
			{
				return 0;
			}
		}
	}
	
	//Wandelt ein DB-DateTime in ein Datum TT-MM-YYYY hh:mm:ss um
	function getDatumFromDateTime($datetime)
	{
		$datumtimestamp = strtotime ($datetime);
		$datumzeit = date("d.m.Y H:i:s", $datumtimestamp);
		
		if ($datumzeit <> null)
		{
			return $datumzeit;	
		}
		else 
		{
			return 0;
		}
	}
	
	

function __________TIPPSPIELFUNKTIONEN()
{
	return 0;
}

function getAktuelleTippspielSaison($connection)
	{
		// Holt das Jahr der Saison fürs Tippspiel aus der Parametertabelle
		$result_Saison = mysql_query("Select Parameterwert as Saison FROM southdevilsparameter WHERE Parametername = 'Tippspielsaison'");
		$row = mysql_fetch_array($result_Saison);
		$Saison = $row['Saison'];
		return $Saison;
	}

// function getAktuelleSaison($connection)
// 	{
// 		// Holt das Jahr der Saison fürs Tippspiel aus der Parametertabelle
// 		$result_Saison = mysql_query("Select Parameterwert as Saison FROM southdevilsparameter WHERE Parametername = 'Saison'");	
// 		$row = mysql_fetch_array($result_Saison);
// 		$Saison = $row['Saison'];
// 		return $Saison;
// 	}
	
	
	
	
function getLigaHerthaBSC($connection)
	{
		// Holt das Jahr der Saison fürs Tippspiel aus der Parametertabelle
		$result_LigaHerthaBSC = mysql_query("Select Parameterwert as LigaHerthaBSC FROM southdevilsparameter WHERE Parametername = 'LigaHerthaBSC'");	
		$row = mysql_fetch_array($result_LigaHerthaBSC);
		$LigaHerthaBSC = $row['LigaHerthaBSC'];
		return $LigaHerthaBSC;
	}
	
function getDFBTeilnehmerzahl($connection)
	{
		$Teilnehmer = 0;
		// Holt das Jahr der Saison fürs Tippspiel aus der Parametertabelle
		$result_Teilnehmer = mysql_query("Select Count(ID) as teilnehmer from tippspieluser where dfbteilnahme = 1 and Status in(1,3) and aktiv = -1");	
		$row = mysql_fetch_array($result_Teilnehmer);
		$Teilnehmer = $row['teilnehmer'];
		return $Teilnehmer;
	}
	
function getAnpfiffErstesSpiel($spieltag, $wettbewerb, $saison, $connection)
	{
	if (($wettbewerb == 'DFB') or ($wettbewerb == 'cl') or ($wettbewerb == 'el')) 
		{
			$SQL = "SELECT Datum, Uhrzeit FROM saison WHERE Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison order by Datum, Uhrzeit limit 1";
		}
		else
		{
			$SQL = "SELECT Datum, Uhrzeit FROM saison WHERE Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison and (Liga = 1 OR (Heim_Team_ID = 1 OR Ausw_Team_ID = 1)) order by Datum, Uhrzeit limit 1";
		}
				
		$result_getAnpfiffErstesSpiel = mysql_query($SQL, $connection);
		while ($row_getAnpfiffErstesSpiel = mysql_fetch_array($result_getAnpfiffErstesSpiel))
		{
			$datum = $row_getAnpfiffErstesSpiel["Datum"];
			$uhrzeit = $row_getAnpfiffErstesSpiel["Uhrzeit"];
		}
		
		$datumzeit = strtotime ($datum . " " . $uhrzeit );
		return $datumzeit;	
	}

function getAnpfiffErstesLigaSpiel($spieltag, $Liga, $saison, $connection)
	{

		If ($Liga == 2)
		{
			$SQL = "SELECT Datum, Uhrzeit FROM saison WHERE Spieltag = $spieltag AND Liga = $Liga AND Wettbewerb = 'Liga' AND Saison = $saison order by Datum, Uhrzeit limit 1";		}
		else 
		{
			$SQL = "SELECT Datum, Uhrzeit FROM saison WHERE Spieltag = $spieltag AND Liga = $Liga AND Wettbewerb = 'Liga' AND Saison = $saison order by Datum, Uhrzeit limit 1";		
		}
				
		$result_getAnpfiffErstesSpielLiga1 = mysql_query($SQL, $connection);
		while ($row_getAnpfiffErstesSpielLiga1 = mysql_fetch_array($result_getAnpfiffErstesSpielLiga1))
		{
			$datum = $row_getAnpfiffErstesSpielLiga1["Datum"];
			$uhrzeit = $row_getAnpfiffErstesSpielLiga1["Uhrzeit"];
		}
		
		$datumzeit = strtotime ($datum . " " . $uhrzeit );
		return $datumzeit;	
	}
	
	function getNächstesHerthaSpiel($saison, $connection)
	{
		$SQL = "SELECT Datum, Uhrzeit FROM saison WHERE (Heim_Team_ID = 1 or Ausw_Team_ID = 1) AND Heim_Tore is null AND Saison = $saison order by Datum, Uhrzeit limit 1";
				
		$result_getNächstesHerthaSpiel = mysql_query($SQL, $connection);
		while ($row_getNächstesHerthaSpiel = mysql_fetch_array($result_getNächstesHerthaSpiel))
		{
			$datum = $row_getNächstesHerthaSpiel["Datum"];
			$uhrzeit = $row_getNächstesHerthaSpiel["Uhrzeit"];
		}
		
		$datumzeit = strtotime ($datum . " " . $uhrzeit );
		return $datumzeit;	
	}	



function getNaechstenLigaSpielTag($saison, $Liga, $connection)
	{
		$Spieltag = 0;
		
		$startdatum = time(); //Zeitstempel von JETZT
			
		//Formatieren für SQL-Abfrage
		$startdatum = date("Y-m-d", $startdatum);
		
		$SQL = "SELECT Spieltag FROM saison WHERE datum >= '$startdatum' AND Saison = $saison and Wettbewerb = 'Liga' and Liga = $Liga order by Datum, Uhrzeit limit 1";
				
		$result_getNaechstenSpielTag = mysql_query($SQL, $connection);
		while ($row_getNaechstenSpielTag = mysql_fetch_array($result_getNaechstenSpielTag))
		{
			$Spieltag = $row_getNaechstenSpielTag["Spieltag"];
		}

		return $Spieltag;	
	}		

function getTimestampNächstesSpiel($saison, $wettbewerb, $connection)
	{
		$startdatum = time(); //Zeitstempel von JETZT
			
		//Formatieren für SQL-Abfrage
		$startdatum = date("Y-m-d", $startdatum); 
			
		//Ermitteln der Parameter des nächsten Spieltags
		$SQL = "SELECT * FROM saison WHERE datum >= '$startdatum' AND Wettbewerb = '$wettbewerb' AND Saison = $saison order by datum limit 1";
			
		$result_nextgame = mysql_query ($SQL, $connection);
		if ($row_nextgame = mysql_fetch_array($result_nextgame))
		{
			$datum_nextgame = $row_nextgame["Datum"];
			$spieltag_nextgame = $row_nextgame["Spieltag"];
			$saison_nextgame = $row_nextgame["Saison"];
		
			//Anpfiff des ersten Spiels des Spieltags ermitteln
 			$anpfiff_nextgame = getAnpfiffErstesSpiel($spieltag_nextgame, $wettbewerb, $saison_nextgame, $connection);
		}
	return $anpfiff_nextgame;
	}	

function getTimestampNächstesLigaSpiel($saison, $Liga, $connection)
	{
		$startdatum = time(); //Zeitstempel von JETZT
			
		//Formatieren für SQL-Abfrage
		$startdatum = date("Y-m-d", $startdatum); 
			
		//Ermitteln der Parameter des nächsten Spieltags
		$SQL = "SELECT * FROM saison WHERE datum >= '$startdatum' AND Wettbewerb = 'Liga' AND Liga = $Liga AND Saison = $saison order by datum limit 1";
			
		$result_nextgame = mysql_query ($SQL, $connection);
		if ($row_nextgame = mysql_fetch_array($result_nextgame))
		{
			$datum_nextgame = $row_nextgame["Datum"];
			$spieltag_nextgame = $row_nextgame["Spieltag"];
			$saison_nextgame = $row_nextgame["Saison"];
		
			//Anpfiff des ersten Spiels des Spieltags ermitteln
 			$anpfiff_nextgame = getAnpfiffErstesLigaSpiel($spieltag_nextgame, $Liga, $saison_nextgame, $connection);
		}
	return $anpfiff_nextgame;
	}	

function checkAbgabeschluss($Spielbeginn_timestamp)
	{
		//return 1;
		
		// frei zur Ansicht, aber gesperrt zum tippen
		if ($Spielbeginn_timestamp <= strtotime('now'))
		{
			return 0; 
		}
		else //keine Ergebnisse anzeigen, aber tippen erlauben
		{
			return 1;
		}
	}

function checkSpielrundeVorhanden($wettbewerb, $saison, $spieltag, $connection)
	{
		$spieltag_vorhanden = 0;
		$SQL = "SELECT * FROM saison WHERE Wettbewerb = '$wettbewerb' AND Saison = $saison AND Spieltag = $spieltag limit 1";
			
		$result_vorhanden = mysql_query ($SQL, $connection);
		if ($row_vorhanden = mysql_fetch_array($result_vorhanden))
		{
			$spieltag_vorhanden = $row_vorhanden["Spieltag"];
		}
		
		// wenn Spieltag vorhanden, dann return = 1
		if ($spieltag_vorhanden > 0)
		{
			return 1; 
		}
		else //Spielrunde noch nicht vorhanden
		{
			return 0;
		}
	}
	
	
function checkShowtipps($eingabe, $ausgabe, $connection)
	{
		
		$value = "true";
		
		$SQL = "SELECT Parameterwert FROM southdevilsparameter WHERE Parametername = 'showtipps' limit 1";
		$result_checkAbgabeschluss = mysql_query($SQL, $connection);
		while ($row_checkAbgabeschluss = mysql_fetch_array($result_checkAbgabeschluss))
		{
			$value = $row_checkAbgabeschluss["Parameterwert"];
		}
		
		//Wenn false, dann den Ersatz-String anzeigen, sonst den Eingabe-Wert, also das Ergebnis
		if ($value == "false")
		{
			return $ausgabe;
		}
		else 
		{
			return $eingabe;
		}
	}	
	

// function getAktuellenSpieltag($Saison, $Wettbewerb, $connection)
// 	{
// 		$aktuellerSpieltag = 1;
		
// 		$startdatum = time(); //Zeitstempel von JETZT
			
// 		//Formatieren für SQL-Abfrage
// 		$startdatum = date("Y-m-d", $startdatum);
		
// 	    //aktuellen Spieltag ermitteln
// 		$result_aktuellerSpieltag = mysql_query ("SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE datum <= '$startdatum' AND saison = $Saison AND Wettbewerb = '$Wettbewerb'", $connection);
// 		while ($row_aktuellerSpieltag = mysql_fetch_array($result_aktuellerSpieltag))
// 		{
// 			//Für Auswahl eins hoch setzen auf nächsten Spieltag
// 			$aktuellerSpieltag = $row_aktuellerSpieltag["akt_Spieltag"];
// 		}

// 		if ($aktuellerSpieltag == "")
// 		{
// 			return 1;
// 		}
// 		else 
// 		{
// 			return $aktuellerSpieltag;
// 		}
		
// 	}



	/**
	* getAktuellenSpieltagFrauen<br>
	* Ermittelt den aktuellen Spieltag einer Saison und Wettbewerb und optional der Liga
	* @param saison
	* @param liga (optional, 0 wenn nicht gewünscht )
	* @param wettbewerb
	* @return aktuellen Spieltag
	*/
	function getAktuellenSpieltagFrauen($saison, $liga, $wettbewerb)
	{
	    include 'southdevils/db.php';
	    
	    $DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
	    if (mysqli_connect_errno())
	    {
	        return 0;
	    }
	    
	    $aktuellerSpieltag = 0;
	    $SQL1 = SQL_Frauen_getAktuellenSpieltag($saison, $liga, $wettbewerb);
	    
	    if ($stmt1 = $DBConn1->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($aktuellerSpieltag); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $aktuellerSpieltag = $aktuellerSpieltag;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($aktuellerSpieltag > 0)
	    {
	        return $aktuellerSpieltag;
	    }
	    else
	    {
	        return 0;
	    }
	}
	
	
	
	
	/**
	 * getTeamNameFromTeamID<br>
	 * Ermittelt den Teamnamen einer Mannschaft
	 * @return Teamname
	 */
	function getTeamNameFromTeamID($teamid)
	{
	    include 'southdevils/db.php';
	    
	    $DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
	    if (mysqli_connect_errno())
	    {
	        return 0;
	    }
	    
	    $teamname ="";
	    $SQL1 = SQL_getTeamNameFromTeamID($teamid);
	    
	    if ($stmt1 = $DBConn1->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($teamname); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $teamname = $teamname;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($teamname <> "")
	    {
	        return $teamname;
	    }
	    else
	    {
	        return "";
	    }
	}	

	function getNaechstesHerthaSpiel($saison, $connection)
	{
	    include 'southdevils/db.php';
	    
	    $DBConn1 = new MySQLi($hostname, $username, $password, $databasename);
	    if (mysqli_connect_errno())
	    {
	        return 0;
	    }
	    
	    $startdatum = date("Y-m-d", time());
	    $datum = 0;
        $uhrzeit = 0; 
        
	    $SQL1 = "SELECT Datum, Uhrzeit FROM saison WHERE Datum >= '$startdatum' AND (Heim_Team_ID = 1 or Ausw_Team_ID = 1) AND Heim_Tore is null AND Saison = $saison order by Datum, Uhrzeit limit 1";
	    
	    if ($stmt1 = $DBConn1->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($datum1, $uhrzeit1); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $datum = $datum1;
	            $uhrzeit = $uhrzeit1;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    $datumzeit = strtotime ($datum . " " . $uhrzeit );
	    return $datumzeit;
	}	
	
function getSpieltagStatus($Saison, $Wettbewerb, $Spieltag, $Liga, $connection)
	{
		$Spieltagsstatus = 0;
		
	    //aktuellen Spieltag ermitteln
	    if ($Liga > 0)
	    {
	    	$SQL = "SELECT count(*) AS anzahlSpiele FROM saison WHERE Heim_Tore is null AND Liga = $Liga AND Spieltag = $Spieltag AND Saison = $Saison AND Wettbewerb = '$Wettbewerb'";
	    }
	    else 
	    {
	    	$SQL = "SELECT count(*) AS anzahlSpiele FROM saison WHERE Heim_Tore is null AND Spieltag = $Spieltag AND Saison = $Saison AND Wettbewerb = '$Wettbewerb'";
	    }
		$result_Spieltagsstatus = mysql_query ($SQL, $connection);
		while ($row_Spieltagsstatus = mysql_fetch_array($result_Spieltagsstatus))
		{
			$Spieltagsstatus = $row_Spieltagsstatus["anzahlSpiele"];
		}

		if ($Spieltagsstatus == "") // Spieltag noch nicht angefangen
		{
			return -1;
		}
		elseif ($Spieltagsstatus == 0) // Spieltag abgeschlossen
		{
			return $Spieltagsstatus;
		}
		else // Anzahl fehlende Spiele
		{
			return $Spieltagsstatus;	
		}
		
	}
	
	
function getAktuellenLigaSpieltag($Saison, $Liga, $connection)
	{
		$aktuellerSpieltag = 1;
		
		$startdatum = time(); //Zeitstempel von JETZT
			
		//Formatieren für SQL-Abfrage
		$startdatum = date("Y-m-d", $startdatum);
		
	    //aktuellen Spieltag ermitteln
		$result_aktuellerSpieltag = mysql_query ("SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE datum <= '$startdatum' AND saison = $Saison AND Wettbewerb = 'Liga' AND Liga = $Liga", $connection);
		while ($row_aktuellerSpieltag = mysql_fetch_array($result_aktuellerSpieltag))
		{
			//Für Auswahl eins hoch setzen auf nächsten Spieltag
			$aktuellerSpieltag = $row_aktuellerSpieltag["akt_Spieltag"];
		}
		if ($aktuellerSpieltag == "")
		{
			return 1;
		}
		else 
		{
			return $aktuellerSpieltag;
		}
	}
	
	
function getAktuellenPokalSpieltag($Saison, $Wettbewerb, $connection)
	{
		$aktuellerSpieltag = 0;
		
	    //aktuellen Spieltag ermitteln
	    if (($Wettbewerb == "dfb") or ($Wettbewerb == "DFB"))
	    {
		    $SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE saison = $Saison AND Wettbewerb = '$Wettbewerb'";
	    }
	    else 
	    {
	    	$SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE Heim_Tore is not null AND saison = $Saison AND Wettbewerb = '$Wettbewerb'";
	    }
		$result_aktuellerSpieltag = mysql_query ($SQL, $connection);
		while ($row_aktuellerSpieltag = mysql_fetch_array($result_aktuellerSpieltag))
		{
			//Für Auswahl eins hoch setzen auf nächsten Spieltag
			$aktuellerSpieltag = $row_aktuellerSpieltag["akt_Spieltag"];
		}

		
		if ($aktuellerSpieltag == "")
		{
			$aktuellerSpieltag++;
			return $aktuellerSpieltag;
		}
		elseif ($aktuellerSpieltag > 0)
		{
			if (($Wettbewerb == "dfb") or ($Wettbewerb == "DFB"))
		    {
			    $aktuellerSpieltag = $aktuellerSpieltag;
		    }
		    else 
		    {
		    	$aktuellerSpieltag++;
		    }	
			return $aktuellerSpieltag;
		}
		else 
		{
			return $aktuellerSpieltag;
		}
		
	}
	
	
//Tipps eintragen (update oder insert
function SQLTippsEintragen($userID, $SpielID, $username, $Saison, $Spieltag, $Heim_Tipp, $Ausw_Tipp, $Wettbewerb, $Liga, $DBConn)
	{
		$datum = date('Y-m-d', time());
		$datum = (string) $datum;
		$zeit = date('H:i', time());
		$zeit = (string) $zeit;
		
	
		// Testen, ob der Spiel schon getippt wurde
 		$SQL = "SELECT Count(*) as anzahl FROM tippspieltipps WHERE SpielID = $SpielID AND spieltag=$Spieltag AND saison = $Saison AND liga = $Liga AND wettbewerb = '$Wettbewerb' and tippspieluserID = $userID";
 		$result_TippsVorhanden= $DBConn->query($SQL);
 		
	
		while ($row_TippsVorhanden= $result_TippsVorhanden->fetch_assoc())
		{
			$anzahl = $row_TippsVorhanden['anzahl']; 
		}
		
		// Wenn schon getippt, dann UPDATE
		if ($Heim_Tipp > -1 AND $Ausw_Tipp > -1)
		{
        	if ($anzahl > 0 )
        	{
        		$SQL = "Update tippspieltipps set Heim_Tipp = $Heim_Tipp, Ausw_Tipp = $Ausw_Tipp, datum = '$datum', zeit = '$zeit' ";
        		$SQL .= " WHERE SpielID = $SpielID AND tippspieluserID = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";		
        	}
        	else //Einfügen
        	{
        		$SQL = "Insert into tippspieltipps ( SpielID, tippspieluserID, username, saison, spieltag, datum, zeit, aktiv, wettbewerb, Heim_Tipp, Ausw_Tipp, liga)";
        		$SQL .= " values ($SpielID, $userID, '$username', $Saison, $Spieltag, '$datum', '$zeit', 1, '$Wettbewerb', $Heim_Tipp, $Ausw_Tipp, $Liga )";
        	}
     		$result = $DBConn->query($SQL);
     		$betroffeneZeilen = $DBConn->affected_rows;
    		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
		}
		else 
		{
		    $logtext = $username . " - Nicht alle Tipps getippt." . "\r\n";
		}
		$affected = $affected + $betroffeneZeilen;

		writeLogFileData($logtext, 1);
		return $affected;
}


	
//Tipppunkte eintrage
function SQLTippsAuswerten($userID, $SpielID, $username, $Saison, $Spieltag, $Heim_Tipp, $Ausw_Tipp, $Wettbewerb, $Liga, $connection)
	{

		$SQL = "SELECT * FROM saison WHERE Heim_Tore is not null AND ID = $SpielID AND spieltag = $Spieltag and saison = $Saison and Liga = $Liga and wettbewerb = '$Wettbewerb' order by spieltag, ID";
		$result_Spiele = mysql_query ($SQL, $connection);
		while ($row_Spiele = mysql_fetch_array($result_Spiele))
		{
			$heimteam = $row_Spiele["Heim_Team"];
			$auswteam = $row_Spiele["Ausw_Team"];
			$heimtore = $row_Spiele["Heim_Tore"];
			$auswtore = $row_Spiele["Ausw_Tore"];

			if ($heimtore <> "" and $auswtore <> "")
			{
				if ($Saison == 2009)
				{
					//korrektes Ergebnis
					if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
					{
						$Punkte = 5;
					}
					//Tordifferenz richtig
					elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
					{
						$Punkte = 3;
					}
					//Heimsieg
					elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
					{
						$Punkte = 1;
					}
					//Unentschieden
					elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
					{
						$Punkte = 3;
					}
					//Auswärtssieg
					elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
					{
						$Punkte = 1;
					}
					//NIX
					else
					{
						$Punkte = 0;
					}
					
				}
				else
				{
	
					//korrektes Ergebnis
					if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
					{
						$Punkte = 3;
					}
					//Tordifferenz richtig
					elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
					{
						$Punkte = 2;
					}
					//Heimsieg
					elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
					{
						$Punkte = 1;
					}
					//Unentschieden
					elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
					{
						$Punkte = 2;
					}
					elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
					{
						$Punkte = 1;
					}
					//NIX
					else
					{
						$Punkte = 0;
					}
				}
			}
			else
			{
				$Punkte = 0;
				return 0;
			}
			$SQL = "Update tippspieltipps set punkte = $Punkte ";
			$SQL .= " WHERE SpielID = $SpielID AND tippspieluserID = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);
				
		}
		$affected = $affected + mysql_affected_rows();

		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
		writeLogFileData($logtext, 1);
		return $affected;
}


//Tipppunkte eintrage
function SQLTipppaarungenAuswerten($tippspieluser, $tippspielusername, $Saison, $Spieltag, $Gesamtpunkte, $Wettbewerb, $Liga, $connection)
	{		
		
		$SQL = "Update tippspielsaison set Heim_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Heim_Team = '$tippspielusername' AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb' and Liga = $Liga";
		$update = mysql_query($SQL);	
		$affected = $affected + mysql_affected_rows();
	
	$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
	writeLogFileData($logtext, 1);
	
		$SQL = "Update tippspielsaison set Ausw_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Ausw_Team = '$tippspielusername' AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb' and Liga = $Liga";
		$update = mysql_query($SQL);
		$affected = $affected + mysql_affected_rows();
	
	$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
	writeLogFileData($logtext, 1);
	return $affected;
}

//Tipppunkte eintrage
function SQLTipppaarungenAuswertenDFB($tippspieluser, $Saison, $Spieltag, $Gesamtpunkte, $Wettbewerb, $connection)
	{		
		
		$SQL = "Update tippspielsaison set Heim_Tore_90 = $Gesamtpunkte, Heim_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Heim_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$update = mysql_query($SQL);	
		$affected = $affected + mysql_affected_rows();
			
		$SQL = "Update tippspielsaison set Ausw_Tore_90 = $Gesamtpunkte, Ausw_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Ausw_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$update = mysql_query($SQL);
		$affected = $affected + mysql_affected_rows();
	
//	$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
//	writeLogFileData($logtext, 1);
	return $affected;
}

//Tipppunkte eintrage
function SQLTippsAuswertenDFB($userID, $SpielID, $username, $Saison, $Spieltag, $Heim_Tipp, $Ausw_Tipp, $Wettbewerb, $connection)
	{

		$SQL = "SELECT * FROM saison WHERE ID = $SpielID AND spieltag = $Spieltag and saison = $Saison and wettbewerb = '$Wettbewerb' AND Heim_Tore is not null and Ausw_Tore is not null order by spieltag, ID";
		$result_Spiele = mysql_query ($SQL, $connection);
		while ($row_Spiele = mysql_fetch_array($result_Spiele))
		{
			$heimteam = $row_Spiele["Heim_Team"];
			$auswteam = $row_Spiele["Ausw_Team"];
			$heimtore = $row_Spiele["Heim_Tore_90"];
			$auswtore = $row_Spiele["Ausw_Tore_90"];


			if ($Saison == 2009)
			{
				//korrektes Ergebnis
				if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
				{
					$Punkte = 5;
				}
				//Tordifferenz richtig
				elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
				{
					$Punkte = 3;
				}
				//Heimsieg
				elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
				{
					$Punkte = 1;
				}
				//Unentschieden
				elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
				{
					$Punkte = 3;
				}
				//Auswärtssieg
				elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
				{
					$Punkte = 1;
				}
				//NIX
				else
				{
					$Punkte = 0;
				}
				
			}
			else
			{

				//korrektes Ergebnis
				if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
				{
					$Punkte = 3;
				}
				//Tordifferenz richtig
				elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
				{
					$Punkte = 2;
				}
				//Heimsieg
				elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
				{
					$Punkte = 1;
				}
				//Unentschieden
				elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
				{
					$Punkte = 2;
				}
				//Auswärtssieg
				elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
				{
					$Punkte = 1;
				}
				//NIX
				else
				{
					$Punkte = 0;
				}
			}
	
			$SQL = "Update tippspieltipps set punkte = $Punkte ";
			$SQL .= " WHERE SpielID = $SpielID AND tippspieluserID = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);			
		}
		$affected = $affected + mysql_affected_rows();

//		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
//		writeLogFileData($logtext, 1);
		return $affected;
}



//Tipppunkte eintrage
function SQLTippsAuswertenEuropa($userID, $SpielID, $username, $Saison, $Spieltag, $Heim_Tipp, $Ausw_Tipp, $Wettbewerb, $connection)
	{

		$SQL = "SELECT * FROM saison WHERE ID = $SpielID AND spieltag = $Spieltag and saison = $Saison and wettbewerb = '$Wettbewerb' AND Heim_Tore is not null and Ausw_Tore is not null order by spieltag, ID";
		$result_Spiele = mysql_query ($SQL, $connection);
		while ($row_Spiele = mysql_fetch_array($result_Spiele))
		{
			$heimteam = $row_Spiele["Heim_Team"];
			$auswteam = $row_Spiele["Ausw_Team"];
			$heimtore = $row_Spiele["Heim_Tore_90"];
			$auswtore = $row_Spiele["Ausw_Tore_90"];

			//korrektes Ergebnis
			if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
			{
				$Punkte = 3;
			}
			//Tordifferenz richtig
			elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
			{
				$Punkte = 2;
			}
			//Heimsieg
			elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
			{
				$Punkte = 1;
			}
			//Unentschieden
			elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
			{
				$Punkte = 2;
			}
			//Auswärtssieg
			elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
			{
				$Punkte = 1;
			}
			//NIX
			else
			{
				$Punkte = 0;
			}
	
			$SQL = "Update tippspieltipps set punkte = $Punkte ";
			$SQL .= " WHERE SpielID = $SpielID AND tippspieluserID = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);			
		}
		$affected = $affected + mysql_affected_rows();

		return $affected;
}

//Tipppunkte eintrage
function SQLTipppaarungenAuswertenEuropa($tippspieluser, $Saison, $Spieltag, $Gesamtpunkte, $Wettbewerb, $connection)
	{		
		
		$SQL = "Update tippspielsaison set Heim_Tore_90 = $Gesamtpunkte, Heim_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Heim_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$update = mysql_query($SQL);	
		$affected = $affected + mysql_affected_rows();
			
		$SQL = "Update tippspielsaison set Ausw_Tore_90 = $Gesamtpunkte, Ausw_Tore = $Gesamtpunkte ";
		$SQL .= " WHERE Ausw_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$update = mysql_query($SQL);
		$affected = $affected + mysql_affected_rows();
	
//	$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
//	writeLogFileData($logtext, 1);
	return $affected;
}

//Wer kommt bei unentschieden weiter
function EuropaEntscheidung($Saison, $Spieltag, $Wettbewerb, $connection)
	{		
		//Paarungen des Spieltags mit unentschieden ermitten
		$SQL = "Select * from tippspielsaison ";
		$SQL .= " WHERE Heim_Tore_90 = Ausw_Tore_90 AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$result_Entscheidung = mysql_query ($SQL, $connection);
		while ($row_Entscheidung = mysql_fetch_array($result_Entscheidung))
		{
			$Heim_Team_ID = $row_Entscheidung["Heim_Team_ID"];
			$Ausw_Team_ID = $row_Entscheidung["Ausw_Team_ID"];
			$Heim_Tore = $row_Entscheidung["Heim_Tore_90"];
			$Ausw_Tore = $row_Entscheidung["Ausw_Tore_90"];
			
			//Wer hat die meisten einzelpunkte?
			$SQL = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $Heim_Team_ID AND saison = $Saison and wettbewerb = 'Liga'";
			$result_Gesamtpunkte = mysql_query ($SQL, $connection);
			while ($row_Gesamtpunkte = mysql_fetch_array($result_Gesamtpunkte))
			{
				$GesamtpunkteHeim = $row_Gesamtpunkte["Gesamtpunkte"];
			}
			$SQL = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $Ausw_Team_ID AND saison = $Saison and wettbewerb = 'Liga'";
			$result_Gesamtpunkte = mysql_query ($SQL, $connection);
			while ($row_Gesamtpunkte = mysql_fetch_array($result_Gesamtpunkte))
			{
				$GesamtpunkteAusw = $row_Gesamtpunkte["Gesamtpunkte"];
			}
			
			if ($GesamtpunkteHeim > $GesamtpunkteAusw)
			{
				$Heim_Tore++;
				$Bemerkung = "n.V.";
			}
			elseif ($GesamtpunkteHeim < $GesamtpunkteAusw)
			{
				$Ausw_Tore++;
				$Bemerkung = "n.V.";
			}
			else
			{
				$zufall = rand(0,1);
				if ($zufall == 0)
				{
					$Heim_Tore++;
				}
				else
				{
					$Ausw_Tore++;
				}
				$Bemerkung = "n.E.";
			}
			
			//Eintragen
			
			$SQL = "Update tippspielsaison set Heim_Tore = $Heim_Tore, Bemerkung = '$Bemerkung' ";
			$SQL .= " WHERE Heim_Team_ID = $Heim_Team_ID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);			
			
			$SQL = "Update tippspielsaison set Ausw_Tore = $Ausw_Tore, Bemerkung = '$Bemerkung' ";
			$SQL .= " WHERE Ausw_Team_ID = $Ausw_Team_ID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);			
			
			$affected = $affected + mysql_affected_rows();
			
			
		}
		
//	$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
//	writeLogFileData($logtext, 1);
}

//Wer kommt bei unentschieden weiter
function EuropaWeiterkommen($Saison, $Spieltag, $Wettbewerb, $connection)
	{		
		
		If ($Spieltag > 6)
		{
			//Paarungen des Spieltags mit unentschieden ermitten
			$SQL = "Select * from tippspielsaison ";
			$SQL .= " WHERE saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$result_Entscheidung = mysql_query ($SQL, $connection);
			while ($row_Entscheidung = mysql_fetch_array($result_Entscheidung))
			{
				$Heim_Team_ID = $row_Entscheidung["Heim_Team_ID"];
				$Ausw_Team_ID = $row_Entscheidung["Ausw_Team_ID"];
				$Heim_Tore = $row_Entscheidung["Heim_Tore"];
				$Ausw_Tore = $row_Entscheidung["Ausw_Tore"];
				
				If ($Wettbewerb == "cl")
				{
					$europarunde = "clrunde";
					
				}
				elseif ($Wettbewerb == "el")
				{
					$europarunde = "elrunde";
				}
				
				if ($Heim_Tore > $Ausw_Tore)
				{
					$SQL = "Update tippspieluser set $europarunde = $Spieltag+1";
					$SQL .= " WHERE ID = $Heim_Team_ID";
					$update = mysql_query($SQL);			
					
				}
				else
				{
					$SQL = "Update tippspieluser set $europarunde = $Spieltag+1";
					$SQL .= " WHERE ID = $Ausw_Team_ID";
					$update = mysql_query($SQL);	
				}			
				$affected = $affected + mysql_affected_rows();
				
				$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
				writeLogFileData($logtext, 1);
			}
			
		}
		else 
		{
			If ($Wettbewerb == "cl")
			{
				$europarunde = "clrunde";
				
			}
			elseif ($Wettbewerb == "el")
			{
				$europarunde = "elrunde";
			}
			
			//Punktzahl nach 6. Spieltag ermitteln und die besten 16 weiterlassen
			$SQL = "Select username, tippspieluserID, sum(punkte) as gesamtpunkte from tippspieltipps ";
			$SQL .= " WHERE saison = " . $Saison . " AND spieltag <= 6 AND wettbewerb = '" . $Wettbewerb . "'";
			$SQL .= " group by username order by gesamtpunkte desc limit 16;";
			
			$result_Entscheidung = mysql_query ($SQL, $connection);
			while ($row_Entscheidung = mysql_fetch_array($result_Entscheidung))
			{
				$tippusername = $row_Entscheidung["username"];
				$tippuserID = $row_Entscheidung["tippspieluserID"];
				$gesamtpunkte = $row_Entscheidung["gesamtpunkte"];

				$SQL = "Update tippspieluser set $europarunde = $Spieltag+1";
				$SQL .= " WHERE ID = $tippuserID";
				$update = mysql_query($SQL);			
				$affected = $affected + mysql_affected_rows();
				
				$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
				writeLogFileData($logtext, 1);
			}
		}
		
		return $affected;

}


//Benotung eintragen (update oder insert
function SQLBenotungEintragen($userID, $SpielerID, $Saison, $Spieltag, $Wettbewerb, $note, $connection)
	{
		$datum = date('Y-m-d', time());
		$datum = (string) $datum;
		$zeit = date('H:i', time());
		$zeit = (string) $zeit;
	
		// Testen, ob der Spieltag schon bewertet wurde
		$result_BewertungVorhanden = mysql_query ("SELECT Count(*) as anzahl FROM spielerbenotungen WHERE id = $SpielerID AND spieltag=$Spieltag AND saison = $Saison AND wettbewerb = '$Wettbewerb' and bewerter = $userID", $connection);
	
		while ($row_BewertungVorhanden = mysql_fetch_array($result_BewertungVorhanden))
		{
			$anzahl = $row_BewertungVorhanden['anzahl']; 
		}
		
		// Wenn schon bewertet, dann UPDATE
		if ($anzahl > 0 )
		{
			$SQL = "Update spielerbenotungen set note = $note, datum = '$datum', zeit = '$zeit' ";
			$SQL .= " WHERE id = $SpielerID AND bewerter = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$update = mysql_query($SQL);			
		}
		else //Einfügen
		{
			$SQL = "Insert into spielerbenotungen ( id, note, saison, spieltag, bewerter, datum, zeit, wettbewerb )";
			$SQL .= " values ($SpielerID, $note, $Saison, $Spieltag, $userID, '$datum', '$zeit', '$Wettbewerb')";
			$insert = mysql_query($SQL);
		}
		
		$affected = $affected + mysql_affected_rows();

		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
		writeLogFileData($logtext, 1);
		return $affected;
}

function getBenotung($userID, $SpielerID, $Saison, $Spieltag, $Wettbewerb, $connection)
	{
	
		// Testen, ob der Spieltag schon bewertet wurde
		$result_Bewertung = mysql_query ("SELECT note FROM spielerbenotungen WHERE id = $SpielerID AND spieltag=$Spieltag AND saison = $Saison AND wettbewerb = '$Wettbewerb' and bewerter = $userID", $connection);
	
		while ($row_Bewertung = mysql_fetch_array($result_Bewertung))
		{
			$note = $row_Bewertung['note']; 
		}
		
		if ($note > 0 )
		{
			return $note;
		}
		else 
		{
			return 0;
		}
}

function getSpielerBenotung($SpielerID, $Saison, $Wettbewerb, $connection)
	{
	
		// Testen, ob der Spieltag schon bewertet wurde
		$SQL = "SELECT Sum(note) as benotung, Count(*) as anzahl FROM spielerbenotungen WHERE id = $SpielerID AND saison = $Saison AND wettbewerb = '$Wettbewerb' group by id";
		$result_Bewertung = mysql_query ($SQL, $connection);
	
		while ($row_Bewertung = mysql_fetch_array($result_Bewertung))
		{
			$note = $row_Bewertung['benotung']; 
			$anzahl = $row_Bewertung['anzahl']; 
		}
		
		if (($anzahl > 0) and ($note > 0))
		{
			return $note / $anzahl;
		}
		else 
		{
			return 0;
		}
}

function getSpielerBenotungAnzahl($SpielerID, $Saison, $Wettbewerb, $connection)
	{
	
		// Testen, ob der Spieltag schon bewertet wurde
		$SQL = "SELECT Count(*) as anzahl FROM spielerbenotungen WHERE id = $SpielerID AND saison = $Saison AND wettbewerb = '$Wettbewerb' group by id";
		$result_Bewertung = mysql_query ($SQL, $connection);
	
		while ($row_Bewertung = mysql_fetch_array($result_Bewertung))
		{
			$anzahl = $row_Bewertung['anzahl']; 
		}
		
		if ($anzahl > 0)
		{
			return $anzahl;
		}
		else 
		{
			return 0;
		}
}

function getUserTippdatum($tippspieluserID, $spieltag, $wettbewerb, $saison, $connection)
	{
		$SQL = "SELECT datum, zeit FROM tippspieltipps WHERE tippspieluserID = $tippspieluserID AND Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison order by datum, zeit limit 1";

		$datumzeit = 0;
		$result_getUserTippdatum = mysql_query($SQL, $connection);
		while ($row_getUserTippdatum = mysql_fetch_array($result_getUserTippdatum))
		{
			$datum = $row_getUserTippdatum["datum"];
			$uhrzeit = $row_getUserTippdatum["zeit"];
			$datumzeit = strtotime ($datum . " " . $uhrzeit );
		}
		
		
		
		
		return $datumzeit;	
	}

	function getUserTippabgabestatus($tippspieluserID, $spieltag, $wettbewerb, $saison, $anpfiff_nextgame, $Liga, $DBConn)
	{
	    $datum = 0;
	    
	    If ($spieltag == "")
		{
			$spieltag = 1;
		}
		
		
		// 1. Anzahl Spiele ermitteln
		
		    
	    $anzahl_spiele = 0;
	    If ($wettbewerb <> 'Liga')
	    {
	        $SQL = "SELECT count(*) as Spiele FROM saison WHERE Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison";
	    }
	    else
	    {
	        $SQL = "SELECT count(*) as Spiele FROM saison WHERE Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison AND Liga = $Liga ";
	    }
	    $result_anzahlSpiele = $DBConn->query($SQL);
	    while ($row_anzahlSpiele = $result_anzahlSpiele->fetch_assoc())
	    {
	        $anzahl_spiele = $row_anzahlSpiele["Spiele"];
	    }
	    
	// 2. Anzahl Tipps ermitteln
	
	    $anzahl_tipps = 0;
	    If ($wettbewerb <> 'Liga')
	    {
	        $SQL = "SELECT count(*) as Spiele FROM tippspieltipps WHERE tippspieluserID = $tippspieluserID AND Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison";
	    }
	    else
	    {
	        $SQL = "SELECT count(*) as Spiele FROM tippspieltipps WHERE tippspieluserID = $tippspieluserID AND Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison AND Liga = $Liga";
	    }
	    $result_anzahlTipps = $DBConn->query($SQL);
	    while ($row_anzahlTipps = $result_anzahlTipps->fetch_assoc())
	    {
	        $anzahl_tipps = $row_anzahlTipps["Spiele"];
	    }
		
// 	    echo "<br>";
// 	    echo "Liga:" . $Liga;
// 	    echo " Spieltag:" . $spieltag;
// 	    echo " DAtum: " .  date("d.m.Y H:i:s");
// 	    echo " Next: " .  date("d.m.Y H:i:s", $anpfiff_nextgame);
// 	    echo " Anpfiff: " .  $anpfiff_nextgame;
// 	    echo " jetzt: " . time();
// 	    echo " SPiele:" . $anzahl_spiele;
// 	    echo " tipps:" . $anzahl_tipps;
// 	    echo " spiele > Tipps:" . ($anzahl_spiele > $anzahl_tipps);
// 	    echo " Date <= Anpfiff: " . (date("d.m.Y H:i:s") <= date("Y-m-d H:i:s", $anpfiff_nextgame));
// 	    echo "<br>";
		
		// 3. Vergleichen
		
		If ($anzahl_spiele == $anzahl_tipps)  
		{
			return 2; // grün, alles abgegeben
		}
		elseif  (($anzahl_spiele > $anzahl_tipps) AND (time() <= $anpfiff_nextgame))
		{
			return 1; //muss noch tippen und möglich
		}
		else 
		{
			return 0; // rot, zu spät
		}
			
	}
	
	

function sendErinnerungsmail($emailusername, $email, $message, $connection)
	{
		
		$mailto = $mailto . " '" . $email . "'," ;
		$empfaengerstring = $emailusername . " <" . $email . ">"; 
		
		//Email Tipper zur Erinnerung!
		/* Empfänger */
		$empfaenger = array("$empfaengerstring");
		
		/* Empfänger CC */
		$empfaengerCC = array('');
		
		/* Empfänger BCC */
		$empfaengerBCC = array('');
		
		/* Absender */
		$absender = 'Tippspielerinnerung <tippspiel@southdevils.de>';
		
		/* Rueckantwort */
		$reply = 'Tippspielerinnerung <tippspiel@southdevils.de>';
		
		/* Betreff */
		$subject = 'Tippspielerinnerung';

		/* Baut Header der Mail zusammen */
		$headers .= 'From:' . $absender . "\n";
		$headers .= 'Reply-To:' . $reply . "\n"; 
		$headers .= 'X-Mailer: PHP/' . phpversion() . "\n"; 
		$headers .= 'X-Sender-IP: ' . $REMOTE_ADDR . "\n"; 
		$headers .= "Content-type: text/html\n";
		
		// Extrahiere Emailadressen
		$empfaengerString = implode(',', $empfaenger);
		$empfaengerCCString = implode(',', $empfaengerCC);
		$empfaengerBCCString = implode(',', $empfaengerBCC);
		
		$headers .= 'Cc: ' . $empfaengerCCString . "\n";
		$headers .= 'Bcc: ' . $empfaengerBCCString . "\n";
		
		/* Verschicken der Mail */
		@mail($empfaengerString, $subject, $message, $headers);
							
		return $emailusername;	
	}


function sendUserEmail($emailusername, $email, $absendername, $absenderemail, $titel, $message, $connection)
	{
		
		$mailto = $mailto . " '" . $email . "'," ;
		$empfaengerstring = $emailusername . " <" . $email . ">"; 
		
		//Email Tipper zur Erinnerung!
		/* Empfänger */
		$empfaenger = array("$empfaengerstring");
		
		/* Empfänger CC */
		$empfaengerCC = array('');
		
		/* Empfänger BCC */
		$empfaengerBCC = array('');
		
		/* Absender */
		$absender = $absendername . " <" . $absenderemail . ">";
		
		/* Rueckantwort */
		$reply = $absendername . " <" . $absenderemail . ">";
		
		/* Betreff */
		$subject = $titel;

		/* Baut Header der Mail zusammen */
		$headers .= 'From:' . $absender . "\n";
		$headers .= 'Reply-To:' . $reply . "\n"; 
		$headers .= 'X-Mailer: PHP/' . phpversion() . "\n"; 
		$headers .= 'X-Sender-IP: ' . $REMOTE_ADDR . "\n"; 
		$headers .= "Content-type: text/html\n";
		
		// Extrahiere Emailadressen
		$empfaengerString = implode(',', $empfaenger);
		$empfaengerCCString = implode(',', $empfaengerCC);
		$empfaengerBCCString = implode(',', $empfaengerBCC);
		
		$headers .= 'Cc: ' . $empfaengerCCString . "\n";
		$headers .= 'Bcc: ' . $empfaengerBCCString . "\n";
		
		/* Verschicken der Mail */
		@mail($empfaengerString, $subject, $message, $headers);
							
		return $emailusername;	
	}

		//Ermittelt die Max UserID
function getMaxMitgliedsnummer($connection)
	{
		$SQL = "SELECT Max(Mitgliedsnummer) as Mitgliedsnummer FROM mitglied";
	
		$result_getMaxMitgliedsnummer = mysql_query($SQL, $connection);
		while ($row_getMaxMitgliedsnummer = mysql_fetch_array($result_getMaxMitgliedsnummer))
		{
			$Mitgliedsnummer = $row_getMaxMitgliedsnummer["Mitgliedsnummer"];
		}
		
		if ($Mitgliedsnummer == 0 )
		{
			return 0;
		}
		else
		{
			return $Mitgliedsnummer;
		}
	}

function __________BENUTZERFUNKTIONEN()
{
	return 0;
}


//Ermittelt den Usernamen anhand der UserID
function getBenutzernameFromID($userID, $connection)
	{
		$SQL = "SELECT username FROM benutzer WHERE ID = $userID";
	
		$result_getBenutzernameFromID = mysql_query($SQL, $connection);
		while ($row_getBenutzernameFromID = mysql_fetch_array($result_getBenutzernameFromID))
		{
			$benutzername = $row_getBenutzernameFromID["username"];
		}
		
		if ($benutzername == "" )
		{
			return 0;
		}
		else
		{
			return $benutzername;
		}
	}

//Ermittelt den Usernamen anhand der UserID
function getBenutzerVornameNachnameFromID($userID, $connection)
	{
		$SQL = "SELECT Vorname, Nachname FROM benutzer WHERE ID = $userID";
	
		$result_getBenutzerVornameNachnameFromID = mysql_query($SQL, $connection);
		while ($row_getBenutzerVornameNachnameFromID = mysql_fetch_array($result_getBenutzerVornameNachnameFromID))
		{
			$benutzername = $row_getBenutzerVornameNachnameFromID["Vorname"] . " " . $row_getBenutzerVornameNachnameFromID["Nachname"];
		}
		
		if ($benutzername == "" )
		{
			return 0;
		}
		else
		{
			return $benutzername;
		}
	}
	
	
	
	
//Ermittelt die UserID anhand des Usernamens
function getUserIDFromBenutzername($username, $connection)
	{
		$SQL = "SELECT ID FROM benutzer WHERE username = '$username'";
	
		$result_getUserIDFromBenutzername = mysql_query($SQL, $connection);
		while ($row_getUserIDFromBenutzername = mysql_fetch_array($result_getUserIDFromBenutzername))
		{
			$ID = $row_getUserIDFromBenutzername["ID"];
		}
		
		if ($ID == "" )
		{
			return 0;
		}
		else
		{
			return $ID;
		}
	}

//Prüft anhand der userID und Kennwort, ob Zugang oder nicht
function checkBenutzer($userID, $userPassword, $connection)
	{
		$SQL = "SELECT ID FROM benutzer WHERE ID = $userID and user_password = '$userPassword'";
	
		$result_checkBenutzer = mysql_query($SQL, $connection);
		while ($row_checkBenutzer = mysql_fetch_array($result_checkBenutzer))
		{
			$ID = $row_checkBenutzer["ID"];
		}
		
		if ($ID > 0)
		{
			return $ID;
		}
		else
		{
			return 0;
		}
	}

	//Prüft anhand der userID ob vorhanden
function checkBenutzerID($userID, $connection)
	{
		$SQL = "SELECT ID FROM benutzer WHERE ID = $userID";
	
		$result_checkBenutzerID = mysql_query($SQL, $connection);
		while ($row_checkBenutzerID = mysql_fetch_array($result_checkBenutzerID))
		{
			$ID = $row_checkBenutzerID["ID"];
		}
		
		if ($ID > 0)
		{
			return $ID;
		}
		else
		{
			return 0;
		}
	}	
	
//Prüft anhand des usernamen und Kennwort, ob Zugang oder nicht
function getBenutzerIDFromBenutzernameAndPassword($username, $userPassword, $connection)
	{
	
		$userPassword = md5($userPassword);
		$SQL = "SELECT ID FROM benutzer WHERE username = '$username' and user_password = '$userPassword'";
		
		$result_getBenutzerIDFromBenutzernameAndPassword = mysql_query($SQL, $connection);
		while ($row_getBenutzerIDFromBenutzernameAndPassword = mysql_fetch_array($result_getBenutzerIDFromBenutzernameAndPassword))
		{
			$ID = $row_getBenutzerIDFromBenutzernameAndPassword["ID"];
		}
		
		if ($ID == "" )
		{
			return 0;
		}
		else
		{
			return $ID;
		}
	}

//Ermittlung des Kennworts anhand der ID
function getPasswordFromBenutzerID($userID, $connection)
	{
		$SQL = "SELECT user_password FROM benutzer WHERE ID = $userID";
		$result_getPasswordFromBenutzerID = mysql_query($SQL, $connection);
		while ($row_getPasswordFromBenutzerID = mysql_fetch_array($result_getPasswordFromBenutzerID))
		{
			$password = $row_getPasswordFromBenutzerID["user_password"];
		}
		
		if ($password == "" )
		{
			return 0;
		}
		else
		{
			return $password;
		}
	}

	//Prüft anhand der userID und Kennwort, ob Zugang oder nicht
function checkBenutzername($username, $connection)
	{
		$SQL = "SELECT ID FROM benutzer WHERE username = '$username' ";
	
		$result_checkBenutzername = mysql_query($SQL, $connection);
		while ($row_checkBenutzername = mysql_fetch_array($result_checkBenutzername))
		{
			$ID = $row_checkBenutzername["ID"];
		}
		
		if ($ID > 0)
		{
			return $ID;
		}
		else
		{
			return 0;
		}
	}	

	//Prüft anhand der userID und usergruppenID, Ob User in der Usergruppe ist
	function checkBenutzerInBenutzergruppe($userID, $usergruppenID, $connection)
	{
		$SQL = "SELECT ID, benutzergruppe FROM benutzer_benutzergruppe WHERE benutzer = $userID AND benutzergruppe = $usergruppenID ";
	
		$result_checkBenutzerInBenutzergruppe = mysql_query($SQL, $connection);
		while ($row_checkBenutzerInBenutzergruppe = mysql_fetch_array($result_checkBenutzerInBenutzergruppe))
		{
			$ID = $row_checkBenutzerInBenutzergruppe["benutzergruppe"];
		}
		
		if ($ID > 0)
		{
			return $ID;
		}
		else
		{
			return 0;
		}
	}	

	//ermittelt die Bezeichnung der Usergruppe
	function getBenutzergruppeFromID($usergruppenID, $connection)
	{
		$SQL = "SELECT gruppenname FROM benutzergruppe WHERE benutzergruppe = $usergruppenID ";
	
		$result_getBenutzergruppeFromID = mysql_query($SQL, $connection);
		while ($row_getBenutzergruppeFromID = mysql_fetch_array($result_getBenutzergruppeFromID))
		{
			$ID = $row_getBenutzergruppeFromID["ID"];
			$gruppenname = $row_getBenutzergruppeFromID["gruppenname"];
		}
		
		if ($ID > 0)
		{
			return $gruppenname;
		}
		else
		{
			return "keine Gruppe";
		}
	}	
	
	//ermittelt die Bezeichnung der Usergruppe
	function checkAdmin($userID, $connection)
	{

		if ( ($userID > 0) AND (checkBenutzerInBenutzergruppe($userID, 1, $connection) == 1))
		{
			return TRUE;
		}
		else
		{
			return FALSE;
		}
	}	

	//Ermittelt die Max UserID
function getMaxBenutzerID($connection)
	{
		$SQL = "SELECT Max(ID) as ID FROM benutzer";
	
		$result_getMaxBenutzerID = mysql_query($SQL, $connection);
		while ($row_getMaxBenutzerID = mysql_fetch_array($result_getMaxBenutzerID))
		{
			$ID = $row_getMaxBenutzerID["ID"];
		}
		
		if ($ID == "" )
		{
			return 0;
		}
		else
		{
			return $ID;
		}
	}
	
function __________FANCLUBFUNKTIONEN()
{
	return 0;
}
	
	//ermittelt dan aktuellen Fanclubkontostand
	function getFanclubKontostand($connection)
	{
		$SQL = "SELECT Sum(Betrag) as Kontostand FROM zahlung";
	
		$result_getFanclubKontostand = mysql_query($SQL, $connection);
		while ($row_getFanclubKontostand = mysql_fetch_array($result_getFanclubKontostand))
		{
			$Kontostand = number_format(round($row_getFanclubKontostand["Kontostand"],2),2);
		}
		
		return $Kontostand;
	}	

	//ermittelt den Zahlungsstatus des Mitglieds
	function getOffenenBeitragFromBenutzerID($benutzerID, $Jahr, $connection)
	{
		$SQL = "SELECT benutzer.Vorname, benutzer.Nachname, benutzer.Geburtstag, mitglied.Mitgliedsnummer, zahlung.Jahr, sum(zahlung.Betrag) as Betrag ";
		$SQL = $SQL . "FROM benutzer Inner Join mitglied ON mitglied.Benutzer = benutzer.ID ";
		$SQL = $SQL . "LEFT Join zahlung ON mitglied.Mitglied = zahlung.Mitglied and zahlung.Jahr = $Jahr and Zahlungsart = 1 ";
		$SQL = $SQL . "where mitglied.aktiv = 1 and benutzer.aktiv = -1 AND benutzer.ID = " . $benutzerID . " ";
		$SQL = $SQL . "group by benutzer.Vorname, benutzer.Nachname, mitglied.Mitgliedsnummer, zahlung.Jahr ";
		$SQL = $SQL . "ORDER BY benutzer.Vorname, benutzer.Nachname, Jahr, Datum, Betrag ";
	
		$zahlungen_gesamt = 0;
					
		$result_mitgliederzahlungen = mysql_query($SQL, $connection);
		while ($row_mitgliederzahlungen = mysql_fetch_array($result_mitgliederzahlungen))
        {
        	$Geburtstag = $row_mitgliederzahlungen['Geburtstag'];
            $Mitgliedsnummer = $row_mitgliederzahlungen['Mitgliedsnummer'];
            $Datum = $row_mitgliederzahlungen['Datum'];
            $Betrag = $row_mitgliederzahlungen['Betrag'];
            
			$datumtimestamp = strtotime ($Geburtstag);
			$alter = $Jahr - date("Y", $datumtimestamp) - 1;
			
			$Beitrag_offen = 0;
			
			if ($alter < 12)
			{
				$Beitrag_SOLL = 2;
			}
			elseif ($alter < 16)
			{
				$Beitrag_SOLL = 10;
			}
			else 
			{
				$Beitrag_SOLL = 20;
			}
			
			$Beitrag_offen = $Beitrag_SOLL - $Betrag;
			
			//Gesamtsummen
			$zahlungen_gesamt = $zahlungen_gesamt + $Betrag;
			$offen_gesamt =  $offen_gesamt + $Beitrag_offen;
			$soll_gesamt = $soll_gesamt + $Beitrag_SOLL;
			
			return $offen_gesamt;
        }		
	}	


	function __________SOUTHDEVILS_NEU()
	{
	    return 0;
	}
	
/*
 * 
 * 
 * 
 * Neue Funktionen für PHP 8.x und Southdevils 2.0
 * 
 * 
 * 
 * 
 */	

/*
 * 
 *      Funktionenn rund um die Anmeldung im Joomla 
 * 
 */
	
	/**
	 * get_TippspielUserIDFromCMSUserID<br>
	 * Ermittelt die ID des Tippspielusers aus der Tippspielusertabelle
	 * @param UserID
	 * @param DBConn
	 * @return TippspieluserID
	 */
	function get_TippspielUserIDFromCMSUserID($userID, $DBConn)
	{
	    
	    $SQL = "SELECT ID FROM tippspieluser where 1=1 and cmsuser = $userID";
	    
	    $retVal = 0;
	    
	    if ($stmt = $DBConn->prepare($SQL))
	    {
	        $stmt->execute(); /* execute statement */
	        $stmt->bind_result($ID); /* bind result variables */
	        while ($stmt->fetch())/* fetch values */
	        {
	            $retVal = $ID;
	        }
	    }
	    $stmt->close();/* close statement */
	    
	    return $retVal;
	}
	
	
	/**
	 * get_TippspielUsernameFromCMSUserID<br>
	 * Ermittelt den Namen des Tippspielusers aus der Tippspielusertabelle
	 * @param UserID
	 * @param DBConn
	 * @return Userame
	 */
	function get_TippspielUsernameFromCMSUserID($userID, $DBConn)
	{
	    
	    $SQL = "SELECT username FROM tippspieluser where 1=1 and cmsuser = $userID";
	    
	    $retVal = 0;
	    
	    if ($stmt = $DBConn->prepare($SQL))
	    {
	        $stmt->execute(); /* execute statement */
	        $stmt->bind_result($username); /* bind result variables */
	        while ($stmt->fetch())/* fetch values */
	        {
	            $retVal = $username;
	        }
	    }
	    $stmt->close();/* close statement */
	    
	    return $retVal;
	}
	
   /*
	*
	*      Funktionenn rund um das Tippspiel
	*
	*/
	
	/**
	 * getAktuelleSaison<br>
	 * Ermittelt die aktuellen Saison aus der Parametertabelle
	 * @param DBConn
	 * @return aktuelle Saison
	 */
	function getAktuelleSaison($DBConn)
	{
	    
	    $retVal= 0;
	    $SQL1 = SQL_getAktuelleSaison();
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($aktuelleSaison); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $aktuelleSaison;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	}
	
	/**
	 * getAktuellenSpieltag<br>
	 * Ermittelt den aktuellen Spieltag einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @param DBConn
	 * @return aktuellen Spieltag
	 */
	function getAktuellenSpieltag($saison, $liga, $wettbewerb, $DBConn)
	{
	    $aktuellerSpieltag = 0;
	    $SQL1 = SQL_getAktuellenSpieltag($saison, $liga, $wettbewerb);
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($aktuellerSpieltag); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $aktuellerSpieltag = $aktuellerSpieltag;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($aktuellerSpieltag > 0)
	    {
	        return $aktuellerSpieltag;
	    }
	    else
	    {
	        return 0;
	    }
	}	

	/**
	 * getAnzahlSpieltage<br>
	 * Ermittelt die Anzahl der Spieltage einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @param DBConn
	 * @return AnzahlSpieltage
	 */
	function getAnzahlSpieltage($saison, $liga, $wettbewerb, $DBConn)
	{
	    $anzahlSpieltage = 0;
	    $SQL1 = SQL_getAnzahlSpieltage($saison, $liga, $wettbewerb);
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($anzahlSpieltage); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $anzahlSpieltage = $anzahlSpieltage;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($anzahlSpieltage> 0)
	    {
	        return $anzahlSpieltage;
	    }
	    else
	    {
	        return 0;
	    }
	}	
	
	/**
	 * isSpieltagAbgeschlossen<br>
	 * Prüft, ob alle Spiele des Spieltags abgeschlossen sind
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @param spieltag
	 * @param DBConn
	 * @return 1 = True, 0 = false
	 */
	function isSpieltagAbgeschlossen($saison, $liga, $wettbewerb, $spieltag, $DBConn)
	{
	    $abgeschlossen = 0;
	    $anzahlOffen = 0;
	    $SQL1 = SQL_isSpieltagAbgeschlossen($saison, $liga, $wettbewerb, $spieltag);
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($anzahlOffenerSpiele); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $anzahlOffen = $anzahlOffenerSpiele;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($anzahlOffen == 0)
	    {
	        return 1;
	    }
	    else
	    {
	        return 0;
	    }
	}	
	
	/**
	 * getNaechstenSpielTag<br>
	 * Ermittelt den nächsten Spieltag einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @param DBConn
	 * @return nächster Spieltag
	 */
	function getNaechstenSpielTag($saison, $wettbewerb, $liga, $DBConn)
	{
	    $Spieltag = 0;
	    $Spieltag = getAktuellenSpieltag($saison, $liga, $wettbewerb, $DBConn);
	    
	    
	    //Prüfen, ob der SPieltag abgeschlossen ist
	    $abgeschlossen = 0;
	    if ($Spieltag > 0)
	    {
	        $abgeschlossen = isSpieltagAbgeschlossen($saison, $liga, $wettbewerb, $Spieltag, $DBConn);
	    }
	    
	    
	    
	    
	    //Maximal 34 Spieltage in der Liga
	    If ((($wettbewerb == 'liga') or ($wettbewerb == 'Liga')) AND $Spieltag <= 33 AND $abgeschlossen == 1)
	    {
	        $Spieltag++;
	    }
	    elseif ((($wettbewerb == 'dfb') or ($wettbewerb == 'DFB')) AND $Spieltag <= 5 AND $abgeschlossen == 1)
	    {
	        $Spieltag++;
	    }
	    elseif ((($wettbewerb == 'cl') or ($wettbewerb == 'CL')) AND $Spieltag <= 9 AND $abgeschlossen == 1)
	    {
	        $Spieltag++;
	    }
	    elseif ((($wettbewerb == 'el') or ($wettbewerb == 'EL')) AND $Spieltag <= 9 AND $abgeschlossen == 1)
	    {
	        $Spieltag++;
	    }
	    elseif ($Spieltag == 0) 
	    {
	        $Spieltag = 1;
	    }
	    
	    $retVal= $Spieltag;
	    
	    if ($retVal> 0)
	    {return $retVal;}
	    else
	    {return 0;}
	    
	}
	
	/**
	 * getAnpfiffNaechstesSpiel<br>
	 * Ermittelt den Anpfiff des nächsten Spiels einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param wettbewerb
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param DBConn
	 * @return Datum und Uhrzeit des nächstens Spiels  (Timestamp)
	 */
	function getAnpfiffNaechstesSpiel($saison, $wettbewerb, $Liga, $DBConn)
	{
        $retVal= 0;
        
	    
	    If ($Liga > 0)
	    {
	        $SQL = "SELECT Datum, Uhrzeit, spieltag, ID FROM saison WHERE Liga = $Liga AND Wettbewerb = '$wettbewerb' AND Saison = $saison and Heim_Tore is null order by Datum, Uhrzeit limit 1";		
	    }
        else
        {
            $SQL = "SELECT Datum, Uhrzeit, spieltag, ID FROM saison WHERE Wettbewerb = '$wettbewerb' AND Saison = $saison and Heim_Tore is null order by Datum, Uhrzeit limit 1";
        }
        
        
        if ($stmt1 = $DBConn->prepare($SQL))
        {
            $stmt1->execute(); /* execute statement */
            $stmt1->bind_result($datum, $uhrzeit, $spieltag, $ID); /* bind result variables */
            while ($stmt1->fetch())/* fetch values */
            {
                $retVal= strtotime ($datum . " " . $uhrzeit );
            }
        }
        $stmt1->close();/* close statement */
        
        
         return $retVal;
        
	}
	
	/**
	 * getAnpfiffSpieltag<br>
	 * Ermittelt den ersten Anpfiff des nächsten Spiels des angegebenen Spieltags einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param wettbewerb
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param spieltag
	 * @param DBConn
	 * @return Datum und Uhrzeit des nächstens Spiels  (Timestamp)
	 */
	function getAnpfiffSpieltag($saison, $wettbewerb, $liga, $spieltag, $DBConn)
	{
	    $retVal= 0;
	    
	    
	    If ($liga> 0)
	    {
	        $SQL = "SELECT Datum, Uhrzeit, spieltag, ID FROM saison WHERE Spieltag = $spieltag AND Liga = $liga AND Wettbewerb = '$wettbewerb' AND Saison = $saison and Heim_Tore is null order by Datum, Uhrzeit limit 1";
	    }
	    else
	    {
	        $SQL = "SELECT Datum, Uhrzeit, spieltag, ID FROM saison WHERE Spieltag = $spieltag AND Wettbewerb = '$wettbewerb' AND Saison = $saison and Heim_Tore is null order by Datum, Uhrzeit limit 1";
	    }
	    
	    
	    if ($stmt1 = $DBConn->prepare($SQL))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($datum, $uhrzeit, $spieltag, $ID); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= strtotime ($datum . " " . $uhrzeit );
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    
	    return $retVal;
	}
	
	
	/**
	 * getAnpfiffFromSpielID<br>
	 * Ermittelt den Anpfiff des nächsten Spiels einer Saison und Wettbewerb und optional der Liga
	 * @param saison
	 * @param wettbewerb
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param DBConn
	 * @return Datum und Uhrzeit des nächstens Spiels (Timestamp)
	 */
	function getAnpfiffFromSpielID($spielid, $DBConn)
	{
	    $retVal= 0;
    
        $SQL = "SELECT Datum, Uhrzeit, spieltag, ID FROM saison WHERE ID = $spielid order by Datum, Uhrzeit limit 1";
	    
	    if ($stmt1 = $DBConn->prepare($SQL))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($datum, $uhrzeit, $spieltag, $ID); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= strtotime ($datum . " " . $uhrzeit );
	        }
	    }
	    $stmt1->close();/* close statement */
	    return $retVal;
	}
	
	
	
	/**
	 * getAktuelleSaison<br>
	 * /ermittelt die aktuellen Punkte der Einzelwertung
	 * @param userID
	 * @param Saison
	 * @param DBConn
	 * @return Punkte
	 */
	function getPunkteEinzelwertungFromUserID($userID, $Saison, $DBConn)
	{
	    $retVal= 0;
	    
	    $SQL1 = "SELECT SUM(punkte) AS punkte, tippspieluserID FROM tippspieltipps WHERE tippspieluserID = " . $userID . " AND wettbewerb = 'Liga' and saison = $Saison GROUP BY tippspieluserID ORDER BY punkte desc";
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($punkte, $tippspieluserID); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $punkte;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	}
	
	/**
	 * getAktuelleSaison<br>
	 * /ermittelt die aktuelle Platzierung der Einzelwertung
	 * @param userID
	 * @param Saison
	 * @param DBConn
	 * @return Punkte
	 */
	function getPlatzEinzelwertungFromUserID($userID, $Saison, $DBConn)
	{
	    $retVal= 0;
	    
	    $SQL1 = "SELECT SUM(punkte) AS punkte, tippspieluserID FROM tippspieltipps WHERE wettbewerb = 'Liga' and saison = $Saison GROUP BY tippspieluserID ORDER BY punkte desc";
	    
	    $platzcount = 0;

	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($punkte, $tippspieluserID); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $platzcount++;
	            if ($tippspieluserID == $userID)
	            {
	               $retVal= $platzcount;
	               break;
	            }
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	    
	}
	
	/**
	 * getTeamname<br>
	 * /ermittelt den Teamnamen von der TeamID
	 * @param TeamID
	 * @param DBConn
	 * @return Teamname
	 */
	function getTeamname($TeamID, $DBConn)
	{
	    
	    $retVal= "";
	    
	    $SQL1 = "SELECT Teamname FROM team WHERE ID = $TeamID";
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($teamname); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $teamname;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	    
	}
	
	/**
	 * getTeamkuerzel<br>
	 * /ermittelt das Teamkürzel von der TeamID
	 * @param TeamID
	 * @param DBConn
	 * @return Teamkuerzel
	 */
	function getTeamkuerzel($TeamID, $DBConn)
	{
	    
	    $retVal= "";
	    
	    $SQL1 = "SELECT Kuerzel FROM team WHERE ID = $TeamID";
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($teamkuerzel); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $teamkuerzel;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal <> "")
	    {
	        return $retVal;
	    }
	    else
	    {
	        return "---";
	    }
	    
	}
	
	/**
	 * getTeamIcon<br>
	 * /ermittelt den Link zum Team-Icon
	 * @param TeamID
	 * @return TeamIcon-Link
	 */
	function getTeamIcon($TeamID)
	{
	    
	    $retVal= "";
	    
	    $TeamIcon = 'images/southdevils/logos/vereine/' . $TeamID.'.png';
	    
	    $TeamIconLink = '<img src="' . $TeamIcon . '" style="width: 30px; height: 30px; vertical-align:middle;">';
	    
	    
	    $filename = $TeamIcon;
	    
	    if (file_exists($filename)) 
	    {
	        $retVal = $TeamIconLink;
	    } 
	    else 
	    {
	        $retVal = "";
	    }
	    
	    return $retVal;
	    
	}
	
	/**
	 * getTeamID<br>
	 * /ermittelt die TeamID zum Teamnamen
	 * @param TeamName
	 * @param DBConn
	 * @return TeamID
	 */
	function getTeamID($Teamname, $DBConn)
	{
	    
	    $retVal= "";
	    
	    $SQL1 = "SELECT ID FROM team WHERE Teamname = '$Teamname'"; 
	    
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($teamID); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $teamID;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	    
	}
	
	/*
	 *
	 *      Funktionenn rund um die Saison
	 *
	 */
	
	
	/**
	 * getAktuellenPlatzVonTeam<br>
	 * Ermittelt den aktuellen Platz eines Teams in einer Saison und Liga
	 * @param saison
	 * @param liga
	 * @param teamname
	 * @param DBConn
	 * @return Platzierung
	 */
	function getAktuellenPlatzVonTeam($saison, $liga, $spieltag, $teamname, $DBConn)
	{
	    $retVal= 0;
	    $SQL1 = SQL_getAktuellePlatzierungVonTeam($saison, $liga, $spieltag, $teamname);
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($Platz, $Team); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $retVal= $Platz;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    if ($retVal> 0)
	    {
	        return $retVal;
	    }
	    else
	    {
	        return 0;
	    }
	}
	
	/**
	 * getDFBRundenbezeichnung<br>
	 * Gibt die Bezeichnung der Runde des DFB-Pokals aus. Saison, weil historisch oft unterschiedlich
	 * @param spieltag
	 * @param saison
	 * @return Bzeichnung des Spieltags (1. Runde ... Achtelfinale ... )
	 */
	function getDFBRundenbezeichnung($spieltag, $saison)
	{
	    //Neue Aufteilung mit 6 Runden
	    If ($saison >= 2000)
	    {
	        switch ($spieltag)
	        {
	            case 0:
	                $retVal = "noch nicht gelost";
	                break;
	            case 1:
	                $retVal = "1. Runde";
	                break;
	            case 2:
	                $retVal = "2. Runde";
	                break;
	            case 3:
	                $retVal = "Achtelfinale";
	                break;
	            case 4:
	                $retVal = "Viertelfinale";
	                break;
	            case 5:
	                $retVal = "Halbfinale";
	                break;
	            case 6:
	                $retVal = "Finale";
	                break;
	            case 7:
	                $retVal = "Pokalsieger";
	                break;
	                
	        }
	    }
	    else
	    {
	        $retVal = $spieltag;
	    }
	    return $retVal;
	}
	
	/**
	 * getEuropaRundenbezeichnung<br>
	 * Gibt die Bezeichnung der Runde des Europa-Pokals aus. Saison optional falls sich das mal ändert
	 * @param spieltag
	 * @param saison
	 * @param wettbewerb
	 * @return Bzeichnung des Spieltags (1. Runde ... Achtelfinale ... )
	 */
	function getEuropaRundenbezeichnung($spieltag, $saison, $wettbewerb)
	{
	    $retVal = $spieltag;
	    
	    //Für CL ist das anders als bei der EL
	    If ($wettbewerb == "cl")
	    {
	        switch ($spieltag)
	        {
	            case 0:
	                $retVal = "noch nicht gelost";
	                break;
	            case 1:
	                $retVal = "1. Spieltag Vorrunde";
	                break;
	            case 2:
	                $retVal = "2. Spieltag Vorrunde";
	                break;
	            case 3:
	                $retVal = "3. Spieltag Vorrunde";
	                break;
	            case 4:
	                $retVal = "4. Spieltag Vorrunde";
	                break;
	            case 5:
	                $retVal = "5. Spieltag Vorrunde";
	                break;
	            case 6:
	                $retVal = "6. Spieltag Vorrunde";
	                break;
	            case 7:
	                $retVal = "7. Spieltag Vorrunde";
	                break;
	            case 8:
	                $retVal = "8. Spieltag Vorrunde";
	                break;
	            case 9:
	                $retVal = "Achtelfinale";
	                break;
	            case 10:
	                $retVal = "Viertelfinale";
	                break;
	            case 11:
	                $retVal = "Halbfinale";
	                break;
	            case 12:
	                $retVal = "Finale";
	                break;
	            case 13:
	                $retVal = "Pokalsieger";
	                break;
	        }
	    }
	    elseif ($wettbewerb == "el")
	    {
	        switch ($spieltag)
	        {
	            case 0:
	                $retVal = "noch nicht gelost";
	                break;
	            case 1:
	                $retVal = "1. Spieltag Vorrunde";
	                break;
	            case 2:
	                $retVal = "2. Spieltag Vorrunde";
	                break;
	            case 3:
	                $retVal = "3. Spieltag Vorrunde";
	                break;
	            case 4:
	                $retVal = "4. Spieltag Vorrunde";
	                break;
	            case 5:
	                $retVal = "5. Spieltag Vorrunde";
	                break;
	            case 6:
	                $retVal = "6. Spieltag Vorrunde";
	                break;
	            case 7:
	                $retVal = "7. Spieltag Vorrunde";
	                break;
	            case 8:
	                $retVal = "8. Spieltag Vorrunde";
	                break;
	            case 9:
	                $retVal = "Achtelfinale";
	                break;
	            case 10:
	                $retVal = "Viertelfinale";
	                break;
	            case 11:
	                $retVal = "Halbfinale";
	                break;
	            case 12:
	                $retVal = "Finale";
	                break;
	            case 13:
	                $retVal = "Pokalsieger";
	                break;
	                
	        }
	    }
	    return $retVal;
	}
	
	
	/**
	 * isTippabgabeErlaubt<br>
	 * Prüft, ob für das Datum und Uhrzeit noch eine Tippabgabe möglich ist
	 * @param Datum
	 * @param Uhrzeit
	 * @return Bool: 1=erlaubt, 0=verboten
	 */
	function isTippabgabeErlaubt($datum, $uhrzeit)
	{
	    $retVal = 0;
	    
    	$Datum_check =  $datum . " " . $uhrzeit;
    	$Datum_timestamp = strtotime($Datum_check);
    	$Jetzt_timestamp = time();
    	$retVal = ($Datum_timestamp > $Jetzt_timestamp ? 1 : 0);
	
	   return $retVal;
	
	}
	
	/**
	 * isTippabgabeFuerSpielErlaubt<br>
	 * Prüft, ob für das Spiel noch eine Tippabgabe möglich ist
	 * @param $spielID
	 * @param $DBConn
	 * @return Bool: 1=erlaubt, 0=verboten
	 */
	function isTippabgabeFuerSpielErlaubt($spielID,$DBConn)
	{
		$retVal = 0;
		
		$anpfiff = getAnpfiffFromSpielID($spielID, $DBConn);
		$datum = date("Y-m-d", $anpfiff);
		$uhrzeit = date("H:i:s", $anpfiff);
		
		
		$Datum_check =  $datum . " " . $uhrzeit;
		$Datum_timestamp = strtotime($Datum_check);
		$Jetzt_timestamp = time();
		$retVal = ($Datum_timestamp > $Jetzt_timestamp ? 1 : 0);
		
		return $retVal;
		
	}
	
	
	/**
	 * getTippdatenFromUserForSpieltag<br>
	 * Ermittelt den aktuellen Spieltag einer Saison und Wettbewerb und optional der Liga
	 * @param spielID
	 * @param tippspieluserID
	 * @param DBConn
	 * @return Array [01] = Heim_Tipp, [02] = Ausw_Tipp, [03] = Punkte
	 */
	function getTippdatenFromUserForSpieltag($spielID, $tippspieluserID, $DBConn)
	{
	    
	    $SQL1 = "SELECT Heim_Tipp, Ausw_Tipp, punkte FROM tippspieltipps WHERE SpielID = $spielID and tippspieluserID = $tippspieluserID";
	    
	    
	    if ($stmt1 = $DBConn->prepare($SQL1))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($Heim_Tipp, $Ausw_Tipp, $Punkte); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $Heimtipp = $Heim_Tipp;
	            $Auswtipp = $Ausw_Tipp;
	            $punkte = $Punkte;
	        }
	    }
	    $stmt1->close();/* close statement */
	    
	    $returnarray = array($Heimtipp, $Auswtipp, $punkte);
	    
	    return ($returnarray);

	}
	
	
	
	/**
	 * getMaxPunkteFromSaison<br>
	 * Ermittelt die Höchstpunktzahl an einem SPieltag in der Saison
	 * @param Saison
	 * @param DBConn 
	 */
	function getMaxPunkteFromSaison($saison, $liga, $DBConn)
	{
		
		$retval = 0;
		
		//Die maximale Punktzahl eines Spielers ermitteln:
		$SQL = "select username, sum(punkte) as maxpunkte from tippspieltipps where saison = $saison and liga = $liga and wettbewerb = 'Liga' group by username, spieltag order by maxpunkte desc limit 1";
		if ($stmt1 = $DBConn->prepare($SQL))
		{
			$stmt1->execute(); /* execute statement */
			$stmt1->bind_result($tippspielusername, $maxpunkte); /* bind result variables */
			while ($stmt1->fetch())/* fetch values */
			{
				$retval= $maxpunkte;
			}
		}
		$stmt1->close();/* close statement */
		
		return $retval;
	}
	
	
	
	/**
	 * getVorherigerPlatzFromTippspieluserID<br>
	 * Ermittelt den vorherigen Platz in der Tabelle für die jeweils angegebene Liga
	 * @param tippspieluserID
	 * @param liga
	 * @param DBConn
	 * @return Platz
	 */
	function getVorherigerPlatzFromTippspieluserID($tippspieluserID, $liga, $DBConn)
	{
	    if ($liga == 1)
	    {
	       $SQL = "SELECT vorherigeplatzierung FROM tippspieluser WHERE ID = $tippspieluserID";
	    }
	    elseif ($liga == 2)
	    {
	        $SQL = "SELECT vorherigeplatzierung2 FROM tippspieluser WHERE ID = $tippspieluserID";
	    }
	    
	    if ($stmt1 = $DBConn->prepare($SQL))
	    {
	        $stmt1->execute(); /* execute statement */
	        $stmt1->bind_result($vorherigeplatzierung); /* bind result variables */
	        while ($stmt1->fetch())/* fetch values */
	        {
	            $Platz= $vorherigeplatzierung;
	        }
	    }
	    $stmt1->close();/* close statement */
	    

	    if ($Platz== "" )
	    {
	        return "-";
	    }
	    else
	    {
	        return $Platz;
	    }
	}
	
	/**
	 * get_TippspielUserIDFromTippspielusername<br>
	 * Ermittelt die ID des Tippspielusers aus der Tippspielusertabelle
	 * @param $tippspielusername
	 * @param DBConn
	 * @return TippspieluserID
	 */
	function get_TippspielUserIDFromTippspielusername($tippspielusername, $DBConn)
	{
	    
	    $SQL = "SELECT ID FROM tippspieluser where 1=1 and username = '$tippspielusername'";
	    
	    $retVal = 0;
	    
	    if ($stmt = $DBConn->prepare($SQL))
	    {
	        $stmt->execute(); /* execute statement */
	        $stmt->bind_result($ID); /* bind result variables */
	        while ($stmt->fetch())/* fetch values */
	        {
	            $retVal = $ID;
	        }
	    }
	    $stmt->close();/* close statement */
	    
	    return $retVal;
	}
	
	/**
	 * TeamnamenErsetzen<br>
	 * /ersetzt die falschen Teamnamen mit den korrekten Namen
	 * @param TeamName
	 * @return TeamName
	 */
	function TeamnamenErsetzen($Teamname)
	{
		
		($Teamname == 'Bayer 04 Leverkusen'? $Teamname = 'Bayer Leverkusen': $Teamname = $Teamname);
		($Teamname == 'TSG Hoffenheim'? $Teamname = 'TSG 1899 Hoffenheim': $Teamname = $Teamname);
		($Teamname == 'SV Werder Bremen'? $Teamname = 'Werder Bremen': $Teamname = $Teamname);
		($Teamname == 'SV 07 Elversberg'? $Teamname = 'SV Elversberg': $Teamname = $Teamname);
		($Teamname == 'Athletic Club'? $Teamname = 'Athletic Bilbao': $Teamname = $Teamname);
		($Teamname == 'Union Saint-Gilloise'? $Teamname = 'Royale Union Saint-Gilloise': $Teamname = $Teamname);
		($Teamname == 'SL Benfica'? $Teamname = 'Benfica Lissabon': $Teamname = $Teamname);
		($Teamname == 'FC Villareal'? $Teamname = 'FC Villarreal': $Teamname = $Teamname);
		($Teamname == 'Chelsea FC'? $Teamname = 'FC Chelsea': $Teamname = $Teamname);
		($Teamname == 'Atletico Madrid'? $Teamname = 'Atlético Madrid': $Teamname = $Teamname);
		($Teamname == 'FC Brügge'? $Teamname = 'Club Brügge': $Teamname = $Teamname);
		($Teamname == 'Newcastle United FC'? $Teamname = 'Newcastle United': $Teamname = $Teamname);
		($Teamname == 'SSC Neapel'? $Teamname = 'SSC Napoli': $Teamname = $Teamname);
		($Teamname == 'Sporting CP'? $Teamname = 'Sporting Lissabon': $Teamname = $Teamname);
		($Teamname == 'FK Kairat'? $Teamname = 'Qairat Almaty': $Teamname = $Teamname);
		

		return $Teamname;

	}

	/**
	 * SpieltagAuswerten<br>
	 * Wertet die Tipps für einen Spieltag eines Users aus
	 * @param $userID
	 * @param $SpielID
	 * @param $username
	 * @param $Saison
	 * @param $Spieltag
	 * @param $Heim_Tipp
	 * @param $Ausw_Tipp
	 * @param $Wettbewerb
	 * @param $Liga
	 * @param $DBConn
	 * @return affectedRows
	 */
	function SpieltagAuswerten($userID, $SpielID, $username, $Saison, $Spieltag, $Heim_Tipp, $Ausw_Tipp, $Wettbewerb, $Liga, $DBConn)
	{
		
		$affected = 0;
		if (($Wettbewerb == 'liga') or ($Wettbewerb == 'Liga'))
		{
			$SQL= "SELECT * FROM saison WHERE Heim_Tore is not null AND ID = $SpielID AND spieltag = $Spieltag and saison = $Saison and Liga = $Liga and wettbewerb = '$Wettbewerb' order by spieltag, ID";
		}
		else
		{
			$SQL= "SELECT * FROM saison WHERE Heim_Tore is not null AND ID = $SpielID AND spieltag = $Spieltag and saison = $Saison and wettbewerb = '$Wettbewerb' order by spieltag, ID";
			
		}
		//echo $SQL . "<br>";
		$result_Spiele= $DBConn->query($SQL);
		while ($row_Spiele= $result_Spiele->fetch_assoc())
		{
			$heimteam = $row_Spiele["Heim_Team"];
			$auswteam = $row_Spiele["Ausw_Team"];

			
			if (($Wettbewerb == 'liga') or ($Wettbewerb == 'Liga'))
			{
				$heimtore = $row_Spiele["Heim_Tore"];
				$auswtore = $row_Spiele["Ausw_Tore"];
			}
			else
			{
				$heimtore = $row_Spiele["Heim_Tore_90"];
				$auswtore = $row_Spiele["Ausw_Tore_90"];
			}
			
				
			if ($heimtore <> "" and $auswtore <> "")
			{
				if ($Saison == 2009)
				{
					//korrektes Ergebnis
					if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
					{
						$Punkte = 5;
					}
					//Tordifferenz richtig
					elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
					{
						$Punkte = 3;
					}
					//Heimsieg
					elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
					{
						$Punkte = 1;
					}
					//Unentschieden
					elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
					{
						$Punkte = 3;
					}
					//Auswärtssieg
					elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
					{
						$Punkte = 1;
					}
					//NIX
					else
					{
						$Punkte = 0;
					}
					
				}
				else
				{
					
					//korrektes Ergebnis
					if (($heimtore == $Heim_Tipp) AND ($auswtore == $Ausw_Tipp))
					{
						$Punkte = 3;
					}
					//Tordifferenz richtig
					elseif ( ($heimtore - $auswtore) == ($Heim_Tipp - $Ausw_Tipp) )
					{
						$Punkte = 2;
					}
					//Heimsieg
					elseif (($Heim_Tipp > $Ausw_Tipp) && ($heimtore > $auswtore))
					{
						$Punkte = 1;
					}
					//Unentschieden
					elseif ( ($Heim_Tipp == $Ausw_Tipp) && ($heimtore == $auswtore) )
					{
						$Punkte = 2;
					}
					elseif (($Heim_Tipp < $Ausw_Tipp) && ($heimtore < $auswtore))
					{
						$Punkte = 1;
					}
					//NIX
					else
					{
						$Punkte = 0;
					}
				}
			}
			else
			{
				$Punkte = 0;
				return 0;
			}
			$SQL = "Update tippspieltipps set punkte = $Punkte ";
			$SQL .= " WHERE SpielID = $SpielID AND tippspieluserID = $userID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			// echo $SQL . "<br>";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
			
		}
		
		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
		writeLogFileData($logtext, 1);
		return $affected;
	}
	
	/**
	 * TipppaarungenAuswerten<br>
	 * Wertet den Spieltag eines Users aus
	 * @param $tippspieluser
	 * @param $tippspielusername
	 * @param $Saison
	 * @param $Spieltag
	 * @param $Gesamtpunkte
	 * @param $Wettbewerb
	 * @param $Liga
	 * @param $DBConn
	 * @return affectedRows
	 */
	function TipppaarungenAuswerten($tippspieluser, $tippspielusername, $Saison, $Spieltag, $Gesamtpunkte, $Wettbewerb, $Liga, $DBConn)
	{
		$affected = 0;
		if(strtolower($Wettbewerb) == 'liga' )
		{
			$SQL = "Update tippspielsaison set Heim_Tore = $Gesamtpunkte ";
			$SQL .= " WHERE Heim_Team = '$tippspielusername' AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb' and Liga = $Liga";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
			
			$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
			writeLogFileData($logtext, 1);
			
			$SQL = "Update tippspielsaison set Ausw_Tore = $Gesamtpunkte ";
			$SQL .= " WHERE Ausw_Team = '$tippspielusername' AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb' and Liga = $Liga";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
		}
		else 
		{		
			$SQL = "Update tippspielsaison set Heim_Tore_90 = $Gesamtpunkte, Heim_Tore = $Gesamtpunkte ";
			$SQL .= " WHERE Heim_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
			
			$SQL = "Update tippspielsaison set Ausw_Tore_90 = $Gesamtpunkte, Ausw_Tore = $Gesamtpunkte ";
			$SQL .= " WHERE Ausw_Team_ID = $tippspieluser AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
		}
		
		$logtext = $username . " - " . $SQL . " - " . $affected . "\r\n";
		writeLogFileData($logtext, 1);
		return $affected;
	}
	
	/**
	 * PokalEntscheidung<br>
	 * Ermitteln, wer n.V. oder n.E. Weiterkommt. Dazu wird die Einzelwertung abgefragt
	 * @param $Saison
	 * @param $Spieltag
	 * @param $Wettbewerb
	 * @param $DBConn
	 * @return affectedRows
	 */
	function PokalEntscheidung($Saison, $Spieltag, $Wettbewerb, $DBConn)
	{
		//Paarungen des Spieltags mit unentschieden ermitten
		$SQL = "Select * from tippspielsaison ";
		$SQL .= " WHERE Heim_Tore_90 = Ausw_Tore_90 AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		
		$result_Entscheidung= $DBConn->query($SQL);
		while ($row_Entscheidung= $result_Entscheidung->fetch_assoc())
		{
			$Heim_Team_ID = $row_Entscheidung["Heim_Team_ID"];
			$Ausw_Team_ID = $row_Entscheidung["Ausw_Team_ID"];
			$Heim_Tore = $row_Entscheidung["Heim_Tore_90"];
			$Ausw_Tore = $row_Entscheidung["Ausw_Tore_90"];
			
			//Wer hat die meisten einzelpunkte?
			$SQL = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $Heim_Team_ID AND saison = $Saison and wettbewerb = 'Liga'";
			$result_Gesamtpunkte= $DBConn->query($SQL);
			while ($row_Gesamtpunkte= $result_Gesamtpunkte->fetch_assoc())
			{
				$GesamtpunkteHeim = $row_Gesamtpunkte["Gesamtpunkte"];
			}
			$SQL = "SELECT Sum(Punkte) as Gesamtpunkte FROM tippspieltipps WHERE tippspieluserID = $Ausw_Team_ID AND saison = $Saison and wettbewerb = 'Liga'";
			$result_Gesamtpunkte= $DBConn->query($SQL);
			while ($row_Gesamtpunkte= $result_Gesamtpunkte->fetch_assoc())
			{
				$GesamtpunkteAusw = $row_Gesamtpunkte["Gesamtpunkte"];
			}
			
			if ($GesamtpunkteHeim > $GesamtpunkteAusw)
			{
				$Heim_Tore++;
				$Bemerkung = "n.V.";
			}
			elseif ($GesamtpunkteHeim < $GesamtpunkteAusw)
			{
				$Ausw_Tore++;
				$Bemerkung = "n.V.";
			}
			else
			{
				$zufall = rand(0,1);
				if ($zufall == 0)
				{
					$Heim_Tore++;
				}
				else
				{
					$Ausw_Tore++;
				}
				$Bemerkung = "n.E.";
			}
			
			//Eintragen
			
			$SQL = "Update tippspielsaison set Heim_Tore = $Heim_Tore, Bemerkung = '$Bemerkung' ";
			$SQL .= " WHERE Heim_Team_ID = $Heim_Team_ID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
			
			$SQL = "Update tippspielsaison set Ausw_Tore = $Ausw_Tore, Bemerkung = '$Bemerkung' ";
			$SQL .= " WHERE Ausw_Team_ID = $Ausw_Team_ID AND saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
			$result = $DBConn->query($SQL);
			$affected += $DBConn->affected_rows;
					
		}
		
		return $affected;
	}
	
	/**
	 * PokalWeiterkommen<br>
	 * Rundensieger eine Runde weiter setzen
	 * @param $Saison
	 * @param $Spieltag
	 * @param $Wettbewerb
	 * @param $DBConn
	 * @return affectedRows
	 */
	function PokalWeiterkommen($Saison, $Spieltag, $Wettbewerb, $DBConn)
	{
		//Paarungen des Spieltags mit unentschieden ermitten
		$SQL = "Select * from tippspielsaison ";
		$SQL .= " WHERE saison = $Saison AND spieltag = $Spieltag AND wettbewerb = '$Wettbewerb'";
		$result_Entscheidung= $DBConn->query($SQL);
		while ($row_Entscheidung= $result_Entscheidung->fetch_assoc())

		{
			$Heim_Team_ID = $row_Entscheidung["Heim_Team_ID"];
			$Ausw_Team_ID = $row_Entscheidung["Ausw_Team_ID"];
			$Heim_Tore = $row_Entscheidung["Heim_Tore"];
			$Ausw_Tore = $row_Entscheidung["Ausw_Tore"];
			
			
			if (strtolower($Wettbewerb) == 'cl')
			{
				$spaltenname = 'clrunde';
			}
			elseif (strtolower($Wettbewerb) == 'el')
			{
				$spaltenname = 'elrunde';
			}
			else
			{
				$spaltenname = 'dfbrunde';
			}
				
				
			if ($Heim_Tore > $Ausw_Tore)
			{
				$SQL = "Update tippspieluser set $spaltenname = $Spieltag+1";
				$SQL .= " WHERE ID = $Heim_Team_ID";
				$result = $DBConn->query($SQL);
				$affected += $DBConn->affected_rows;
				
			}
			else
			{
				$SQL = "Update tippspieluser set $spaltenname = $Spieltag+1";
				$SQL .= " WHERE ID = $Ausw_Team_ID";
				$result = $DBConn->query($SQL);
				$affected += $DBConn->affected_rows;
			}


		}
		
		return $affected;
		
	}
	
	/**
	 * checkTippspielrundeVorhanden<br>
	 * Prüft, ob ein Spieltag bereits ausgelost ist
	 * @param $Wettbewerb
	 * @param $Saison
	 * @param $Spieltag
	 * @param $DBConn
	 * @return 0/1
	 */
	function checkTippspielrundeVorhanden($Wettbewerb, $Saison, $Spieltag, $DBConn)
	{
		$spieltag_vorhanden = 0;
		$SQL = "SELECT * FROM tippspielsaison WHERE Wettbewerb = '$Wettbewerb'  AND Saison = $Saison AND Spieltag = $Spieltag limit 1";
		
		$result_vorhanden = $DBConn->query($SQL);
		while ($row_vorhanden= $result_vorhanden->fetch_assoc())
		{
			$spieltag_vorhanden = $row_vorhanden["Spieltag"];
		}
		
		// wenn Spieltag vorhanden, dann return = 1
		if ($spieltag_vorhanden > 0)
		{
			return 1;
		}
		else //Spielrunde noch nicht vorhanden
		{
			return 0;
		}
	}
	
?>
