<?php ob_start() ?>

<section class="hero">
    <div class="hero__visuel">
        <!-- Image PNG si besoin -->
    </div>

    <div class="hero__content">
		<h1 id="hero-title" class="hero__title">Scellez vos messages pour le futur.</h1>
		<p class="hero__description">
		    Petite description sur les capsules temporelle
		</p>
		<div class="hero__actions">
			<a href="/formulaire" class="btn-primary">Sceller ma capsule</a>
			<a href="/mur" class="btn-secondary">Découvrir le mur</a>
		</div>
	</div>
</section>

<section class="concept">
	<h2 id="concept-title" class="concept__heading">Comment ça marche ?</h2>
	<ol class="steps">
		<li class="steps__item">
			<span class="steps__number">1</span>
			<span class="steps__icon">
			    <!-- Emplacement PNG si besoin -->
			</span>
			<h3 class="steps__title">Écrivez un message</h3>
			<p class="steps__text">Choisissez un titre, un thème et adressez vos mots à un proche ou à vous-même.</p>
		</li>

		<li class="steps__item">
			<span class="steps__number">2</span>
			<span class="steps__icon">
			    <!-- Emplacement PNG si besoin -->
			</span>
			<h3 class="steps__title">Choisissez la date d'ouverture</h3>
			<p class="steps__text">Tant que cette date n'est pas arrivée, la capsule reste fermée sur le mur.</p>
		</li>

		<li class="steps__item">
			<span class="steps__number">3</span>
			<span class="steps__icon">
			    <!-- Emplacement PNG si besoin -->
		    </span>
			<h3 class="steps__title">Attendez le jour J</h3>
			<p class="steps__text">Suivez le compte à rebours puis découvrez enfin le message le jour choisi.</p>
		</li>
	</ol>
</section>

<?php
render('default', true, [
	'title' => 'Accueil',
	'css' => 'pages/index',
	'content' => ob_get_clean(),
]);
?>
