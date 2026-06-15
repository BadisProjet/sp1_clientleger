<?php
class Modele {
	private $unPdo ; 
	//connexion via la classe PDO : PHP DATA Object 

	public function __construct(){
		$config = require(__DIR__ . '/../config.php');
		$bdd = $config['bdd'];
		$derniereErreur = null;

		// On essaie chaque profil de connexion jusqu'à ce qu'un fonctionne.
		// Le site est ainsi portable d'un poste à l'autre sans modification.
		foreach ($config['profils'] as $profil) {
			$port = isset($profil['port']) ? (int)$profil['port'] : 3306;
			$dsn = "mysql:host=" . $profil['host'] . ";port=" . $port . ";dbname=" . $bdd . ";charset=utf8mb4";
			try {
				$this->unPdo = new PDO($dsn, $profil['user'], $profil['mdp'], array(
					PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
					PDO::ATTR_TIMEOUT => 3,
				));
				return;
			}
			catch (PDOException $exp) {
				$derniereErreur = $exp;
			}
		}

		$message = $derniereErreur ? $derniereErreur->getMessage() : 'aucun profil de connexion disponible';
		die("Erreur critique de connexion à la BDD : " . $message
			. "<br>Vérifiez que MySQL est démarré et que la base « " . $bdd . " » a bien été importée (sql/totoecole.sql).");
	}

	private function hasherMdp(string $mdp): string {
		return hash('sha256', $mdp);
	}

	private const DUREE_CRENEAU_HEURES = 1;

	private function normaliserDateTime(string $valeur): string {
		return str_replace('T', ' ', trim($valeur));
	}

	private function finEffectiveCreneau(string $debut, ?string $fin): string {
		if ($fin !== null && $fin !== '') {
			return $this->normaliserDateTime($fin);
		}
		$ts = strtotime($this->normaliserDateTime($debut));
		return date('Y-m-d H:i:s', $ts + (self::DUREE_CRENEAU_HEURES * 3600));
	}

	/**
	 * @return string|null Message d'erreur ou null si OK
	 */
	public function validerPlanning(array $tab, ?int $excludePlanningId = null): ?string {
		$etat = (string)($tab['etat'] ?? 'en attente');
		if ($etat === 'annule') {
			return null;
		}

		$idcandidat = (int)($tab['idcandidat'] ?? 0);
		$idmoniteur = (int)($tab['idmoniteur'] ?? 0);
		$debut = $this->normaliserDateTime((string)($tab['dateheuredebut'] ?? ''));
		if ($debut === '') {
			return 'La date de début est obligatoire.';
		}
		$finBrute = isset($tab['dateheuref']) && $tab['dateheuref'] !== ''
			? $this->normaliserDateTime((string)$tab['dateheuref']) : null;
		$fin = $this->finEffectiveCreneau($debut, $finBrute);

		if (strtotime($fin) <= strtotime($debut)) {
			return 'La date de fin doit être postérieure à la date de début.';
		}

		$errExam = $this->verifierCoursContreExamensCandidat($idcandidat, $debut, $fin);
		if ($errExam !== null) {
			return $errExam;
		}

		return $this->verifierDisponibiliteMoniteur($idmoniteur, $debut, $fin, $excludePlanningId, null);
	}

