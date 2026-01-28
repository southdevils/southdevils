<?php
include 'db.php';

class Tippspielbenutzer
{
    
    public $tippspieluserID = 0;
    public $username = "";
    public $user_email = "";
    public $user_password = "";
    public $user_lastvisit = "";
    public $user_regdate = "";
    public $name = "";
    public $vorname = "";
    public $ort = "";
    public $lieblingsverein = 0;
    public $bemerkungen = "";
    public $aktiv = 0;
    public $liga = 0;
    public $letzteliga = 0;
    public $aktuelleplatzierung = 0; //Jetzt
    public $vorherigeplatzierung = 0; // Letzter Spieltag 
    public $letzteplatzierung = 0; // Letzte Saison
    public $zufall = 0;
    public $status = 0;
    public $dfbteilnahme = 0;
    public $dfbrunde = 0;
    public $clteilnahme = 0;
    public $clrunde = 0;
    public $elteilnahme = 0;
    public $elrunde = 0;
    public $meistertitel1 = 0;
    public $meistertitel2 = 0;
    public $meistertitel3 = 0;
    public $pokalsiege = 0;
    public $clsiege = 0;
    public $elsiege = 0;
    public $einzelsieger = 0;
    public $punkterekorde = 0;
    public $machtweiter = 0;
    public $aktuelleplatzierung2 = 0; //Jetzt
    public $vorherigeplatzierung2 = 0; // Letzter Spieltag 


    public function __construct($tippspieluserID)
    {
       	$DBConn01 = new MySQLi("localhost", "v109593", "defiant", "v109593");
		if (mysqli_connect_errno()) 
		{
		  return 0;
		}

		$SQL = " SELECT ID, username, user_email, user_password, user_lastvisit, user_regdate, name, vorname, aktiv, liga, vorherigeplatzierung, aktuelleplatzierung, ";
    	$SQL .= " zufall, letzteplatzierung, letzteliga, dfbteilnahme, status, dfbrunde, meistertitel, meistertitel2, meistertitel3, pokalsiege, ";
    	$SQL .= " einzelsieger, punkterekord, ort, lieblingsverein, bemerkungen, machtweiter, clteilnahme, clrunde, elteilnahme, ";
    	$SQL .= " elrunde, clsiege, elsiege, aktuelleplatzierung2, vorherigeplatzierung2  FROM tippspieluser WHERE ID = " . $tippspieluserID;
 
    	if ($stmt01 = $DBConn01->prepare($SQL)) 
		{
			
		    $stmt01->execute(); /* execute statement */
		    $stmt01->bind_result(
		    	$ID, $username, $user_email, $user_password, $user_lastvisit, $user_regdate, $name, $vorname,  $aktiv, $liga, $vorherigeplatzierung, $aktuelleplatzierung, 
    			$zufall, $letzteplatzierung, $letzteliga, $dfbteilnahme, $status, $dfbrunde, $meistertitel, $meistertitel2, $meistertitel3, $pokalsiege, 
    			$einzelsieger, $punkterekord, $ort, $lieblingsverein, $bemerkungen, $machtweiter, $clteilnahme, $clrunde, $elteilnahme,
		        $elrunde, $clsiege, $elsiege, $aktuelleplatzierung2, $vorherigeplatzierung2); /* bind result variables */
		    while ($stmt01->fetch())/* fetch values */ 
		    {
			    $this->tippspieluserID = $ID;
			    $this->username = $username;
			    $this->user_email = $user_email;
			    $this->user_password = $user_password;
			    $this->user_lastvisit = $user_lastvisit;
			    $this->user_regdate = $user_regdate;
			    $this->name = $name;
			    $this->vorname = $vorname;
			    $this->ort = $ort;
			    $this->lieblingsverein = $lieblingsverein;
			    $this->bemerkungen = $bemerkungen;
			    $this->aktiv = $aktiv;
			    $this->liga = $liga;
			    $this->letzteliga = $letzteliga;
			    $this->aktuelleplatzierung = $aktuelleplatzierung; //Jetzt
			    $this->vorherigeplatzierung = $vorherigeplatzierung; // Letzter Spieltag 
			    $this->letzteplatzierung = $letzteplatzierung; // Letzte Saison
			    $this->zufall;
			    $this->status;
			    $this->dfbteilnahme = $dfbteilnahme;
			    $this->dfbrunde = $dfbrunde;
			    $this->clteilnahme = $clteilnahme;
			    $this->clrunde = $clrunde;
			    $this->elteilnahme = $elteilnahme;
			    $this->elrunde = $elrunde;
			    $this->meistertitel1 = $meistertitel;
			    $this->meistertitel2 = $meistertitel2;
			    $this->meistertitel3 = $meistertitel3;
			    $this->pokalsiege = $pokalsiege;
			    $this->clsiege = $clsiege;
			    $this->elsiege = $elsiege;
			    $this->einzelsieger = $einzelsieger;
			    $this->punkterekorde = $punkterekord;
			    $this->machtweiter = $machtweiter;
			    $this->aktuelleplatzierung2 = $aktuelleplatzierung2; //Jetzt
			    $this->vorherigeplatzierung2 = $vorherigeplatzierung2; // Letzter Spieltag 

		    }
			$stmt01->close();/* close statement */
		}
        
    }
	/**
	 * @return the $tippspieluserID
	 */
	public function getTippspieluserID() {
		return $this->tippspieluserID;
	}

