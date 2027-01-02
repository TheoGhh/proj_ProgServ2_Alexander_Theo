<?php
return [
    // Formats
    'format.date' => 'd.m.Y',

    // Header
    'nav.actors' => 'Acteurs',
    'nav.works' => 'Films & séries',
    'nav.login' => 'Connexion',
    'nav.register' => "S'inscrire",
    'nav.logout' => "Se déconnecter",
    'nav.profile' => "Mon compte",
    'nav.admin' => 'Administration',

    // Footer
    'footer.made_by' => 'PopCorn — projet réalisé par Alexander et Théo dans le cadre du cours',
    'footer.at' => 'à la',

    // Recherche
    'search.label' => 'Rechercher un acteur ou une œuvre',
    'search.submit' => 'Rechercher',

    // Page d'accueil
    'home.page_title' => "PopCorn | Critiques de performances d'acteurs",
    'home.page_description' => 'PopCorn - Notez les performances des acteurs',
    'home.hook' => "Critique de performance d'acteurs",
    'home.title_line1' => 'On ne note pas les films.',
    'home.title_line2' => 'On note ceux qui les jouent.',
    'home.intro_question' => 'Brad Pitt était-il meilleur dans Fight Club ou dans Troie ?',
    'home.intro_text' => "Distribue tes pop-corns à chaque rôle et compare les performances d'un acteur d'un film ou d'une série à l'autre.",
    'home.image_alt' => 'Pop-corn',
    'home.top_performances' => 'Les performances les mieux notées',
    'home.latest_reviews' => 'Dernières critiques',

    // Performances et critiques
    'performance.photo_alt' => 'Photo de {actor}',
    'performance.score' => 'popScore',
    'review.as_character' => 'dans le rôle de {character}',

    // Formulaires
    'form.username' => "Nom d'utilisateur",
    'form.email' => 'E-mail',
    'form.password' => 'Mot de passe',

    // Inscription
    'registration.page_title' => 'Inscription | PopCorn',
    'registration.page_description' => 'PopCorn - Crée un compte et partage toi aussi ton avis !',
    'registration.title' => 'Création de compte',
    'registration.submit' => 'Créer',
    'registration.success' => 'Ton compte a bien été créé !',

    // Login
    'login.page_title' => 'Inscription | PopCorn',
    'login.page_description' => 'PopCorn - Crée un compte et partage toi aussi ton avis !',
    'login.title' => 'Connexion à ton compte',
    'login.submit' => 'Se connecter',
    'login.success' => 'Connexion réussie ! Bienvenue !',

    // My Profile
    'myProfile.page_title' => 'Mon compte | PopCorn',
    'myProfile.page_description' => 'PopCorn - Check ton propre compte !',
    'myProfile.button' => 'Modifier le profil',
    'myProfile.member_since' => 'Membre depuis le {date}',
    'myProfile.reviews_count' => '{count} critique(s) ',
    'myProfile.modified_on' => 'modifiée le {date}',
    'myProfile.my_reviews' => 'Mes critiques',
    'myProfile.no_reviews' => "Tu n'as encore publié aucune critique.",

    // Admin
    'admin.page_title' => 'Modération | PopCorn',
    'admin.title' => 'Modération des critiques',
    'admin.forbidden' => "Accès refusé : cette page est réservée aux administrateurs.",
    'admin.deleted' => 'La critique a été supprimée.',
    'admin.no_reviews' => "Aucune critique n'a été publiée.",
    'admin.author' => 'Auteur',
    'admin.performance' => 'Performance',
    'admin.rating' => 'Note',
    'admin.comment' => 'Commentaire',
    'admin.date' => 'Date',
    'admin.delete' => 'Supprimer',
    'admin.confirm_delete' => 'Supprimer définitivement cette critique ?',

    // Page catalogue films et séries
    'works.page_title' => 'Films & séries | PopCorn',
    'works.page_description' => 'Parcourez les films et séries de PopCorn.',
    'works.hook' => 'Catalogue',
    'works.title_line' => 'Films & séries',
    'works.filter_label' => 'Filtrer par type',
    'works.typesAll' => 'Tous',
    'works.typesMovies' => 'Films',
    'works.typesSeries' => 'Séries',
    'work.type_film' => 'Film',
    'work.type_serie' => 'Série',
    'work.poster_alt' => 'Affiche de {title}',
    'pagination.label' => 'Pages du catalogue',
    'pagination.previous' => 'Précédent',
    'pagination.next' => 'Suivant',
    'pagination.current' => 'Page {page} sur {total}',

    // Erreurs
    'errors.form_has_errors' => 'Le formulaire contient des erreurs :',
    'errors.username_length' => "Le nom d'utilisateur doit contenir entre 3 et 30 caractères.",
    'errors.email_invalid' => "L'adresse e-mail n'est pas valide.",
    'errors.password_length' => 'Le mot de passe doit contenir au moins 8 caractères.',
    'errors.username_taken' => "Ce nom d'utilisateur est déjà utilisé.",
    'errors.email_taken' => 'Cette adresse e-mail est déjà utilisée.',
    'errors.registration_failed' => 'Une erreur est survenue lors de la création du compte.',
    'errors.connection' => 'Une erreur est survenue lors de la connexion.',
    'errors.login_required' => 'Le nom d\'utilisateur et le mot de passe sont obligatoires.',
    'errors.login_invalid' => 'Nom d\'utilisateur ou mot de passe incorrect.',

    // E-mails
    'mail.welcome.subject' => 'Bienvenue sur PopCorn !',
    'mail.welcome.html' => '<p>Salut {username},</p><p>Ton compte PopCorn a bien été créé. Tu peux maintenant te connecter et noter les performances de tes acteurs préférés.</p><p>À bientôt sur PopCorn !</p>',
    'mail.welcome.text' => "Salut {username},\n\nTon compte PopCorn a bien été créé. Tu peux maintenant te connecter et noter les performances de tes acteurs préférés.\n\nÀ bientôt sur PopCorn !",
];
