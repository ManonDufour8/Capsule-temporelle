<!DOCTYPE html>
<html lang="fr">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="/assets/css/style.css">
	<?php if (!empty($css)) { ?>
		<link rel="stylesheet" href="/assets/css/pages/<?= $css ?>.css">
	<?php } ?>
	<title>La Capsule temporelle<?= isset($title) ? " - " . $title : "" ?></title>
</head>

<body>
   	<?php render("header", true, []); ?>
	<main class="site-main">
		<?= $content ?>
	</main>
	<?php render("footer", true, []); ?>
</body>

</html>
