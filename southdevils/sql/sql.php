<?php

/* ******************************************************************************************
 * SQL für SPIELTAGE
 ******************************************************************************************** */ 


/**
* SQL_getSpieltageFromSaisonAndLiga<br>
* Spieltage einer Saison incl Relegation
* @param saison 
* @param liga 
* @return SQL für alle Spieltage
*/
function SQL_getSpieltageFromSaisonAndLiga($saison, $liga)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL . " FROM saison WHERE Liga = $liga AND (Wettbewerb = 'Liga' or Wettbewerb = 'Relegation') AND Saison = $saison Order By Spieltag, Datum, ID";
		
		return $SQL;
	}

/**
* SQL_getSpieltagFromSaisonAndLiga<br>
* Erstellt SQL für den gewählen Spieltag der Liga und Wettbewerb
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag
*/
function SQL_getSpieltagFromSaisonAndLiga($saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL . " FROM saison WHERE Liga = $liga AND Wettbewerb = '$wettbewerb' AND Saison = $saison AND Spieltag = $spieltag Order By Spieltag, Datum, ID";
		
		return $SQL;
	}

/**
* SQL_Frauen_getSpieltagFromSaisonAndLiga<br>
* Erstellt SQL für den gewählen Spieltag der Liga und Wettbewerb
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag
*/
function SQL_Frauen_getSpieltagFromSaisonAndLiga($saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL . " FROM saison_frauen WHERE Liga = $liga AND Wettbewerb = '$wettbewerb' AND Saison = $saison Order By Spieltag, Datum, ID";
		
		return $SQL;
	}
	
/**
* SQL_getSpielStatistikFromSpielIDundWettbewerb<br>
* Erstellt SQL für das gewählte Spiel
* @param spielid
* @param wettbewerb
* @return SQL für gewähltes Spiel
*/
function SQL_getSpielStatistikFromSpielIDundWettbewerb($spielID, $wettbewerb)
	{
		$SQL = "Select * From saison WHERE ID = $spielID and wettbewerb = '$wettbewerb';";
		return $SQL;
	}

/**
* SQL_getAlleSpieleEinerPaarungFromSaison<br>
* Erstellt SQL für die gewählte Paarung
* @param Heim_Team
* @param Ausw_Team
* @return SQL für gewählte Paarung
*/
function SQL_getAlleSpieleEinerPaarungFromSaison($Heim_Team, $Ausw_Team)
	{
		$SQL = "Select * From saison WHERE ((Heim_Team = '$Heim_Team' AND Ausw_Team = '$Ausw_Team' AND Heim_Tore is not NULL AND Ausw_Tore is not NULL) ";
		$SQL .= " OR (Heim_Team = '$Ausw_Team' AND Ausw_Team = '$Heim_Team' AND Heim_Tore is not NULL AND Ausw_Tore is not NULL)) order by Datum desc";
		return $SQL;
	}
	
	
/**
* SQL_getSpieltageFromSaisonAndWettbewerb<br>
* Erstellt SQL für alle Spiele eines Wettbewerbs
* @param saison 
* @param wettbewerb
* @param spieltag (optional)
* @return SQL für gewählten Spieltag
*/
function SQL_getSpieltageFromSaisonAndWettbewerb($saison, $wettbewerb, $spieltag)
	{
		
		if ($spieltag > 0 )
		{
			$SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb, Bemerkung";
			$SQL = $SQL . " FROM saison WHERE Wettbewerb = '$wettbewerb' AND Saison = $saison AND Spieltag = $spieltag Order By Spieltag, Datum, ID";
		}	
		else 
		{
			$SQL = "SELECT ID, Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb, Bemerkung";
			$SQL = $SQL . " FROM saison WHERE Wettbewerb = '$wettbewerb' AND Saison = $saison Order By Spieltag, Datum, ID";
		}	
		
		return $SQL;
	}
	
	
