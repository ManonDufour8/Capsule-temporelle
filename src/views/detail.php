<?php ob_start() ?>

<div class="detail">
	<nav class="retour">
		<a href="/mur" class="retour__lien">Retour au mur des capsules</a>
	</nav>

	<h1 class="detail__titre">Détail d'une capsule</h1>
	<div class="detail__grid">

		<!-- Capsule scellée -->
		<section class="etat">
			<h2 class="etat__titre">État scellé</h2>

			<article class="capsule-detail--scellee">
				<header class="capsule-detail__entete">
					<span class="capsule-detail__icone"><!-- Emplacement PNG si besoin --></span>
					<span class="capsule-detail__statut">Capsule scellée</span>
				</header>

				<div class="capsule-detail__contenu">
					<span class="capsule-detail__theme">Souvenirs</span>
					<h3 class="capsule-detail__titre">Premières vacances</h3>
					<p class="capsule-detail__auteurs">
						Par <strong>Louise</strong> / Pour <strong>Sarah</strong>
					</p>

					<div class="capsule-detail__decompte">
						<p class="capsule-detail__decompte-texte">Ouverture dans</p>
						<p class="capsule-detail__decompte-duree">7 mois</p>
						<p class="capsule-detail__date-ouverture">
							(le 2027-07-15)
						</p>
					</div>

					<p class="capsule-detail__date-creation">
						Créée le 2026-11-10
					</p>

					<div class="capsule-detail__verrou">
						<span class="capsule-detail__verrou-icone"><!-- Emplacement PNG si besoin --></span>
						<p class="capsule-detail__verrou-titre">Ce message est scellé.</p>
						<p class="capsule-detail__verrou-texte">Revenez à la date d'ouverture pour le lire.</p>
					</div>
				</div>
			</article>
		</section>

		<!-- État 2 : Capsule ouverte -->
		<section class="etat">
			<h2 class="etat__titre">État ouvert</h2>

			<article class="capsule-detail--ouverte">
				<header class="capsule-detail__entete">
					<span class="capsule-detail__icone"><!-- Emplacement PNG si besoin --></span>
					<span class="capsule-detail__statut">Capsule ouverte</span>
				</header>

				<div class="capsule-detail__contenu">
					<span class="capsule-detail__theme">Souvenir</span>
					<h3 class="capsule-detail__titre">Notre premier jour à La Manu</h3>
					<p class="capsule-detail__auteurs">
						Par <strong>Manon</strong> &rarr; Pour <strong>Lucas</strong>
					</p>

					<div class="capsule-detail__dates">
						<p class="capsule-detail__date">
							Créée le 04/09/2026
						</p>
						<p class="capsule-detail__date">
							Ouverte le 05/11/2026
						</p>
					</div>

					<div class="capsule-detail__message-bloc">
						<p class="capsule-detail__message">
							Tu te souviens du premier jour quand on était perdus dans le couloir de l'école ?
							On a bien avancé depuis, et ce n'est que le début !
						</p>
					</div>
				</div>
			</article>
		</section>

	</div>
</div>

<?php
render('default', true, [
	'title' => 'Détail de la capsule',
	'css' => 'detail',
	'content' => ob_get_clean(),
]);
?>