	/**
	 * @return the $username
	 */
	public function getUsername() {
		return $this->username;
	}

	/**
	 * @return the $user_email
	 */
	public function getUser_email() {
		return $this->user_email;
	}

	/**
	 * @return the $user_password
	 */
	public function getUser_password() {
		return $this->user_password;
	}

	/**
	 * @return the $user_lastvisit
	 */
	public function getUser_lastvisit() {
		return $this->user_lastvisit;
	}

	/**
	 * @return the $user_regdate
	 */
	public function getUser_regdate() {
		return $this->user_regdate;
	}

	/**
	 * @return the $name
	 */
	public function getName() {
		return $this->name;
	}

	/**
	 * @return the $vorname
	 */
	public function getVorname() {
		return $this->vorname;
	}

	/**
	 * @return the $ort
	 */
	public function getOrt() {
		return $this->ort;
	}

	/**
	 * @return the $lieblingsverein
	 */
	public function getLieblingsverein() 
	{
		if ($this->lieblingsverein == null)
		{
			return 0;
		} 
		else 
		{
			return $this->lieblingsverein;
		}
		
	}

	/**
	 * @return the $bemerkungen
	 */
	public function getBemerkungen() {
		return $this->bemerkungen;
	}

	/**
	 * @return the $aktiv
	 */
	public function getAktiv() {
		return $this->aktiv;
	}

	/**
	 * @return the $liga
	 */
	public function getLiga() {
		return $this->liga;
	}

	/**
	 * @return the $letzteliga
	 */
	public function getLetzteliga() {
		return $this->letzteliga;
	}

	/**
	 * @return the $aktuelleplatzierung
	 */
	public function getAktuelleplatzierung() {
		return $this->aktuelleplatzierung;
	}

	/**
	 * @return the $vorherigeplatzierung
	 */
	public function getVorherigeplatzierung() {
		return $this->vorherigeplatzierung;
	}

	/**
	 * @return the $letzteplatzierung
	 */
	public function getLetzteplatzierung() {
		return $this->letzteplatzierung;
	}

	/**
	 * @return the $zufall
	 */
	public function getZufall() {
		return $this->zufall;
	}

	/**
	 * @return the $status
	 */
	public function getStatus() {
		return $this->status;
	}

	/**
	 * @return the $dfbteilnahme
	 */
	public function getDfbteilnahme() {
		return $this->dfbteilnahme;
	}

	/**
	 * @return the $dfbrunde
	 */
	public function getDfbrunde() {
		return $this->dfbrunde;
	}

