<?php
return [
    // Formats
    'format.date' => 'm/d/Y',

    // Header
    'nav.actors' => 'Actors',
    'nav.works' => 'Movies & TV shows',
    'nav.login' => 'Log in',
    'nav.register' => 'Sign up',
    'nav.logout' => "Log out",
    'nav.profile' => "My account",
    'nav.admin' => 'Admin',

    // Footer
    'footer.made_by' => 'PopCorn — a project by Alexander and Théo for the course',
    'footer.at' => 'at',

    // Search
    'search.label' => 'Search for an actor or a title',
    'search.submit' => 'Search',

    // Home page
    'home.page_title' => 'PopCorn | Actor performance reviews',
    'home.page_description' => "PopCorn - Rate actors' performances",
    'home.hook' => 'Actor performance reviews',
    'home.title_line1' => "We don't rate movies.",
    'home.title_line2' => 'We rate the people who act in them.',
    'home.intro_question' => 'Was Brad Pitt better in Fight Club or in Troy?',
    'home.intro_text' => "Hand out your popcorn to every role and compare an actor's performances from one movie or show to the next.",
    'home.image_alt' => 'Popcorn',
    'home.top_performances' => 'Top rated performances',
    'home.latest_reviews' => 'Latest reviews',

    // Performances and reviews
    'performance.photo_alt' => 'Photo of {actor}',
    'performance.score' => 'popScore',
    'review.as_character' => 'as {character}',

    // Forms
    'form.username' => 'Username',
    'form.email' => 'Email',
    'form.password' => 'Password',

    // Registration
    'registration.page_title' => 'Sign up | PopCorn',
    'registration.page_description' => 'PopCorn - Create an account and share your opinion!',
    'registration.title' => 'Create an account',
    'registration.submit' => 'Create',
    'registration.success' => 'Your account has been created!',

    // Login
    'login.page_title' => 'Sign up | PopCorn',
    'login.page_description' => 'PopCorn - Create an account and share your own opinion too!',
    'login.title' => 'Log in to your account',
    'login.submit' => 'Log in',
    'login.success' => 'Login successful! Welcome!',

    // My Profile
    'myProfile.page_title' => 'My account | PopCorn',
    'myProfile.page_description' => 'PopCorn - Check your own account !',
    'myProfile.button' => 'Modify the profile',
    'myProfile.member_since' => 'Member since the {date}',
    'myProfile.reviews_count' => '{count} review(s)',
    'myProfile.modified_on' => 'modified the {date}',
    'myProfile.my_reviews' => 'My reviews',
    'myProfile.no_reviews' => "You have published not any reviews yet.",

    // Admin
    'admin.page_title' => 'Moderation | PopCorn',
    'admin.title' => 'Review moderation',
    'admin.forbidden' => 'Access denied: this page is for administrators only.',
    'admin.deleted' => 'The review has been deleted.',
    'admin.no_reviews' => 'No reviews have been published.',
    'admin.author' => 'Author',
    'admin.performance' => 'Performance',
    'admin.rating' => 'Rating',
    'admin.comment' => 'Comment',
    'admin.date' => 'Date',
    'admin.delete' => 'Delete',
    'admin.confirm_delete' => 'Permanently delete this review?',

    // Page catalog movies and series
    'works.page_title' => 'Movies & Series | PopCorn',
    'works.page_description' => 'Browse the movies and series on PopCorn.',
    'works.hook' => 'Catalog',
    'works.title_line' => 'Movies & series',
    'works.filter_label' => 'Filter by type',
    'works.typesAll' => 'All',
    'works.typesMovies' => 'Movies',
    'works.typesSeries' => 'Series',
    'work.type_film' => 'Movie',
    'work.type_serie' => 'Series',
    'work.poster_alt' => 'Poster of {title}',
    'pagination.label' => 'Catalogue pages',
    'pagination.previous' => 'Previous',
    'pagination.next' => 'Next',
    'pagination.current' => 'Page {page} of {total}',

    // Errors
    'errors.form_has_errors' => 'The form contains errors:',
    'errors.username_length' => 'Your username must be between 3 and 30 characters long.',
    'errors.email_invalid' => 'The email address is not valid.',
    'errors.password_length' => 'Your password must be at least 8 characters long.',
    'errors.username_taken' => 'This username is already taken.',
    'errors.email_taken' => 'This email address is already in use.',
    'errors.registration_failed' => 'An error occurred while creating your account.',
    'errors.connection' => 'An error occured while connecting.',
    'errors.login_required' => 'Username and password are required.',
    'errors.login_invalid' => 'Incorrect username or password.',


    // Emails
    'mail.welcome.subject' => 'Welcome to PopCorn!',
    'mail.welcome.html' => '<p>Hi {username},</p><p>Your PopCorn account has been created. You can now log in and rate the performances of your favourite actors.</p><p>See you soon on PopCorn!</p>',
    'mail.welcome.text' => "Hi {username},\n\nYour PopCorn account has been created. You can now log in and rate the performances of your favourite actors.\n\nSee you soon on PopCorn!",
];
