<?php

$capsules = [
	[
		'titre' => 'Nos vacances à Étretat',
		'auteur' => 'Louise',
		'destinataire' => 'Sarah',
		'theme' => 'souvenir',
		'date_creation' => '2026-11-10',
		'date_ouverture' => '2027-07-15',
		'temps_restant' => 'dans 7 mois',
		'ouverte' => false,
		'message' => '',
	],
];
?>

<?php ob_start() ?>

<section class="mur-intro">
	<div class="mur-intro__content">
		<h1 id="mur-title" class="mur-intro__title">Le mur des capsules</h1>
		<p class="mur-intro__subtitle">
			Retrouvez toutes les capsules confiées au temps : certaines gardent encore leur secret, d'autres sont déjà ouvertes.
		</p>
	</div>
	<a href="/formulaire" class="btn-primary">Sceller une capsule</a>
</section>

<section class="mur">
	<div class="mur__grid">

		<?php foreach ($capsules as $capsule) { ?>
			<article class="capsule">
				<header class="capsule__header">
					<span class="capsule__theme"><?= $capsule['theme'] ?></span>
					<?php if ($capsule['ouverte']) { ?>
						<span class="capsule__status--ouverte">Ouverte</span>
					<?php } else { ?>
						<span class="capsule__status--scellee">Scellée</span>
					<?php } ?>
				</header>

				<h2 class="capsule__title"><?= $capsule['titre'] ?></h2>

				<p class="capsule__authors">
					Par <strong><?= $capsule['auteur'] ?></strong> &rarr; Pour <strong><?= $capsule['destinataire'] ?></strong>
				</p>

				<?php if ($capsule['ouverte']) { ?>
					<p class="capsule__message"><?= $capsule['message'] ?></p>
				<?php } else { ?>
					<p class="capsule__countdown">
						Ouverture <time datetime="<?= $capsule['date_ouverture'] ?>"><?= $capsule['temps_restant'] ?></time>
					</p>
				<?php } ?>

				<footer class="capsule__footer">
					<span class="capsule__created">
						Créée le <time><?= $capsule['date_creation'] ?></time>
					</span>
					<a href="/detail" class="capsule__link">
						<?= $capsule['ouverte'] ? 'Lire la capsule' : 'Voir la capsule' ?>
					</a>
				</footer>
			</article>
		<?php } ?>

	</div>
</section>

<?php
render('default', true, [
	'title' => 'Mur des capsules',
	'css' => 'pages/mur',
	'content' => ob_get_clean(),
]);
?>