	/**
	 * @return the $clteilnahme
	 */
	public function getClteilnahme() {
		return $this->clteilnahme;
	}

	/**
	 * @return the $clrunde
	 */
	public function getClrunde() {
		return $this->clrunde;
	}

	/**
	 * @return the $elteilnahme
	 */
	public function getElteilnahme() {
		return $this->elteilnahme;
	}

	/**
	 * @return the $elrunde
	 */
	public function getElrunde() {
		return $this->elrunde;
	}

	/**
	 * @return the $meistertitel1
	 */
	public function getMeistertitel1() {
		return $this->meistertitel1;
	}

	/**
	 * @return the $meistertitel2
	 */
	public function getMeistertitel2() {
		return $this->meistertitel2;
	}

	/**
	 * @return the $meistertitel3
	 */
	public function getMeistertitel3() {
		return $this->meistertitel3;
	}

	/**
	 * @return the $pokalsiege
	 */
	public function getPokalsiege() {
		return $this->pokalsiege;
	}

	/**
	 * @return the $clsiege
	 */
	public function getClsiege() {
		return $this->clsiege;
	}

	/**
	 * @return the $elsiege
	 */
	public function getElsiege() {
		return $this->elsiege;
	}

	/**
	 * @return the $einzelsieger
	 */
	public function getEinzelsieger() {
		return $this->einzelsieger;
	}

	/**
	 * @return the $punkterekorde
	 */
	public function getPunkterekorde() {
		return $this->punkterekorde;
	}

	/**
	 * @return the $machtweiter
	 */
	public function getMachtweiter() {
		return $this->machtweiter;
	}
	
	/**
	 * @return the $aktuelleplatzierung2
	 */
	public function getAktuelleplatzierung2()
	{
	    return $this->aktuelleplatzierung2;
	}
	
	/**
	 * @return the $vorherigeplatzierung2
	 */
	public function getVorherigeplatzierung2()
	{
	    return $this->vorherigeplatzierung2;
	}

	/**
	 * @param field_type $tippspieluserID
	 */
	public function setTippspieluserID($tippspieluserID) {
		$this->tippspieluserID = $tippspieluserID;
	}

	/**
	 * @param field_type $username
	 */
	public function setUsername($username) {
		$this->username = $username;
	}

	/**
	 * @param field_type $user_email
	 */
	public function setUser_email($user_email) {
		$this->user_email = $user_email;
	}

	/**
	 * @param field_type $user_password
	 */
	public function setUser_password($user_password) {
		$this->user_password = $user_password;
	}

	/**
	 * @param field_type $user_lastvisit
	 */
	public function setUser_lastvisit($user_lastvisit) {
		$this->user_lastvisit = $user_lastvisit;
	}

	/**
	 * @param field_type $user_regdate
	 */
	public function setUser_regdate($user_regdate) {
		$this->user_regdate = $user_regdate;
	}

	/**
	 * @param field_type $name
	 */
	public function setName($name) {
		$this->name = $name;
	}

	/**
	 * @param field_type $vorname
	 */
	public function setVorname($vorname) {
		$this->vorname = $vorname;
	}

	/**
	 * @param field_type $ort
	 */
	public function setOrt($ort) {
		$this->ort = $ort;
	}

	/**
	 * @param field_type $lieblingsverein
	 */
	public function setLieblingsverein($lieblingsverein) {
		$this->lieblingsverein = $lieblingsverein;
	}

	/**
	 * @param field_type $bemerkungen
	 */
	public function setBemerkungen($bemerkungen) {
		$this->bemerkungen = $bemerkungen;
	}

	/**
	 * @param field_type $aktiv
	 */
	public function setAktiv($aktiv) {
		$this->aktiv = $aktiv;
	}

	/**
	 * @param field_type $liga
	 */
	public function setLiga($liga) {
		$this->liga = $liga;
	}

