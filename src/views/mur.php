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

<!-- Formulaire de filtres -->
<section class="mur-filters">
	<form class="mur-filters__form" method="GET" action="/mur">
		<div class="mur-filters__group">
			<label for="etat" class="mur-filters__label">État</label>
			<select id="etat" name="etat" class="mur-filters__select">
				<option value="">Toutes</option>
				<option value="scellee" <?php if ($etat == 'scellee') echo 'selected'; ?>>Scellées</option>
				<option value="ouverte" <?php if ($etat == 'ouverte') echo 'selected'; ?>>Ouvertes</option>
			</select>
		</div>

		<div class="mur-filters__group">
			<label for="destinataire" class="mur-filters__label">Destinataire</label>
			<input type="text" id="destinataire" name="destinataire" class="mur-filters__input" placeholder="Nom du destinataire" value="<?= htmlspecialchars($destinataire) ?>">
		</div>

		<div class="mur-filters__actions">
			<button type="submit" class="btn-primary">Filtrer</button>
			<?php if (!empty($etat) || !empty($destinataire)) { ?>
				<a href="/mur" class="btn-secondary">Réinitialiser</a>
			<?php } ?>
		</div>
	</form>
</section>

<!-- Liste des capsules -->
<section class="mur">
	<?php if (empty($capsules)) { ?>
		<div class="mur-empty">
			<p class="mur-empty__text">Aucune capsule trouvée.</p>
		</div>
	<?php } else { ?>
		<div class="mur__grid">
			<?php foreach ($capsules as $capsule) { ?>
				<?php $ouverte = estOuverte($capsule->date_ouverture); ?>
				<article class="capsule">
					<section class="capsule__header">
						<span class="capsule__theme capsule__theme--<?= strtolower($capsule->nom_theme) ?>">
							<?= htmlspecialchars($capsule->nom_theme) ?>
						</span>
						<?php if ($ouverte) { ?>
							<span class="capsule__status--ouverte">Ouverte</span>
						<?php } else { ?>
							<span class="capsule__status--scellee">Scellée</span>
						<?php } ?>
					</section>

					<h2 class="capsule__title"><?= htmlspecialchars($capsule->titre) ?></h2>

					<p class="capsule__authors">
						Par <strong><?= htmlspecialchars($capsule->auteur) ?></strong> Pour <strong><?= htmlspecialchars($capsule->destinataire) ?></strong>
					</p>

					<!-- Message visible si ouverte, sinon temps restant -->
					<?php if ($ouverte) { ?>
						<p class="capsule__message"><?= htmlspecialchars($capsule->message) ?></p>
					<?php } else { ?>
						<p class="capsule__countdown">
							Ouverture <time><?= tempsRestant($capsule->date_ouverture) ?></time>
						</p>
					<?php } ?>

					<section class="capsule__footer">
						<span class="capsule__created">
							Créée le <time><?= date('d/m/Y', strtotime($capsule->date_creation)) ?></time>
						</span>
						<a href="/detail?id=<?= $capsule->id_capsule ?>" class="capsule__link">
							<?= $ouverte ? 'Lire la capsule' : 'Voir la capsule' ?>
						</a>
						</section>
				</article>
			<?php } ?>
		</div>
	<?php } ?>
</section>

<?php
render('default', true, [
	'title' => 'Mur des capsules',
	'css' => 'mur',
	'content' => ob_get_clean(),
]);
?>
