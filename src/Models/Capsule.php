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
		if (empty($value)) throw new Exception('Le titre ne peut pas être vide');
		if (strlen($value) < 3 && strlen($value) > 100) throw new Exception('Le titre doit contenir entre 3 et 100 caractères');
		if (!preg_match('/^[a-zA-Z0-9]+$/', $value)) throw new Exception('Le titre ne peut contenir que des nombres et des lettres');

		$this->titre = htmlspecialchars($value);
	}

	public function getMessage()
	{
		return $this->message;
	}

	public function setMessage($value)
	{
		if (empty($value)) throw new Exception('Le message ne peut pas être vide');
		if (strlen($value) < 10) throw new Exception('Le message doit contenir au moins 10 caractères');
		if (!preg_match('/^[a-zA-Z0-9]+$/', $value)) throw new Exception('Le message ne peut contenir que des nombres et des lettres');

		$this->message = htmlspecialchars($value);
	}
	
	public function getAuteur()
	{
		return $this->auteur;
	}

	public function setAuteur($value)
	{
		if (empty($value)) throw new Exception("L'auteur ne peut pas être vide");
		if (strlen($value) < 3 && strlen($value) > 50) throw new Exception("L'auteur doit contenir entre 3 et 50 caractères");
		if (!preg_match('/^[a-zA-Z]+$/', $value)) throw new Exception("L'auteur ne peut contenir que des lettres");

		$this->auteur = htmlspecialchars($value);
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

		$this->date_ouverture = htmlspecialchars($value);
	}

	public function getDestinataire()
	{
		return $this->destinataire;
	}

	public function setDestinataire($value)
	{
		if (empty($value)) throw new Exception("Le destinataire ne peut pas être vide");
		if (strlen($value) < 3 && strlen($value) > 50) throw new Exception("Le destinataire doit contenir entre 3 et 50 caractères");
		if (!preg_match('/^[a-zA-Z]+$/', $value)) throw new Exception("Le destinataire ne peut contenir que des lettres");

		$this->destinataire = htmlspecialchars($value);
	}
	
	public function getIdTheme()
	{
		return $this->id_theme;
	}

	public function setIdTheme($value)
	{
		if (empty($value)) throw new Exception("Le thème ne peut pas être vide");
		if ($value <= 0) throw new Exception("Le thème n'existe pas");

		$this->id_theme = htmlspecialchars($value);
	}

	
	public function getAll()
  {
    $queryExecute = $this->db->prepare("SELECT * FROM `capsule`");

    $queryExecute->execute();
    return $queryExecute->fetchAll(PDO::FETCH_OBJ);
  }
}
