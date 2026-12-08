<?php
session_start();

require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/functions.php';

use Database\Database;
use Users\UsersManager;
use I18n\Translator;

if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$translator = new Translator();

$database = new Database();
$pdo = $database->getPdo();

try {
    $usersManager = new UsersManager(new Database());
    $user = $usersManager->getUserByUsername($_SESSION['username']);
} catch (PDOException $e) {
}

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($translator->getLanguage()) ?>">

<?php render('head', [
    'title' => t('myProfile.page_title'),
    'description' => t('myProfile.page_description')
]); ?>

<body>
    <?php render('header', []); ?>

    <main>
        <section id="myProfile">
            <div id="container">
                <img src="" alt="">
                <h1><?= htmlspecialchars($_SESSION['username']) ?></h1>
                <p></p>
                <a href="/"><?= htmlspecialchars(t('myProfile.button')) ?></a>
            </div>
        </section>

        <section id="myReviews">
            <h2><?= htmlspecialchars(t('myProfile.my_reviews')) ?></h2>

            <div class="reviewsList">
                <?php foreach ($reviews as $review): ?>
                    <article class="reviewCard">
                    </article>
                <?php endforeach; ?>
            </div>
        </section>


    </main>

    <?php render('footer', []); ?>
</body>

</html>
