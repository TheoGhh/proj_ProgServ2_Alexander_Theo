<?php

require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/functions.php';

use Database\Database;
use I18n\Translator;

$translator = new Translator();

$database = new Database();
$pdo = $database->getPdo();

$performances = getTopPerformances($pdo);
$lastReviews = getLatestReviews($pdo);

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($translator->getLanguage()) ?>">

<?php render('head', [
    'title' => t('home.page_title'),
    'description' => t('home.page_description')
]); ?>

<body>
    <?php render('header', []); ?>

    <main>
        <section id="introduction">
            <div class="left">
                <p id="hook"><?= htmlspecialchars(t('home.hook')) ?></p>
                <h1>
                    <?= htmlspecialchars(t('home.title_line1')) ?><br>
                    <?= htmlspecialchars(t('home.title_line2')) ?>
                </h1>
                <p>
                    <?= htmlspecialchars(t('home.intro_question')) ?><br>
                    <?= htmlspecialchars(t('home.intro_text')) ?>
                </p>
                <search>
                    <form action="" method="get">
                        <label for="searchBar"><?= htmlspecialchars(t('search.label')) ?></label>
                        <input type="search" id="searchBar" name="searchBar">
                        <button type="submit"><?= htmlspecialchars(t('search.submit')) ?></button>
                    </form>
                </search>
            </div>

            <img src="/public/images/popcorn-graphic-clipart-design-free-png.webp" alt="<?= htmlspecialchars(t('home.image_alt')) ?>">
        </section>

        <section id="highestRatedPerformances">
            <h2><?= htmlspecialchars(t('home.top_performances')) ?></h2>

            <div class="performancesList">
                <?php foreach ($performances as $performance): ?>
                    <article class="performanceCard">
                        <a href="/public/performance.php?id=<?= (int) $performance['id_role'] ?>">
                            <img
                                src="<?= htmlspecialchars($performance['photo'] ?? "/public/images/icon_unknown.webp") ?>"
                                alt="<?= htmlspecialchars(t('performance.photo_alt', ['actor' => $performance['acteur']])) ?>">

                            <h3><?= htmlspecialchars($performance['acteur']) ?></h3>

                            <p><?= htmlspecialchars($performance['titre']) ?> - <?= htmlspecialchars($performance['personnage']) ?></p>

                            <p><span><?= htmlspecialchars($performance['score']) ?></span><?= htmlspecialchars(t('performance.score')) ?></p>
                        </a>
                    </article>
                <?php endforeach; ?>
            </div>

        </section>

        <section id="lastReviews">
            <h2><?= htmlspecialchars(t('home.latest_reviews')) ?></h2>

            <?php foreach ($lastReviews as $review): ?>
                <article class="reviewCard">
                    <a href="/public/performance.php?id=<?= (int) $review['id_role'] ?>">
                        <header class="reviewHeader">
                            <?php if (!empty($review['photo_utilisateur'])): ?>
                                <img
                                    class="avatar"
                                    src="<?= htmlspecialchars($review['photo_utilisateur']) ?>"
                                    alt="">
                            <?php else: ?>
                                <span class="avatar" aria-hidden="true">
                                    <?= htmlspecialchars(mb_strtoupper((mb_substr($review['utilisateur'], 0, 1)))) ?>
                                </span>
                            <?php endif; ?>

                            <div>
                                <p class="reviewAuthor"><?= htmlspecialchars($review['utilisateur']) ?></p>
                                <time datetime="<?= htmlspecialchars($review['date_creation']) ?>">
                                    <?= htmlspecialchars(date(t('format.date'), strtotime($review['date_creation']))) ?>
                                </time>
                            </div>
                        </header>

                        <p class="reviewRole">
                            <strong><?= htmlspecialchars($review['nom']) ?></strong>
                            <?= htmlspecialchars(t('review.as_character', ['character' => $review['personnage']])) ?><br>
                            <?= htmlspecialchars($review['titre']) ?>
                            <?php if ($review['date_sortie'] !== null): ?>
                                (<?= (int) substr($review['date_sortie'], 0, 4) ?>)
                            <?php endif; ?>
                        </p>

                        <p class="reviewRating">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <span class="<?= $i <= $review['note'] ? 'full' : 'empty' ?>" aria-hidden="true">🍿</span>
                            <?php endfor; ?>
                        </p>

                        <?php if (!empty($review['commentaire'])): ?>
                            <p class="reviewComment">
                                <?= htmlspecialchars($review['commentaire']) ?>
                            </p>
                        <?php endif; ?>
                    </a>
                </article>
            <?php endforeach; ?>
        </section>
    </main>

    <?php render('footer', []); ?>
</body>

</html>
