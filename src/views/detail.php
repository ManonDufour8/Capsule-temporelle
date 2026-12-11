<?php ob_start() ?>
<?php $ouverte = estOuverte($capsule->date_ouverture); ?>

<div class="detail">
	<div class="retour">
		<a href="/mur" class="retour__lien">Retour au mur des capsules</a>
	</div>

	<h1 class="detail__titre">Détail d'une capsule</h1>

	<div class="detail__single">
		<article class="capsule-detail--<?= $ouverte ? 'ouverte' : 'scellee' ?>">
			<header class="capsule-detail__entete">
				<span class="capsule-detail__statut">
					<?= $ouverte ? 'Capsule ouverte' : 'Capsule scellée' ?>
				</span>
			</header>

			<div class="capsule-detail__contenu">
				<span class="capsule-detail__theme capsule-detail__theme--<?= strtolower($capsule->nom_theme) ?>">
					<?= htmlspecialchars($capsule->nom_theme) ?>
				</span>

				<h2 class="capsule-detail__titre"><?= htmlspecialchars($capsule->titre) ?></h2>

				<p class="capsule-detail__auteurs">
					Par <strong><?= htmlspecialchars($capsule->auteur) ?></strong> / Pour <strong><?= htmlspecialchars($capsule->destinataire) ?></strong>
				</p>

				<?php if ($ouverte) { ?>
					<!-- Capsule ouverte : dates + message -->
					<div class="capsule-detail__dates">
						<p class="capsule-detail__date">Créée le <?= date('d/m/Y', strtotime($capsule->date_creation)) ?></p>
						<p class="capsule-detail__date">Ouverte le <?= date('d/m/Y', strtotime($capsule->date_ouverture)) ?></p>
					</div>

					<div class="capsule-detail__message-bloc">
						<p class="capsule-detail__message"><?= htmlspecialchars($capsule->message) ?></p>
					</div>
				<?php } else { ?>
					<!-- Capsule scellée : compte à rebours + verrou -->
					<div class="capsule-detail__decompte">
						<p class="capsule-detail__decompte-texte">Ouverture</p>
						<p class="capsule-detail__decompte-duree"><?= tempsRestant($capsule->date_ouverture) ?></p>
						<p class="capsule-detail__date-ouverture">(le <?= date('d/m/Y', strtotime($capsule->date_ouverture)) ?>)</p>
					</div>

					<p class="capsule-detail__date-creation">
						Créée le <?= date('d/m/Y', strtotime($capsule->date_creation)) ?>
					</p>

					<div class="capsule-detail__verrou">
						<p class="capsule-detail__verrou-titre">Ce message est scellé.</p>
						<p class="capsule-detail__verrou-texte">Revenez à la date d'ouverture pour le lire.</p>
					</div>
				<?php } ?>
			</div>
		</article>
	</div>
</div>

<?php
render('default', true, [
	'title' => 'Détail de la capsule',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>