	/**
	 * @param field_type $letzteliga
	 */
	public function setLetzteliga($letzteliga) {
		$this->letzteliga = $letzteliga;
	}

	/**
	 * @param field_type $aktuelleplatzierung
	 */
	public function setAktuelleplatzierung($aktuelleplatzierung) {
		$this->aktuelleplatzierung = $aktuelleplatzierung;
	}

	/**
	 * @param field_type $vorherigeplatzierung
	 */
	public function setVorherigeplatzierung($vorherigeplatzierung) {
		$this->vorherigeplatzierung = $vorherigeplatzierung;
	}

	/**
	 * @param field_type $letzteplatzierung
	 */
	public function setLetzteplatzierung($letzteplatzierung) {
		$this->letzteplatzierung = $letzteplatzierung;
	}

	/**
	 * @param field_type $zufall
	 */
	public function setZufall($zufall) {
		$this->zufall = $zufall;
	}

	/**
	 * @param field_type $status
	 */
	public function setStatus($status) {
		$this->status = $status;
	}

	/**
	 * @param field_type $dfbteilnahme
	 */
	public function setDfbteilnahme($dfbteilnahme) {
		$this->dfbteilnahme = $dfbteilnahme;
	}

	/**
	 * @param field_type $dfbrunde
	 */
	public function setDfbrunde($dfbrunde) {
		$this->dfbrunde = $dfbrunde;
	}

	/**
	 * @param field_type $clteilnahme
	 */
	public function setClteilnahme($clteilnahme) {
		$this->clteilnahme = $clteilnahme;
	}

	/**
	 * @param field_type $clrunde
	 */
	public function setClrunde($clrunde) {
		$this->clrunde = $clrunde;
	}

	/**
	 * @param field_type $elteilnahme
	 */
	public function setElteilnahme($elteilnahme) {
		$this->elteilnahme = $elteilnahme;
	}

	/**
	 * @param field_type $elrunde
	 */
	public function setElrunde($elrunde) {
		$this->elrunde = $elrunde;
	}

	/**
	 * @param field_type $meistertitel1
	 */
	public function setMeistertitel1($meistertitel1) {
		$this->meistertitel1 = $meistertitel1;
	}

	/**
	 * @param field_type $meistertitel2
	 */
	public function setMeistertitel2($meistertitel2) {
		$this->meistertitel2 = $meistertitel2;
	}

	/**
	 * @param field_type $meistertitel3
	 */
	public function setMeistertitel3($meistertitel3) {
		$this->meistertitel3 = $meistertitel3;
	}

	/**
	 * @param field_type $pokalsiege
	 */
	public function setPokalsiege($pokalsiege) {
		$this->pokalsiege = $pokalsiege;
	}

	/**
	 * @param field_type $clsiege
	 */
	public function setClsiege($clsiege) {
		$this->clsiege = $clsiege;
	}

	/**
	 * @param field_type $elsiege
	 */
	public function setElsiege($elsiege) {
		$this->elsiege = $elsiege;
	}

	/**
	 * @param field_type $einzelsieger
	 */
	public function setEinzelsieger($einzelsieger) {
		$this->einzelsieger = $einzelsieger;
	}

	/**
	 * @param field_type $punkterekorde
	 */
	public function setPunkterekorde($punkterekorde) {
		$this->punkterekorde = $punkterekorde;
	}

	/**
	 * @param field_type $machtweiter
	 */
	public function setMachtweiter($machtweiter) {
		$this->machtweiter = $machtweiter;
	}

	/**
	 * @param number $aktuelleplatzierung2
	 */
	public function setAktuelleplatzierung2($aktuelleplatzierung2)
	{
	    $this->aktuelleplatzierung2 = $aktuelleplatzierung2;
	}
	
	/**
	 * @param number $vorherigeplatzierung2
	 */
	public function setVorherigeplatzierung2($vorherigeplatzierung2)
	{
	    $this->vorherigeplatzierung2 = $vorherigeplatzierung2;
	}
}

?>