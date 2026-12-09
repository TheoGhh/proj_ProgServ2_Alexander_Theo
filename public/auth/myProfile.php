<?php
session_start();

require_once __DIR__ . '/../../src/autoloader.php';
require_once __DIR__ . '/../../src/functions.php';

use Database\Database;
use Users\UsersManager;
use I18n\Translator;

if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login.php');
    exit;
}

$translator = new Translator();

$database = new Database();
$pdo = $database->getPdo();

try {
    $usersManager = new UsersManager($database);
    $user = $usersManager->getUserById($_SESSION['user_id']);

    if ($user === null) {
        header('Location: /auth/logout.php');
        exit;
    }

    $reviews = getUserReviews($pdo, $_SESSION['user_id']);
} catch (PDOException $e) {
    $errors['exception'] = "errors.connection";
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
            <div class="profileCard">
                <?php if (!empty($user->getPhoto())): ?>
                    <img
                        class="profileAvatar"
                        src="<?= htmlspecialchars($user->getPhoto()) ?>"
                        alt="">
                <?php else: ?>
                    <span class="profileAvatar" aria-hidden="true">
                        <?= htmlspecialchars(mb_strtoupper(mb_substr($user->getUsername(), 0, 1))) ?>
                    </span>
                <?php endif; ?>
                <div class="profileInfo">
                    <h1><?= htmlspecialchars($user->getUsername()) ?></h1>
                    <p>
                        <?= htmlspecialchars(t('myProfile.member_since', ['date' => date(t('format.date'), strtotime($user->getCreationDate()))])) ?>
                        · <?= htmlspecialchars(t('myProfile.reviews_count', ['count' => count($reviews)])) ?>
                    </p>
                </div>

                <a class="profileButton" href="/"><?= htmlspecialchars(t('myProfile.button')) ?></a>
            </div>
        </section>

        <section id="myReviews">
            <h2><?= htmlspecialchars(t('myProfile.my_reviews')) ?></h2>

            <?php if (empty($reviews)): ?>
                <p class="emptyState"><?= htmlspecialchars(t('myProfile.no_reviews')) ?></p>
            <?php else: ?>
                <div class="reviewsList">
                    <?php foreach ($reviews as $review): ?>
                        <article class="profileReview">
                            <img
                                class="profileReviewPhoto"
                                src="<?= htmlspecialchars($review['photo'] ?? '/images/icon_unknown.webp') ?>"
                                alt="Photo de <?= htmlspecialchars($review['acteur']) ?>">

                            <div>
                                <h3>
                                    <a href="/performance.php?id=<?= (int) $review['id_role'] ?>">
                                        <?= htmlspecialchars($review['acteur']) ?> · <?= htmlspecialchars($review['personnage']) ?>
                                    </a>
                                </h3>

                                <p class="profileReviewMeta">
                                    <?= htmlspecialchars($review['titre']) ?>
                                    <?php if ($review['date_sortie'] !== null): ?>
                                        (<?= (int) substr($review['date_sortie'], 0, 4) ?>)
                                    <?php endif; ?>
                                    · <time datetime="<?= htmlspecialchars($review['date_creation']) ?>">
                                        <?= htmlspecialchars(date(t('format.date'), strtotime($review['date_creation']))) ?>
                                    </time>
                                    <?php if ($review['date_modification'] !== null): ?>
                                        · <?= htmlspecialchars(t('myProfile.modified_on', ['date' => date(t('format.date'), strtotime($review['date_modification']))])) ?>
                                    <?php endif; ?>
                                </p>

                                <p class="reviewRating" aria-label="Note : <?= (int) $review['note'] ?> sur 5">
                                    <?php for ($i = 1; $i <= 5; $i++): ?>
                                        <span class="<?= $i <= $review['note'] ? 'full' : 'empty' ?>" aria-hidden="true">🍿</span>
                                    <?php endfor; ?>
                                </p>

                                <?php if (!empty($review['commentaire'])): ?>
                                    <p class="reviewComment"><?= htmlspecialchars($review['commentaire']) ?></p>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>


    </main>

    <?php render('footer', []); ?>
</body>

</html>
