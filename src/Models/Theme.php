<?php

namespace Models;

use Exception;
use PDO;

class Theme extends Database
{
	private int $id_theme;
	private string $nom_theme;

	public function getNomTheme()
	{
		return $this->nom_theme;
	}

	public function setNomTheme($value)
	{
		$value = trim($value);
		if (empty($value)) throw new Exception('Le nom du thème ne peut pas être vide');
		if (strlen($value) < 3 || strlen($value) > 30) throw new Exception('Le nom du thème doit contenir entre 3 et 30 caractères');

		$this->nom_theme = $value;
	}

	public function getIdTheme()
	{
		return $this->id_theme;
	}

	public function setIdTheme($value)
	{
		if (empty($value)) throw new Exception("Le thème ne peut pas être vide");
		if ($value <= 0) throw new Exception("Le thème n'existe pas");

		$this->id_theme = $value;
	}


	public function getAll()
	{
		$queryExecute = $this->db->prepare("SELECT * FROM `theme`");
		$queryExecute->execute();
		return $queryExecute->fetchAll(PDO::FETCH_OBJ);
	}

	public function getById($id)
	{
		$queryExecute = $this->db->prepare("SELECT * FROM `theme` WHERE `id_theme` = :id_theme");
		$queryExecute->bindValue(':id_theme', $id, PDO::PARAM_INT);
		$queryExecute->execute();
		return $queryExecute->fetch(PDO::FETCH_OBJ);
	}
}
