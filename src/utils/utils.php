<?php
function redirectTo($path)
{
	header('Location: ' . $path);
	exit;
}

function render($path, $template = false, $data = [])
{
	extract($data);
	if ($template) {
		require "templates/$path.php";
	} else {
		require "views/$path.php";
	}
}

function estOuverte($dateOuverture)
{
	return date('Y-m-d', strtotime($dateOuverture)) <= date('Y-m-d');
}

function tempsRestant($dateOuverture)
{
	$diff = strtotime($dateOuverture) - strtotime(date('Y-m-d'));
	$jours = round($diff / 86400);

	if ($jours > 1) {
		return "dans $jours jours";
	} else {
		return "demain";
	}
}