	/**
	 * @return string|null Message d'erreur ou null si OK
	 */
	public function validerExamen(array $tab, ?int $excludeExamenId = null): ?string {
		$idcandidat = (int)($tab['idcandidat'] ?? 0);
		$idmoniteur = (int)($tab['idmoniteur'] ?? 0);
		$debut = $this->normaliserDateTime((string)($tab['date_et_heure_examen'] ?? ''));
		if ($debut === '') {
			return 'La date et l\'heure de l\'examen sont obligatoires.';
		}
		if ($idmoniteur <= 0) {
			return 'Veuillez sélectionner un moniteur pour l\'examen.';
		}
		if ($idcandidat <= 0) {
			return 'Veuillez sélectionner un élève.';
		}

		$fin = $this->finEffectiveCreneau($debut, null);

		$errMon = $this->verifierDisponibiliteMoniteur($idmoniteur, $debut, $fin, null, $excludeExamenId);
		if ($errMon !== null) {
			return $errMon;
		}

		$requete = "SELECT 1 FROM plannings p
			WHERE p.idcandidat = :idcandidat
			  AND (p.etat IS NULL OR p.etat <> 'annule')
			  AND :debut < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL " . self::DUREE_CRENEAU_HEURES . " HOUR))
			  AND :fin > p.dateheuredebut
			LIMIT 1";
		$exec = $this->unPdo->prepare($requete);
		$exec->execute(array(':idcandidat' => $idcandidat, ':debut' => $debut, ':fin' => $fin));
		if ($exec->fetch()) {
			return 'Un cours est déjà planifié pour cet élève à ce créneau.';
		}

		return null;
	}

	private function verifierCoursContreExamensCandidat(int $idcandidat, string $debut, string $fin): ?string {
		if ($idcandidat <= 0) {
			return null;
		}
		$requete = "SELECT COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)) AS dt_examen
			FROM passage_examen pe
			INNER JOIN examen e ON e.idexamen = pe.idexamen
			WHERE pe.idcandidat = :idcandidat
			  AND (
			    (:debut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL " . self::DUREE_CRENEAU_HEURES . " HOUR)
			     AND :fin > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
			    OR (COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)) <= NOW()
			        AND :debut >= COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)))
			  )
			LIMIT 1";
		$exec = $this->unPdo->prepare($requete);
		$exec->execute(array(':idcandidat' => $idcandidat, ':debut' => $debut, ':fin' => $fin));
		if ($exec->fetch()) {
			return 'Impossible : cet élève a un examen à ce créneau ou a déjà passé son examen (aucun cours après).';
		}
		return null;
	}

	private function verifierDisponibiliteMoniteur(
		int $idmoniteur,
		string $debut,
		string $fin,
		?int $excludePlanningId,
		?int $excludeExamenId
	): ?string {
		if ($idmoniteur <= 0) {
			return 'Veuillez sélectionner un moniteur.';
		}

		$sqlPlanning = "SELECT 1 FROM plannings p
			WHERE p.idmoniteur = :idmoniteur
			  AND (p.etat IS NULL OR p.etat <> 'annule')
			  AND (:exclude_p IS NULL OR p.idplanning <> :exclude_p)
			  AND :debut < COALESCE(p.dateheuref, DATE_ADD(p.dateheuredebut, INTERVAL " . self::DUREE_CRENEAU_HEURES . " HOUR))
			  AND :fin > p.dateheuredebut
			LIMIT 1";
		$exec = $this->unPdo->prepare($sqlPlanning);
		$exec->execute(array(
			':idmoniteur' => $idmoniteur,
			':exclude_p' => $excludePlanningId,
			':debut' => $debut,
			':fin' => $fin,
		));
		if ($exec->fetch()) {
			return 'Le moniteur n\'est pas disponible : un cours est déjà planifié sur ce créneau.';
		}

		$sqlExamen = "SELECT 1 FROM passage_examen pe
			INNER JOIN examen e ON e.idexamen = pe.idexamen
			WHERE pe.idmoniteur = :idmoniteur
			  AND (:exclude_e IS NULL OR pe.idexamen <> :exclude_e)
			  AND :debut < DATE_ADD(COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME)), INTERVAL " . self::DUREE_CRENEAU_HEURES . " HOUR)
			  AND :fin > COALESCE(pe.date_et_heure_examen, CAST(e.date_et_heure_examen AS DATETIME))
			LIMIT 1";
		$execEx = $this->unPdo->prepare($sqlExamen);
		$execEx->execute(array(
			':idmoniteur' => $idmoniteur,
			':exclude_e' => $excludeExamenId,
			':debut' => $debut,
			':fin' => $fin,
		));
		if ($execEx->fetch()) {
			return 'Le moniteur n\'est pas disponible : un examen est déjà planifié sur ce créneau.';
		}

		return null;
	}

	private function mdpPourEnregistrement($mdp): string {
		$mdp = (string)($mdp ?? '');
		if ($mdp === '') {
			return '';
		}
		if (preg_match('/^[a-fA-F0-9]{64}$/', $mdp)) {
			return strtolower($mdp);
		}
		return $this->hasherMdp($mdp);
	}

	/**************** Gestion des candidats ************/

	public function insertCandidat($tab) {
		$requete = "INSERT INTO candidat (nom, prenom, age, email, mdp, type_user, numero_telephone) 
			VALUES (:nom, :prenom, :age, :email, :mdp, 'CANDIDAT', :tel);";
		$donnees = array(
			':nom' => $tab['nom'],
			':prenom' => $tab['prenom'],
			':age' => $tab['age'],
			':email' => $tab['email'],
			':mdp' => $this->mdpPourEnregistrement($tab['mdp'] ?? ''),
			':tel' => $tab['telephone']
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectAllCandidats($filtre = "") {
		if ($filtre == "") {
			$requete = "SELECT * FROM candidat;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = "SELECT * FROM candidat WHERE nom LIKE :filtre OR prenom LIKE :filtre OR CAST(age AS CHAR) LIKE :filtre OR email LIKE :filtre OR numero_telephone LIKE :filtre;";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteCandidat($idCandidat) {
		$requete = "DELETE FROM candidat WHERE idcandidat = :idcandidat;";
		$donnees = array(":idcandidat" => $idCandidat);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateCandidat($tab) {
		$newMdp = trim((string)($tab['mdp'] ?? ''));
		if ($newMdp === '') {
			$requete = "UPDATE candidat SET nom = :nom, prenom = :prenom, age = :age, email = :email, numero_telephone = :tel WHERE idcandidat = :idcandidat;";
			$donnees = array(
				':idcandidat' => $tab['idcandidat'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':age' => $tab['age'],
				':email' => $tab['email'],
				':tel' => $tab['telephone']
			);
		} else {
			$requete = "UPDATE candidat SET nom = :nom, prenom = :prenom, age = :age, email = :email, mdp = :mdp, numero_telephone = :tel WHERE idcandidat = :idcandidat;";
			$donnees = array(
				':idcandidat' => $tab['idcandidat'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':age' => $tab['age'],
				':email' => $tab['email'],
				':mdp' => $this->mdpPourEnregistrement($newMdp),
				':tel' => $tab['telephone']
			);
		}
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectWhereCandidat($idCandidat) {
		$requete = "SELECT * FROM candidat WHERE idcandidat = :idcandidat;";
		$donnees = array(":idcandidat" => $idCandidat);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des moniteurs ************/

	public function insertMoniteur($tab) {
		$requete = "INSERT INTO moniteur (nom, prenom, email, mdp, numero_telephone, type_user, idresponsable) 
					VALUES (:nom, :prenom, :email, :mdp, :numero_telephone, :type_user, :idresponsable);";
		$donnees = array(
			':nom' => $tab['nom'],
			':prenom' => $tab['prenom'],
			':email' => $tab['email'],
			':mdp' => $this->mdpPourEnregistrement($tab['mdp'] ?? ''),
			':numero_telephone' => $tab['numero_telephone'],
			':type_user' => "MONITEUR", 
			':idresponsable' => $tab['idresponsable']
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectAllMoniteurs($filtre = "") {
		if ($filtre == "") {
			$requete = "SELECT * FROM moniteur;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = "SELECT * FROM moniteur 
                        WHERE nom LIKE :filtre OR prenom LIKE :filtre OR email LIKE :filtre OR numero_telephone LIKE :filtre;";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteMoniteur($idMoniteur) {
		$requete = "DELETE FROM moniteur WHERE idmoniteur = :idmoniteur;";
		$donnees = array(":idmoniteur" => $idMoniteur);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateMoniteur($tab) {
		$newMdp = trim((string)($tab['mdp'] ?? ''));
		if ($newMdp === '') {
			$requete = "UPDATE moniteur 
					SET nom = :nom, prenom = :prenom, email = :email, 
						numero_telephone = :numero_telephone, idresponsable = :idresponsable 
					WHERE idmoniteur = :idmoniteur;";
			$donnees = array(
				':idmoniteur' => $tab['idmoniteur'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':email' => $tab['email'],
				':numero_telephone' => $tab['numero_telephone'],
				':idresponsable' => $tab['idresponsable']
			);
		} else {
			$requete = "UPDATE moniteur 
					SET nom = :nom, prenom = :prenom, email = :email, mdp = :mdp, 
						numero_telephone = :numero_telephone, idresponsable = :idresponsable 
					WHERE idmoniteur = :idmoniteur;";
			$donnees = array(
				':idmoniteur' => $tab['idmoniteur'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':email' => $tab['email'],
				':mdp' => $this->mdpPourEnregistrement($newMdp),
				':numero_telephone' => $tab['numero_telephone'],
				':idresponsable' => $tab['idresponsable']
			);
		}
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectWhereMoniteur($idMoniteur) {
		$requete = "SELECT * FROM moniteur WHERE idmoniteur = :idmoniteur;";
		$donnees = array(":idmoniteur" => $idMoniteur);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des véhicules ************/

	public function insertVehicule($tab) {
		$requete = "INSERT INTO vehicule (marque, modele, immatriculation) VALUES (:marque, :modele, :immatriculation);";
		$donnees = array(
			':marque' => $tab['marque'],
			':modele' => $tab['modele'],
			':immatriculation' => $tab['immatriculation']
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectAllVehicules($filtre = "") {
		if ($filtre == "") {
			$requete = "SELECT * FROM vehicule;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = "SELECT * FROM vehicule WHERE marque LIKE :filtre OR modele LIKE :filtre OR immatriculation LIKE :filtre;";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteVehicule($idVehicule) {
		$requete = "DELETE FROM vehicule WHERE idvehicule = :idvehicule;";
		$donnees = array(":idvehicule" => $idVehicule);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateVehicule($tab) {
		$requete = "UPDATE vehicule SET marque = :marque, modele = :modele, immatriculation = :immatriculation WHERE idvehicule = :idvehicule;";
		$donnees = array(
			':idvehicule' => $tab['idvehicule'],
			':marque' => $tab['marque'],
			':modele' => $tab['modele'],
			':immatriculation' => $tab['immatriculation']
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectWhereVehicule($idVehicule) {
		$requete = "SELECT * FROM vehicule WHERE idvehicule = :idvehicule;";
		$donnees = array(":idvehicule" => $idVehicule);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des leçons ************/

	public function insertLecon($tab) {
		$requete = "INSERT INTO lecon (type_de_lecon, description, titre) VALUES (:type_lecon, :description, :titre);";
		$donnees = array(
			':type_lecon' => trim((string)($tab['type_lecon'] ?? '')),
			':description' => trim((string)($tab['description'] ?? '')),
			':titre' => trim((string)($tab['titre'] ?? ''))
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectAllLecons($filtre = "") {
		if ($filtre == "") {
			$requete = "SELECT * FROM lecon;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = "SELECT * FROM lecon WHERE type_de_lecon LIKE :filtre OR description LIKE :filtre OR titre LIKE :filtre;";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteLecon($idLecon) {
		$requete = "DELETE FROM lecon WHERE idlecon = :idlecon;";
		$donnees = array(":idlecon" => $idLecon);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateLecon($tab) {
		$requete = "UPDATE lecon SET type_de_lecon = :type_lecon, description = :description, titre = :titre WHERE idlecon = :idlecon;";
		$donnees = array(
			':idlecon' => $tab['idlecon'],
			':type_lecon' => trim((string)($tab['type_lecon'] ?? '')),
			':description' => trim((string)($tab['description'] ?? '')),
			':titre' => trim((string)($tab['titre'] ?? ''))
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectWhereLecon($idLecon) {
		$requete = "SELECT * FROM lecon WHERE idlecon = :idlecon;";
		$donnees = array(":idlecon" => $idLecon);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des examens ************/

	public function insertExamen($tab) {
		$erreur = $this->validerExamen($tab);
		if ($erreur !== null) {
			return $erreur;
		}

		$dt = $this->normaliserDateTime((string)($tab['date_et_heure_examen'] ?? ''));
		$requete = "INSERT INTO examen (date_et_heure_examen, vehicule, type_de_permis) 
                    VALUES (:date_et_heure_examen, :vehicule, :type_de_permis);";
		$donnees = array(
			':date_et_heure_examen' => $dt,
			':vehicule' => trim((string)($tab['idvehicule'] ?? '')),
			':type_de_permis' => trim((string)($tab['type_de_permis'] ?? ''))
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);

		$idcandidat = (int)($tab['idcandidat'] ?? 0);
		$idmoniteur = (int)($tab['idmoniteur'] ?? 0);
		if ($idcandidat > 0) {
			$idExamen = (int)$this->unPdo->lastInsertId();
			$requetePassage = "INSERT INTO passage_examen (idexamen, idcandidat, idmoniteur, date_et_heure_examen)
                VALUES (:idexamen, :idcandidat, :idmoniteur, :date_et_heure_examen)";
			$donneesPassage = array(
				':idexamen' => $idExamen,
				':idcandidat' => $idcandidat,
				':idmoniteur' => $idmoniteur,
				':date_et_heure_examen' => $dt
			);
			$execPassage = $this->unPdo->prepare($requetePassage);
			$execPassage->execute($donneesPassage);
		}
		return null;
	}

	public function selectAllExamens($filtre = "") {
		$baseSql = "SELECT e.*, pe.idcandidat, c.nom AS candidat_nom, c.prenom AS candidat_prenom
                    FROM examen e
                    LEFT JOIN passage_examen pe ON pe.idexamen = e.idexamen
                    LEFT JOIN candidat c ON c.idcandidat = pe.idcandidat";
		if ($filtre == "") {
			$requete = $baseSql . " ORDER BY e.date_et_heure_examen DESC";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = $baseSql . " WHERE e.date_et_heure_examen LIKE :filtre OR e.vehicule LIKE :filtre OR e.type_de_permis LIKE :filtre OR c.nom LIKE :filtre OR c.prenom LIKE :filtre ORDER BY e.date_et_heure_examen DESC";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteExamen($idexamen) {
		$donnees = array(":idexamen" => $idexamen);
		$requetePassage = "DELETE FROM passage_examen WHERE idexamen = :idexamen";
		$execPassage = $this->unPdo->prepare($requetePassage);
		$execPassage->execute($donnees);

		$requete = "DELETE FROM examen WHERE idexamen = :idexamen;";
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateExamen($tab) {
		$idexamen = (int)($tab['idexamen'] ?? 0);
		$erreur = $this->validerExamen($tab, $idexamen);
		if ($erreur !== null) {
			return $erreur;
		}

		$requete = "UPDATE examen 
                    SET date_et_heure_examen = :date_et_heure_examen, vehicule = :vehicule, type_de_permis = :type_de_permis 
                    WHERE idexamen = :idexamen;";
		$dt = $this->normaliserDateTime((string)($tab['date_et_heure_examen'] ?? ''));
		$donnees = array(
			':idexamen' => $idexamen,
			':date_et_heure_examen' => $dt,
			':vehicule' => trim((string)($tab['idvehicule'] ?? ($tab['vehicule'] ?? ''))),
			':type_de_permis' => trim((string)($tab['type_de_permis'] ?? ''))
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);

		$idcandidat = (int)($tab['idcandidat'] ?? 0);
		$idmoniteur = (int)($tab['idmoniteur'] ?? 0);
		$delPassage = $this->unPdo->prepare("DELETE FROM passage_examen WHERE idexamen = :idexamen");
		$delPassage->execute(array(':idexamen' => $idexamen));
		if ($idcandidat > 0) {
			$insertPassage = $this->unPdo->prepare("INSERT INTO passage_examen (idexamen, idcandidat, idmoniteur, date_et_heure_examen)
                VALUES (:idexamen, :idcandidat, :idmoniteur, :date_et_heure_examen)");
			$insertPassage->execute(array(
				':idexamen' => $idexamen,
				':idcandidat' => $idcandidat,
				':idmoniteur' => $idmoniteur,
				':date_et_heure_examen' => $dt
			));
		}
		return null;
	}

	public function selectWhereExamen($idexamen) {
		$requete = "SELECT e.*, pe.idcandidat, pe.idmoniteur FROM examen e
            LEFT JOIN passage_examen pe ON pe.idexamen = e.idexamen WHERE e.idexamen = :idexamen LIMIT 1";
		$donnees = array(":idexamen" => $idexamen);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des plannings ************/

	public function insertPlanning($tab) {
		$erreur = $this->validerPlanning($tab);
		if ($erreur !== null) {
			return $erreur;
		}

		$idlecon = isset($tab['idlecon']) ? (int)$tab['idlecon'] : null;
		$idcandidat = isset($tab['idcandidat']) ? (int)$tab['idcandidat'] : null;
		$dateheuredebut = $this->normaliserDateTime((string)($tab['dateheuredebut'] ?? ''));
		$idmoniteur = isset($tab['idmoniteur']) ? (int)$tab['idmoniteur'] : null;
		$dateheuref = isset($tab['dateheuref']) && $tab['dateheuref'] !== ''
			? $this->normaliserDateTime((string)$tab['dateheuref']) : null;
		$etat = $tab['etat'] ?? 'en attente';

		$requete = "INSERT INTO plannings (idlecon, idcandidat, dateheuredebut, idmoniteur, dateheuref, etat) VALUES (:idlecon, :idcandidat, :dateheuredebut, :idmoniteur, :dateheuref, :etat);";
		$donnees = array(
			':idlecon' => $idlecon,
			':idcandidat' => $idcandidat,
			':dateheuredebut' => $dateheuredebut,
			':idmoniteur' => $idmoniteur,
			':dateheuref' => $dateheuref,
			':etat' => $etat
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return null;
	}

	public function selectAllPlannings($filtre = "") {
		$sqlBase = "SELECT p.*, l.titre AS lecon_titre, c.nom AS candidat_nom, c.prenom AS candidat_prenom, m.nom AS moniteur_nom, m.prenom AS moniteur_prenom
                    FROM plannings p
                    LEFT JOIN lecon l ON l.idlecon = p.idlecon
                    LEFT JOIN candidat c ON c.idcandidat = p.idcandidat
                    LEFT JOIN moniteur m ON m.idmoniteur = p.idmoniteur";
		if ($filtre == "") {
			$requete = $sqlBase . " ORDER BY p.dateheuredebut DESC";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = $sqlBase . " WHERE l.titre LIKE :filtre OR c.nom LIKE :filtre OR c.prenom LIKE :filtre OR m.nom LIKE :filtre OR m.prenom LIKE :filtre OR p.dateheuredebut LIKE :filtre OR p.etat LIKE :filtre OR p.dateheuref LIKE :filtre ORDER BY p.dateheuredebut DESC";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectPlanningsByCandidat($idcandidat) {
		$requete = "SELECT p.*, l.titre, l.description, l.type_de_lecon,
                    m.nom AS nom_moniteur, m.prenom AS prenom_moniteur
                    FROM plannings p
                    LEFT JOIN lecon l ON p.idlecon = l.idlecon
                    LEFT JOIN moniteur m ON p.idmoniteur = m.idmoniteur
                    WHERE p.idcandidat = :idcandidat
                      AND p.dateheuredebut >= NOW()
                      AND (p.etat IS NULL OR p.etat <> 'annule')
                    ORDER BY p.dateheuredebut ASC;";
		$donnees = array(':idcandidat' => (int)$idcandidat);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectExamensByCandidat($idcandidat) {
		$requete = "SELECT e.idexamen, e.vehicule, e.type_de_permis,
                    COALESCE(pe.date_et_heure_examen, e.date_et_heure_examen) AS date_examen
                    FROM passage_examen pe
                    INNER JOIN examen e ON e.idexamen = pe.idexamen
                    WHERE pe.idcandidat = :idcandidat
                      AND COALESCE(pe.date_et_heure_examen, e.date_et_heure_examen) >= NOW()
                    ORDER BY date_examen ASC;";
		$donnees = array(':idcandidat' => (int)$idcandidat);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectExamensByMoniteur($idmoniteur) {
		$requete = "SELECT e.idexamen, e.vehicule, e.type_de_permis,
                    COALESCE(pe.date_et_heure_examen, e.date_et_heure_examen) AS date_examen,
                    c.nom AS candidat_nom, c.prenom AS candidat_prenom, pe.idcandidat
                    FROM passage_examen pe
                    INNER JOIN examen e ON e.idexamen = pe.idexamen
                    INNER JOIN candidat c ON c.idcandidat = pe.idcandidat
                    WHERE pe.idmoniteur = :idmoniteur
                      AND COALESCE(pe.date_et_heure_examen, e.date_et_heure_examen) >= NOW()
                    ORDER BY date_examen ASC;";
		$donnees = array(':idmoniteur' => (int)$idmoniteur);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function selectPlanningsByMoniteur($idmoniteur) {
		$requete = "SELECT p.*, l.titre, l.description, l.type_de_lecon,
                    c.nom AS nom_candidat, c.prenom AS prenom_candidat
                    FROM plannings p
                    LEFT JOIN lecon l ON p.idlecon = l.idlecon
                    LEFT JOIN candidat c ON p.idcandidat = c.idcandidat
                    WHERE p.idmoniteur = :idmoniteur
                      AND p.dateheuredebut >= NOW()
                      AND (p.etat IS NULL OR p.etat <> 'annule')
                    ORDER BY p.dateheuredebut ASC;";
		$donnees = array(':idmoniteur' => (int)$idmoniteur);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deletePlanning($idPlanning) {
		$requete = "DELETE FROM plannings WHERE idplanning = :idplanning;";
		$donnees = array(":idplanning" => $idPlanning);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updatePlanning($tab) {
		$idplanning = (int)($tab['idplanning'] ?? 0);
		$erreur = $this->validerPlanning($tab, $idplanning);
		if ($erreur !== null) {
			return $erreur;
		}

		$idlecon = $tab['idlecon'] ?? null;
		$idcandidat = $tab['idcandidat'] ?? null;
		$dateheuredebut = $this->normaliserDateTime((string)($tab['dateheuredebut'] ?? ''));
		$idmoniteur = $tab['idmoniteur'] ?? null;
		$dateheuref = isset($tab['dateheuref']) && $tab['dateheuref'] !== ''
			? $this->normaliserDateTime((string)$tab['dateheuref']) : null;
		$etat = $tab['etat'] ?? 'en attente';

		$requete = "UPDATE plannings SET idlecon = :idlecon, idcandidat = :idcandidat, dateheuredebut = :dateheuredebut, idmoniteur = :idmoniteur, dateheuref = :dateheuref, etat = :etat WHERE idplanning = :idplanning;";
		$donnees = array(
			':idplanning' => $idplanning,
			':idlecon' => $idlecon,
			':idcandidat' => $idcandidat,
			':dateheuredebut' => $dateheuredebut,
			':idmoniteur' => $idmoniteur,
			':dateheuref' => $dateheuref,
			':etat' => $etat
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return null;
	}

	public function selectWherePlanning($idPlanning) {
		$requete = "SELECT * FROM plannings WHERE idplanning = :idplanning;";
		$donnees = array(":idplanning" => $idPlanning);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/**************** Gestion des responsables ************/

	public function insertResponsable($tab) {
		$requete = "INSERT INTO responsable (nom, prenom, email, mdp, type_user, numero_telephone) VALUES (:nom, :prenom, :email, :mdp, 'responsable', :tel);";
		$donnees = array(
			':nom' => $tab['nom'],
			':prenom' => $tab['prenom'],
			':email' => $tab['email'],
			':mdp' => $this->mdpPourEnregistrement($tab['mdp'] ?? ''),
			':tel' => $tab['telephone']
		);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectAllResponsables($filtre = "") {
		if ($filtre == "") {
			$requete = "SELECT * FROM responsable;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute();
		} else {
			$requete = "SELECT * FROM responsable WHERE nom LIKE :filtre OR prenom LIKE :filtre OR email LIKE :filtre OR numero_telephone LIKE :filtre;";
			$donnees = array(":filtre" => "%" . $filtre . "%");
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
		}
		return $exec->fetchAll(PDO::FETCH_ASSOC);
	}

	public function deleteResponsable($idResponsable) {
		$requete = "DELETE FROM responsable WHERE idresponsable = :idresponsable;";
		$donnees = array(":idresponsable" => $idResponsable);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function updateResponsable($tab) {
		$newMdp = trim((string)($tab['mdp'] ?? ''));
		if ($newMdp === '') {
			$requete = "UPDATE responsable SET nom = :nom, prenom = :prenom, email = :email, numero_telephone = :tel WHERE idresponsable = :idresponsable;";
			$donnees = array(
				':idresponsable' => $tab['idresponsable'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':email' => $tab['email'],
				':tel' => $tab['telephone']
			);
		} else {
			$requete = "UPDATE responsable SET nom = :nom, prenom = :prenom, email = :email, mdp = :mdp, numero_telephone = :tel WHERE idresponsable = :idresponsable;";
			$donnees = array(
				':idresponsable' => $tab['idresponsable'],
				':nom' => $tab['nom'],
				':prenom' => $tab['prenom'],
				':email' => $tab['email'],
				':mdp' => $this->mdpPourEnregistrement($newMdp),
				':tel' => $tab['telephone']
			);
		}
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
	}

	public function selectWhereResponsable($idResponsable) {
		$requete = "SELECT * FROM responsable WHERE idresponsable = :idresponsable;";
		$donnees = array(":idresponsable" => $idResponsable);
		$exec = $this->unPdo->prepare($requete);
		$exec->execute($donnees);
		return $exec->fetch(PDO::FETCH_ASSOC);
	}

	/********* Authentification globale ****************/
	public function verifConnexion ($email, $mdp){
		$email = trim((string)$email);
		$mdp = (string)$mdp;
		if ($email === '' || $mdp === '') {
			return false;
		}

		$hashes = array($this->hasherMdp($mdp));
		$sha1Legacy = sha1($mdp);
		if (!in_array($sha1Legacy, $hashes, true)) {
			$hashes[] = $sha1Legacy;
		}

		foreach ($hashes as $mdpHash) {
			$donnees = array(':email' => $email, ':mdp' => $mdpHash);

			$requete = "select u.*, u.role as type_user, r.idresponsable, m.idmoniteur, c.idcandidat 
				from user u 
				left join responsable r on r.email = u.email 
				left join moniteur m on m.email = u.email 
				left join candidat c on c.email = u.email 
				where u.email = :email and u.mdp = :mdp ;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
			$result = $exec->fetch(PDO::FETCH_ASSOC);
			if ($result) {
				return $result;
			}

			$requete = "select *, 'responsable' as type_user from responsable where email = :email and mdp = :mdp ;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
			$result = $exec->fetch(PDO::FETCH_ASSOC);
			if ($result) {
				return $result;
			}

			$requete = "select *, 'MONITEUR' as type_user from moniteur where email = :email and mdp = :mdp ;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
			$result = $exec->fetch(PDO::FETCH_ASSOC);
			if ($result) {
				return $result;
			}

			$requete = "select *, 'CANDIDAT' as type_user from candidat where email = :email and mdp = :mdp ;";
			$exec = $this->unPdo->prepare($requete);
			$exec->execute($donnees);
			$result = $exec->fetch(PDO::FETCH_ASSOC);
			if ($result) {
				return $result;
			}
		}

		return false;
	}
} 
?>