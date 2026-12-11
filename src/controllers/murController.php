<?php

$capsuleModel = new Models\Capsule();

$etat = '';
if (!empty($_GET['etat'])) {
	$etat = $_GET['etat'];
}

$destinataire = '';
if (!empty($_GET['destinataire'])) {
	$destinataire = trim($_GET['destinataire']);
}

$capsules = $capsuleModel->getAll($etat, $destinataire);

render('mur', false, [
	'capsules' => $capsules,
	'etat' => $etat,
	'destinataire' => $destinataire,
]);
