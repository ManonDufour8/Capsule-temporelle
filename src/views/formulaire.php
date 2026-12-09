<?php ob_start() ?>

<section class="form-page">
	<article class="form-card">
		<header class="form-card__header">
			<h1 id="form-title" class="form-card__title">Sceller une nouvelle capsule</h1>
			<p class="form-card__subtitle">
				Confiez vos mots au temps : ils resteront protégés jusqu'à la date d'ouverture.
			</p>
		</header>

		<form class="capsule-form" action="/formulaire" method="POST">
			<div class="capsule-form__group">
				<label for="titre" class="capsule-form__label">Titre de la capsule</label>
				<input type="text" id="titre" name="titre" class="capsule-form__input" required>
			</div>

			<div class="capsule-form__row">
				<div class="capsule-form__group">
					<label for="auteur" class="capsule-form__label">Auteur (prénom ou pseudo)</label>
					<input type="text" id="auteur" name="auteur" class="capsule-form__input" required >
				</div>

				<div class="capsule-form__group">
					<label for="destinataire" class="capsule-form__label">Destinataire</label>
					<input type="text" id="destinataire" name="destinataire" class="capsule-form__input" required>
				</div>
			</div>

			<div class="capsule-form__group">
				<label for="theme" class="capsule-form__label">Thème</label>
				<select id="theme" name="theme" class="capsule-form__select" required>
					<option value="" disabled selected>Choisir un thème</option>
					<option value="souvenir">Souvenir</option>
					<option value="objectif">Objectif</option>
					<option value="humour">Humour</option>
					<option value="defi">Défi</option>
				</select>
			</div>

			<div class="capsule-form__group">
				<label for="message" class="capsule-form__label">Message</label>
				<textarea id="message" name="message" class="capsule-form__textarea" required></textarea>
			</div>

			<div class="capsule-form__group">
				<label for="date" class="capsule-form__label">Date d'ouverture</label>
				<input type="date" id="date" name="date_ouverture" class="capsule-form__input" required>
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
	'css' => 'pages/formulaire',
	'content' => ob_get_clean(),
]);
?>