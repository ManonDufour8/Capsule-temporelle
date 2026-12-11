<?php ob_start() ?>

<section class="form-page">
	<article class="form-card">
		<header class="form-card__header">
			<h1 id="form-title" class="form-card__title">Sceller une nouvelle capsule</h1>
			<p class="form-card__subtitle">
				Confiez vos mots au temps : ils resteront protégés jusqu'à la date d'ouverture.
			</p>
		</header>

		<?php if (!empty($error['global'])) : ?>
			<p class="capsule-form__alert" role="alert"><?= $error['global'] ?></p>
		<?php endif; ?>

		<form class="capsule-form" action="/formulaire" method="POST">
			<div class="capsule-form__group">
				<label for="titre" class="capsule-form__label">Titre de la capsule</label>
				<input type="text" id="titre" name="titre" class="capsule-form__input" value="<?= $_POST['titre'] ?? '' ?>" required>
				<?php if (!empty($error['titre'])) : ?>
					<p class="capsule-form__error"><?= $error['titre'] ?></p>
				<?php endif; ?>
			</div>

			<div class="capsule-form__row">
				<div class="capsule-form__group">
					<label for="auteur" class="capsule-form__label">Auteur (prénom ou pseudo)</label>
					<input type="text" id="auteur" name="auteur" class="capsule-form__input" value="<?= $_POST['auteur'] ?? '' ?>" required>
					<?php if (!empty($error['auteur'])) : ?>
						<p class="capsule-form__error"><?= $error['auteur'] ?></p>
					<?php endif; ?>
				</div>

				<div class="capsule-form__group">
					<label for="destinataire" class="capsule-form__label">Destinataire</label>
					<input type="text" id="destinataire" name="destinataire" class="capsule-form__input" value="<?= $_POST['destinataire'] ?? '' ?>" required>
					<?php if (!empty($error['destinataire'])) : ?>
						<p class="capsule-form__error"><?= $error['destinataire'] ?></p>
					<?php endif; ?>
				</div>
			</div>

			<div class="capsule-form__group">
				<label for="theme" class="capsule-form__label">Thème</label>
				<select id="theme" name="id_theme" class="capsule-form__select" required>
					<option value="" disabled <?= empty($_POST['id_theme']) ? 'selected' : '' ?>>Choisir un thème</option>
					<?php foreach ($themes as $themeItem) : ?>
						<option value="<?= (int) $themeItem->id_theme ?>" <?= (($_POST['id_theme'] ?? '') == $themeItem->id_theme) ? 'selected' : '' ?>>
							<?= $themeItem->nom_theme ?>
						</option>
					<?php endforeach; ?>
				</select>
				<?php if (!empty($error['id_theme'])) : ?>
					<p class="capsule-form__error"><?= $error['id_theme'] ?></p>
				<?php endif; ?>
			</div>

			<div class="capsule-form__group">
				<label for="message" class="capsule-form__label">Message</label>
				<textarea id="message" name="message" class="capsule-form__textarea" required><?= $_POST['message'] ?? '' ?></textarea>
				<?php if (!empty($error['message'])) : ?>
					<p class="capsule-form__error"><?= $error['message'] ?></p>
				<?php endif; ?>
			</div>

			<div class="capsule-form__group">
				<label for="date" class="capsule-form__label">Date d'ouverture</label>
				<input type="date" id="date" name="date_ouverture" class="capsule-form__input" min="<?= date('Y-m-d') ?>" value="<?= $_POST['date_ouverture'] ?? '' ?>" required>
				<?php if (!empty($error['date_ouverture'])) : ?>
					<p class="capsule-form__error"><?= $error['date_ouverture'] ?></p>
				<?php endif; ?>
			</div>

			<p class="capsule-form__notice">
				Une fois scellée, personne ne pourra lire ce message avant la date choisie.
			</p>

			<div class="capsule-form__actions">
				<button type="submit" class="btn-primary">Sceller la capsule dans le temps</button>
			</div>
		</form>
	</article>
</section>

<?php
render('default', true, [
	'title' => 'Créer une capsule',
	'css' => 'formulaire',
	'content' => ob_get_clean(),
]);
?>
