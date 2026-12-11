<?php

namespace Models;

use Exception;
use PDO;

class Capsule extends Database
{
	private int $id_capsule;
	private string $titre;
	private string $message;
	private string $auteur;
	private string $date_creation;
	private string $date_ouverture;
	private string $destinataire;
	private int $id_theme;

	public function getIdCapsule()
	{
		return $this->id_capsule;
	}

	public function getTitre()
	{
		return $this->titre;
	}

	public function setTitre($value)
	{
		$value = trim($value);
		if (empty($value)) throw new Exception('Le titre ne peut pas être vide');
		if (strlen($value) < 3 || strlen($value) > 100) throw new Exception('Le titre doit contenir entre 3 et 100 caractères');

		$this->titre = $value;
	}

	public function getMessage()
	{
		return $this->message;
	}

	public function setMessage($value)
	{
		$value = trim($value);
		if (empty($value)) throw new Exception('Le message ne peut pas être vide');
		if (strlen($value) < 10) throw new Exception('Le message doit contenir au moins 10 caractères');

		$this->message = $value;
	}

	public function getAuteur()
	{
		return $this->auteur;
	}

	public function setAuteur($value)
	{
		$value = trim($value);
		if (empty($value)) throw new Exception("L'auteur ne peut pas être vide");
		if (strlen($value) < 3 || strlen($value) > 50) throw new Exception("L'auteur doit contenir entre 3 et 50 caractères");

		$this->auteur = $value;
	}

	public function getDateCreation()
	{
		return $this->date_creation;
	}

	public function getDateOuverture()
	{
		return $this->date_ouverture;
	}

	public function setDateOuverture($value)
	{
		if (empty($value)) throw new Exception("La date d'ouverture ne peut pas être vide");
		if ($value < date('Y-m-d')) throw new Exception("La date d'ouverture ne peut pas être dans le passé");

		$this->date_ouverture = $value;
	}

	public function getDestinataire()
	{
		return $this->destinataire;
	}

	public function setDestinataire($value)
	{
		$value = trim($value);
		if (empty($value)) throw new Exception("Le destinataire ne peut pas être vide");
		if (strlen($value) < 3 || strlen($value) > 50) throw new Exception("Le destinataire doit contenir entre 3 et 50 caractères");

		$this->destinataire = $value;
	}

	public function getIdTheme()
	{
		return $this->id_theme;
	}

	public function setIdTheme($value)
	{
		if (empty($value)) throw new Exception("Le thème ne peut pas être vide");
		if ($value <= 0) throw new Exception("Le thème n'existe pas");

		$this->id_theme = (int) $value;
	}

	public function getAll($destinataire = '')
	{
		$sql = "SELECT capsule.*, theme.nom_theme
				FROM `capsule`
				INNER JOIN `theme` ON capsule.id_theme = theme.id_theme
				WHERE capsule.destinataire LIKE :destinataire
				ORDER BY capsule.date_creation DESC";

		$queryExecute = $this->db->prepare($sql);
		$queryExecute->bindValue(':destinataire', '%' . $destinataire . '%', PDO::PARAM_STR);
		$queryExecute->execute();

		return $queryExecute->fetchAll(PDO::FETCH_OBJ);
	}

	public function getById($id)
	{
		$queryExecute = $this->db->prepare("SELECT capsule.*, theme.nom_theme FROM `capsule` INNER JOIN `theme` ON capsule.id_theme = theme.id_theme WHERE capsule.id_capsule = :id_capsule");
		$queryExecute->bindValue(':id_capsule', $id, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetch(PDO::FETCH_OBJ);
	}

	public function createCapsule()
	{
		$queryExecute = $this->db->prepare("INSERT INTO `capsule` (`titre`, `message`, `auteur`, `date_creation`, `date_ouverture`, `destinataire`, `id_theme`) VALUES (:titre, :message, :auteur, NOW(), :date_ouverture, :destinataire, :id_theme)");

		$queryExecute->bindValue(":titre", $this->titre, PDO::PARAM_STR);
		$queryExecute->bindValue(":message", $this->message, PDO::PARAM_STR);
		$queryExecute->bindValue(":auteur", $this->auteur, PDO::PARAM_STR);
		$queryExecute->bindValue(":date_ouverture", $this->date_ouverture, PDO::PARAM_STR);
		$queryExecute->bindValue(":destinataire", $this->destinataire, PDO::PARAM_STR);
		$queryExecute->bindValue(":id_theme", $this->id_theme, PDO::PARAM_INT);

		return $queryExecute->execute();
	}
}
