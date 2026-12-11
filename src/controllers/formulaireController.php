<?php

$capsule = new Models\Capsule();
$themeModel = new Models\Theme();

$themes = $themeModel->getAll();
$error = [];

if (!empty($_POST)) {
	try {
		$capsule->setTitre($_POST['titre'] ?? '');
	} catch (\Exception $e) {
		$error['titre'] = $e->getMessage();
	}

	try {
		$capsule->setMessage($_POST['message'] ?? '');
	} catch (\Exception $e) {
		$error['message'] = $e->getMessage();
	}

	try {
		$capsule->setAuteur($_POST['auteur'] ?? '');
	} catch (\Exception $e) {
		$error['auteur'] = $e->getMessage();
	}

	try {
		$capsule->setDateOuverture($_POST['date_ouverture'] ?? '');
	} catch (\Exception $e) {
		$error['date_ouverture'] = $e->getMessage();
	}

	try {
		$capsule->setDestinataire($_POST['destinataire'] ?? '');
	} catch (\Exception $e) {
		$error['destinataire'] = $e->getMessage();
	}

	try {
		$capsule->setIdTheme(($_POST['id_theme'] ?? 0));
	} catch (\Exception $e) {
		$error['id_theme'] = $e->getMessage();
	}

	if (empty($error)) {
		if ($capsule->createCapsule()) {
			redirectTo('/mur');
		} else {
			$error['global'] = "Échec de l'ajout de la capsule.";
		}
	}
}

render('formulaire', false, [
	'themes' => $themes,
	'error' => $error,
]);