/**

* SQL_getHeimspiele4TeamFromSaisonAndLiga<br>
* Erstellt SQL für ein Team bis zum gewählten Spieltag der Liga und Wettbewerb
* @param team_id
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag und Team
*/
function SQL_getHeimspiele4TeamFromSaisonAndLiga($Heim_Team_ID, $saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL." FROM saison WHERE Heim_Team_ID = $Heim_Team_ID AND Spieltag <= $spieltag AND Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}

/**

* SQL_Frauen_getHeimspiele4TeamFromSaisonAndLiga<br>
* Erstellt SQL für ein Team bis zum gewählten Spieltag der Liga und Wettbewerb
* @param team_id
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag und Team
*/
function SQL_Frauen_getHeimspiele4TeamFromSaisonAndLiga($Heim_Team_ID, $saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL. " FROM saison_frauen WHERE Heim_Team_ID = $Heim_Team_ID AND Spieltag <= $spieltag AND Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}
	
/**
*  SQL_getHeimspiele4Team<br>
* Erstellt SQL für ein Team der Liga und Wettbewerb
* @param team_id
* @param liga 
* @param wettbewerb
* @return SQL für gewählten Spieltag und Team
*/
function SQL_getHeimspiele4Team($Heim_Team_ID, $liga, $wettbewerb)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb, Saison";
		$SQL = $SQL." FROM saison WHERE Heim_Team_ID = $Heim_Team_ID AND Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}
	
	
/**	
* SQL_getAuswaertsspiele4TeamFromSaisonAndLiga<br>
* Erstellt SQL für ein Team bis zum gewählten Spieltag der Liga und Wettbewerb
* @param team_id
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag und Team
*/
function SQL_getAuswaertsspiele4TeamFromSaisonAndLiga($Ausw_Team_ID, $saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL." FROM saison WHERE Ausw_Team_ID = $Ausw_Team_ID AND Spieltag <= $spieltag AND Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}

/**	
* SQL_Frauen_getAuswaertsspiele4TeamFromSaisonAndLiga<br>
* Erstellt SQL für ein Team bis zum gewählten Spieltag der Liga und Wettbewerb
* @param team_id
* @param saison 
* @param liga 
* @param wettbewerb
* @param spieltag
* @return SQL für gewählten Spieltag und Team
*/
function SQL_Frauen_getAuswaertsspiele4TeamFromSaisonAndLiga($Ausw_Team_ID, $saison, $liga, $wettbewerb, $spieltag)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb";
		$SQL = $SQL." FROM saison_frauen WHERE Ausw_Team_ID = $Ausw_Team_ID AND Spieltag <= $spieltag AND Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}
	
/**	
* SQL_getAuswaertsspiele4Team<br>
* Erstellt SQL für ein Team  der Liga und Wettbewerb
* @param team_id
* @param liga 
* @param wettbewerb
* @return SQL für gewählten Spieltag und Team
*/
function SQL_getAuswaertsspiele4Team($Ausw_Team_ID, $liga, $wettbewerb)
	{
		$SQL = "SELECT Datum, Uhrzeit, Spieltag, Heim_Team, Ausw_Team, Heim_Team_ID, Ausw_Team_ID, Heim_Tore, Ausw_Tore, Wettbewerb, Saison";
		$SQL = $SQL." FROM saison WHERE Ausw_Team_ID = $Ausw_Team_ID AND Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}
	
/**
* SQL_getAktuellenSpieltag<br>
* Ermittelt den aktuellen Spieltag einer Saison und Wettbewerb
* @param saison 
* @param liga (optional, 0 wenn nicht gewünscht )
* @param wettbewerb
* @return SQL für aktuellen Spieltag
*/
function SQL_getAktuellenSpieltag($saison, $liga, $wettbewerb )
	{
		//Wenn Liga angegeben
		if ($liga <> 0)
		{
			$SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE saison = $saison AND Wettbewerb = '$wettbewerb' AND Liga = $liga AND Heim_Tore is not null";
		}
		else //Wenn ohne Liga'
		{
			$SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison WHERE saison = $saison AND Wettbewerb = '$wettbewerb' AND Heim_Tore is not null";
		}
		
		return $SQL;
	}

	/**
	 * SQL_getAnzahlSpieltage<br>
	 * Ermittelt die Anzahl an Spieltage einer Saison und Wettbewerb
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @return SQL für Anzahl Spieltage
	 */
	function SQL_getAnzahlSpieltage($saison, $liga, $wettbewerb )
	{
	    //Wenn Liga angegeben
	    if ($liga <> 0)
	    {
	        $SQL = "SELECT MAX(Spieltag) AS anzahlSpieltage FROM saison WHERE saison = $saison AND Wettbewerb = '$wettbewerb' AND Liga = $liga";
	    }
	    else //Wenn ohne Liga'
	    {
	        $SQL = "SELECT MAX(Spieltag) AS anzahlSpieltage FROM saison WHERE saison = $saison AND Wettbewerb = '$wettbewerb'";
	    }
	    
	    return $SQL;
	}
	
	
	/**
	 * SQL_isSpieltagAbgeschlossen<br>
	 * Prüft, ob der Spieltag abgeschlossen ist
	 * @param saison
	 * @param liga (optional, 0 wenn nicht gewünscht )
	 * @param wettbewerb
	 * @param spieltag
	 * @return SQL für die Prüfung
	 */
	function SQL_isSpieltagAbgeschlossen($saison, $liga, $wettbewerb, $spieltag )
	{
	    //Wenn Liga angegeben
	    if ($liga <> 0)
	    {
	        $SQL = "SELECT COUNT(*) AS anzahlOffenerSpiele FROM saison WHERE spieltag = $spieltag AND saison = $saison AND Wettbewerb = '$wettbewerb' AND Liga = $liga AND Heim_Tore is null";
	    }
	    else //Wenn ohne Liga'
	    {
	        $SQL = "SELECT COUNT(*) AS anzahlOffenerSpiele FROM saison WHERE spieltag = $spieltag AND saison = $saison AND Wettbewerb = '$wettbewerb' AND Heim_Tore is null";
	    }
	    
	    return $SQL;
	}
	
	
/**
* SQL_Frauen_getAktuellenSpieltag<br>
* Ermittelt den aktuellen Spieltag einer Saison und Wettbewerb
* @param saison 
* @param liga (optional, 0 wenn nicht gewünscht )
* @param wettbewerb
* @return SQL für aktuellen Spieltag
*/
function SQL_Frauen_getAktuellenSpieltag($saison, $liga, $wettbewerb )
	{
		//Wenn Liga angegeben
		if ($liga <> 0)
		{
			$SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison_frauen WHERE saison = $saison AND Wettbewerb = '$wettbewerb' AND Liga = $liga AND Heim_Tore is not null";
		}
		else //Wenn ohne Liga'
		{
			$SQL = "SELECT MAX(Spieltag) AS akt_Spieltag FROM saison_frauen WHERE saison = $saison AND Wettbewerb = '$wettbewerb' AND Heim_Tore is not null";
		}
		
		return $SQL;
	}
	
	
/**
* SQL_getAktuelleSaison<br>
* Ermittelt die aktuelle Saison aus der Parametertabelle
* @return SQL für aktuelle Saison
*/
function SQL_getAktuelleSaison()
	{
		$SQL = "Select Parameterwert as Saison FROM southdevilsparameter WHERE Parametername = 'Saison'";
		return $SQL;
	}
	
	
	
/* ******************************************************************************************
 * SQL für TEAMS
 ******************************************************************************************** */ 	
/**
* SQL_getTeamsEinerSaisonUndLiga<br>
* Erstellt SQL für die Teamliste einer Saison und Liga für einen Wettbewerb
* @param saison 
* @param liga 
* @param wettbewerb
* @return SQL für alle Teams einer Liga
*/
function SQL_getTeamsEinerSaisonUndLiga($saison, $liga, $wettbewerb)
	{
		$SQL = "SELECT distinct Heim_Team, Heim_Team_ID FROM saison where Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga order by Heim_Team";
		return $SQL;
	}

/* SQL_getTeamNameFromTeamID<br>
* Erstellt SQL für dden Teamnamen zu einer TeamID
* @param teamid
* @return SQL für Team
*/
function SQL_getTeamNameFromTeamID($teamid)
	{
		$SQL = "SELECT Teamname FROM team where ID = $teamid";
		return $SQL;
	}

/**
* SQL_getSpielerlisteFromTeamID<br>
* Erstellt SQL für die Liste aller Spieler eines Teams
* @param teamID
* @param positionID
* @return SQL für alle Spieler eines Teams
*/
function SQL_getSpielerlisteFromTeamID($teamID, $position)
	{
	    
	    if ($position > 0)
		{
			$SQL = "SELECT bulitipp_teams_spieler.id as id, nummer, name, vorname, land, birthday, position from team inner join bulitipp_teams_spieler on team.BuliID = bulitipp_teams_spieler.team_id where team.ID = $teamID and position = $position order by position, Nummer";	
		}
		else 
		{
			$SQL = "SELECT bulitipp_teams_spieler.id as id, nummer, name, vorname, land, birthday, position from team inner join bulitipp_teams_spieler on team.BuliID = bulitipp_teams_spieler.team_id where team.ID = $teamID order by position, Nummer";
		}
		return $SQL;
	}

	
/**
 * SQL_getTabelleFromSaisonUndLiga<br>
 * Erstellt SQL für die Tabelle der Saison für eine Liga an einem Spieltag
 * @param saison
 * @param liga
 * @param spieltag
 * @return SQL die Tabelle
 */
	function SQL_getTabelleFromSaisonUndLiga($saison, $liga, $spieltag)
{
        
        $SQL = "Select";
        $SQL .= " ROW_NUMBER() OVER (ORDER BY gesamtpunkte desc, tordifferenz desc, toregesamt desc, teamname) AS Platz,";
        $SQL .= " g.saison,";
        $SQL .= " g.teamname,";
        $SQL .= " g.heimpunkte + g.auswpunkte as gesamtpunkte,";
        $SQL .= " g.heimgegenpunkte + g.auswgegenpunkte as gesamtgegenpunkte,";
        
        If ($saison == 2003)
        {
            $SQL .= " IF ((g.ID=2),(g.heimpunkte + g.auswpunkte - 3), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
        }
        elseIf ($saison == 1999)
        {
            $SQL .= " IF ((g.ID=19),(g.heimpunkte + g.auswpunkte - 2), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
        }
        elseIf ($saison == 1993)
        {
            $SQL .= " IF ((g.ID=17),(g.heimpunkte + g.auswpunkte - 4), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
        }
        elseIf ($saison == 1971)
        {
            $SQL .= " IF ((g.ID=9),0, (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
        }
        else 
        {
            $SQL .= " g.heimpunkte + g.auswpunkte as gesamtpunktemitabzug,";
        }
        
        $SQL .= " g.heimpunkte,";
        $SQL .= " g.auswpunkte,";
        $SQL .= " g.heimgegenpunkte,";
        $SQL .= " g.auswgegenpunkte,";
        $SQL .= " (g.Heimtore + g.Auswtore) as Toregesamt,";
        $SQL .= " (g.Heimgegentore + g.Auswgegentore) as Gegentoregesamt,";
        $SQL .= " (g.Heimtore + g.Auswtore) - (g.Heimgegentore + g.Auswgegentore) as Tordifferenz,";
        $SQL .= " (g.heimsiege + g.auswsiege) as Siege,";
        $SQL .= " (g.heimunentschieden + g.auswunentschieden) as Unentschieden,";
        $SQL .= " (g.heimniederlagen + g.auswniederlagen) as Niederlagen,";
        $SQL .= " g.heimsiege,";
        $SQL .= " g.heimniederlagen,";
        $SQL .= " g.heimunentschieden,";
        $SQL .= " g.auswsiege,";
        $SQL .= " g.auswniederlagen,";
        $SQL .= " g.auswunentschieden";
        $SQL .= " From";
        $SQL .= " 	(SELECT";
        $SQL .= " t.teamname,";
        $SQL .= " t.ID,";
        $SQL .= " $saison as saison,";
        $SQL .= " ifnull((SELECT sum(s.Heim_Tore) FROM saison s WHERE s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Heimtore,";
        $SQL .= " ifnull((SELECT sum(s.Ausw_Tore) FROM saison s WHERE s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Auswtore,";
        $SQL .= " ifnull((SELECT sum(s.Heim_Tore) FROM saison s WHERE s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Heimgegentore,";
        $SQL .= " ifnull((SELECT sum(s.Ausw_Tore) FROM saison s WHERE s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Auswgegentore,";
        $SQL .= " ifnull((select sum(Punktesummieren (s.Heim_Tore, s.Ausw_Tore, s.saison, t.ID)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimpunkte,";
        $SQL .= " ifnull((select sum(Punktesummieren(s.Ausw_Tore, s.Heim_Tore, s.saison, t.ID)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswpunkte,";
        $SQL .= " ifnull((select sum(Punktesummieren (s.Heim_Tore, s.Ausw_Tore, s.saison, t.ID)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimgegenpunkte,";
        $SQL .= " ifnull((select sum(Punktesummieren(s.Ausw_Tore, s.Heim_Tore, s.saison, t.ID)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswgegenpunkte,";
        $SQL .= " ifnull((select sum(Siegesummieren(s.Heim_Tore, s.Ausw_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimsiege,";
        $SQL .= " ifnull((select sum(Siegesummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimniederlagen,";
        $SQL .= " ifnull((select sum(Unentschiedensummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimunentschieden,";
        $SQL .= " ifnull((select sum(Siegesummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswsiege,";
        $SQL .= " ifnull((select sum(Siegesummieren(s.Heim_Tore, s.Ausw_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswniederlagen,";
        $SQL .= " ifnull((select sum(Unentschiedensummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswunentschieden";
        $SQL .= "    		FROM";
        $SQL .= " team t";
        $SQL .= "    	WHERE	t.ID in (select distinct Heim_Team_ID from saison where saison = $saison and Wettbewerb = 'liga' and liga = $liga) ";
        $SQL .= " GROUP BY t.id";
        $SQL .= "    	) as g";
        $SQL .= " order BY gesamtpunktemitabzug desc, tordifferenz desc, toregesamt desc, teamname";

    return $SQL;
}




/**
 * SQL_getAktuellePlatzierungVonTeam<br>
 * Erstellt SQL für Platzierung einer Mannschaft an einem Spieltage
 * @param saison
 * @param liga
 * @param spieltag
 * @param teamname
 * @return SQL für Platzierung eines Teams
 */
function SQL_getAktuellePlatzierungVonTeam($saison, $liga, $spieltag, $teamname)
{
    
    $SQL = "Select Platz, teamname FROM (";
    $SQL .= " Select";
    $SQL .= " ROW_NUMBER() OVER (ORDER BY gesamtpunkte desc, tordifferenz desc, toregesamt desc, teamname) AS Platz,";
    $SQL .= " g.saison,";
    $SQL .= " g.teamname,";
    $SQL .= " g.heimpunkte + g.auswpunkte as gesamtpunkte,";
    $SQL .= " g.heimgegenpunkte + g.auswgegenpunkte as gesamtgegenpunkte,";
    
    If ($saison == 2003)
    {
        $SQL .= " IF ((g.ID=2),(g.heimpunkte + g.auswpunkte - 3), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
    }
    elseIf ($saison == 1999)
    {
        $SQL .= " IF ((g.ID=19),(g.heimpunkte + g.auswpunkte - 2), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
    }
    elseIf ($saison == 1993)
    {
        $SQL .= " IF ((g.ID=17),(g.heimpunkte + g.auswpunkte - 4), (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
    }
    elseIf ($saison == 1971)
    {
        $SQL .= " IF ((g.ID=9),0, (g.heimpunkte + g.auswpunkte)) as gesamtpunktemitabzug,";
    }
    else
    {
        $SQL .= " g.heimpunkte + g.auswpunkte as gesamtpunktemitabzug,";
    }
    
    $SQL .= " g.heimpunkte,";
    $SQL .= " g.auswpunkte,";
    $SQL .= " g.heimgegenpunkte,";
    $SQL .= " g.auswgegenpunkte,";
    $SQL .= " (g.Heimtore + g.Auswtore) as Toregesamt,";
    $SQL .= " (g.Heimgegentore + g.Auswgegentore) as Gegentoregesamt,";
    $SQL .= " (g.Heimtore + g.Auswtore) - (g.Heimgegentore + g.Auswgegentore) as Tordifferenz,";
    $SQL .= " (g.heimsiege + g.auswsiege) as Siege,";
    $SQL .= " (g.heimunentschieden + g.auswunentschieden) as Unentschieden,";
    $SQL .= " (g.heimniederlagen + g.auswniederlagen) as Niederlagen,";
    $SQL .= " g.heimsiege,";
    $SQL .= " g.heimniederlagen,";
    $SQL .= " g.heimunentschieden,";
    $SQL .= " g.auswsiege,";
    $SQL .= " g.auswniederlagen,";
    $SQL .= " g.auswunentschieden";
    $SQL .= " From";
    $SQL .= " 	(SELECT";
    $SQL .= " t.teamname,";
    $SQL .= " t.ID,";
    $SQL .= " $saison as saison,";
    $SQL .= " ifnull((SELECT sum(s.Heim_Tore) FROM saison s WHERE s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Heimtore,";
    $SQL .= " ifnull((SELECT sum(s.Ausw_Tore) FROM saison s WHERE s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Auswtore,";
    $SQL .= " ifnull((SELECT sum(s.Heim_Tore) FROM saison s WHERE s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Heimgegentore,";
    $SQL .= " ifnull((SELECT sum(s.Ausw_Tore) FROM saison s WHERE s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag GROUP BY t.ID LIMIT 1),0) as Auswgegentore,";
    $SQL .= " ifnull((select sum(Punktesummieren (s.Heim_Tore, s.Ausw_Tore, s.saison, t.ID)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimpunkte,";
    $SQL .= " ifnull((select sum(Punktesummieren(s.Ausw_Tore, s.Heim_Tore, s.saison, t.ID)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswpunkte,";
    $SQL .= " ifnull((select sum(Punktesummieren (s.Heim_Tore, s.Ausw_Tore, s.saison, t.ID)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimgegenpunkte,";
    $SQL .= " ifnull((select sum(Punktesummieren(s.Ausw_Tore, s.Heim_Tore, s.saison, t.ID)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswgegenpunkte,";
    $SQL .= " ifnull((select sum(Siegesummieren(s.Heim_Tore, s.Ausw_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimsiege,";
    $SQL .= " ifnull((select sum(Siegesummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimniederlagen,";
    $SQL .= " ifnull((select sum(Unentschiedensummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Heim_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Heimunentschieden,";
    $SQL .= " ifnull((select sum(Siegesummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswsiege,";
    $SQL .= " ifnull((select sum(Siegesummieren(s.Heim_Tore, s.Ausw_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswniederlagen,";
    $SQL .= " ifnull((select sum(Unentschiedensummieren(s.Ausw_Tore, s.Heim_Tore)) from saison s where s.Ausw_Team_ID = t.ID and s.saison = $saison and Wettbewerb = 'Liga' and s.spieltag <= $spieltag group by t.ID LIMIT 1),0) as Auswunentschieden";
    $SQL .= "    		FROM";
    $SQL .= " team t";
    $SQL .= "    	WHERE	t.ID in (select distinct Heim_Team_ID from saison where saison = $saison and Wettbewerb = 'liga' and liga = $liga) ";
    $SQL .= " GROUP BY t.id";
    $SQL .= "    	) as g";
    $SQL .= " order BY gesamtpunktemitabzug desc, tordifferenz desc, toregesamt desc, teamname) as x";
    $SQL .= " Where x.teamname = '$teamname'";
    
    return $SQL;
}
	
		
	
/* ******************************************************************************************
 * SQL für TEAMS
 ******************************************************************************************** */ 	
/**
* SQL_Frauen_getTeamsEinerSaisonUndLiga<br>
* Erstellt SQL für die Teamliste einer Saison und Liga für einen Wettbewerb
* @param saison 
* @param liga 
* @param wettbewerb
* @return SQL für alle Teams einer Liga
*/
function SQL_Frauen_getTeamsEinerSaisonUndLiga($saison, $liga, $wettbewerb)
	{
		$SQL = "SELECT distinct Heim_Team, Heim_Team_ID FROM saison_frauen where Saison = $saison and Wettbewerb = '$wettbewerb' AND Liga = $liga";
		return $SQL;
	}
	
/**
* SQL_getEwigeTeamsEinerLiga<br>
* Erstellt SQL für die Teamliste der Ewigen Tabelle und Liga 
* @param liga 
* @return SQL für alle Teams einer Liga
*/
function SQL_getEwigeTeamsEinerLiga($liga)
	{
		$SQL = "SELECT distinct Heim_Team, Heim_Team_ID FROM saison where Wettbewerb = 'Liga' AND Liga = $liga";
		return $SQL;
	}

/**
* SQL_getAnzahlSaisonsInLiga<br>
* Zählt, wieviele Saison ein Team in der Liga dabei war
* @param team_id
* @param liga 
* @return SQL für gewählte Liga und Team
*/
function SQL_getAnzahlSaisonsInLiga($Team_ID, $liga)
	{
		$SQL = "SELECT Count(distinct Saison) as Anzahl FROM saison WHERE Heim_Team_ID = $Team_ID and Wettbewerb = 'Liga' AND Liga = $liga";
		return $SQL;
	}

	
	
	
	
	
	
/* ******************************************************************************************
 * SQL für Fanclub
 ******************************************************************************************** */ 	
/**
* SQL_getAnzahlMitglieder<br>
* Ermittelt die aktuelle Mitgliederzahl des Fanclubs
* @return SQL für Mitgliederanzahl
*/
function SQL_getAnzahlMitglieder()
	{
		$SQL = "SELECT count(*) as Mitgliederzahl FROM mitglied where aktiv = 1";
		return $SQL;
	}
	
/**
* SQL_getMitgliederdaten<br>
* Ermittelt die Daten der Fanclubmitglieder
* @return SQL für Mitgliederdaten
*/
function SQL_getMitgliederdaten()
	{
		$SQL = "SELECT mitglied.Mitgliedsnummer, mitglied.Eintrittsdatum, benutzer.ID, benutzer.Nachname, benutzer.Vorname, ";
		$SQL .= "benutzer.Familienstand, benutzer.Ort, benutzer.Geburtstag, benutzer.Hobbies, benutzer.Freigabe, benutzer.Anmerkungen FROM mitglied ";
		$SQL .= "inner join benutzer on mitglied.Benutzer = benutzer.ID where mitglied.aktiv = 1 and status is null order by Mitgliedsnummer";
		return $SQL;
	}
	
?>
