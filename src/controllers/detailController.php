<?php

$capsuleModel = new Models\Capsule();
$capsule = null;

if (!empty($_GET['id'])) {
	$id = (int) $_GET['id'];
	if ($id > 0) {
		$capsule = $capsuleModel->getById($id);
	}
}

if (!$capsule) {
  redirectTo('/404');
	$capsule = null;
}

render('detail', false, [
	'capsule' => $capsule,
]);
