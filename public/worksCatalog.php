<?php
session_start();

require_once __DIR__ . '/../src/autoloader.php';
require_once __DIR__ . '/../src/functions.php';

use Works\WorksManager;
use Database\Database;
use I18n\Translator;

$translator = new Translator();

$worksManager = new WorksManager(new Database());

$type = $_GET['type'] ?? '';

// Toute autre valeur dans l'URL est ignorée
if (!in_array($type, ['film', 'serie'], true)) {
    $type = '';
}

$totalPages = max(1, (int) ceil($worksManager->countWorks($type) / WorksManager::WORKS_PER_PAGE));

$page = filter_var($_GET['page'] ?? 1, FILTER_VALIDATE_INT) ?: 1;

$page = max(1, min($page, $totalPages));

$works = $worksManager->getWorks($type, $page);

?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($translator->getLanguage()) ?>">

<?php render('head', [
    'title' => t('works.page_title'),
    'description' => t('works.page_description')
]); ?>

<body>
    <?php render('header', []); ?>

    <main id="worksCatalog">
        <p id="hook"><?= htmlspecialchars(t('works.hook')) ?></p>
        <div id="worksHead">
            <h1>
                <?= htmlspecialchars(t('works.title_line')) ?>
            </h1>
            <nav id="types" aria-label="<?= htmlspecialchars(t('works.filter_label')) ?>">
                <a href="/worksCatalog.php" <?= $type === '' ? 'aria-current="page"' : '' ?>><?= htmlspecialchars(t('works.typesAll')) ?></a>
                <a href="/worksCatalog.php?type=film" <?= $type === 'film' ? 'aria-current="page"' : '' ?>><?= htmlspecialchars(t('works.typesMovies')) ?></a>
                <a href="/worksCatalog.php?type=serie" <?= $type === 'serie' ? 'aria-current="page"' : '' ?>><?= htmlspecialchars(t('works.typesSeries')) ?></a>
            </nav>
        </div>

        <div class="worksList">
            <?php foreach ($works as $work): ?>
                <article class="workCard">
                    <a href="/work.php?id=<?= (int) $work['id'] ?>">
                        <span class="workType"><?= htmlspecialchars(t('work.type_' . $work['type'])) ?></span>

                        <img
                            loading="lazy"
                            src="<?= htmlspecialchars($work['affiche'] ?? "/images/icon_unknown.webp") ?>"
                            alt="<?= htmlspecialchars(t('work.poster_alt', ['title' => $work['titre']])) ?>">

                        <h2><?= htmlspecialchars($work['titre']) ?></h2>

                        <p><?= (int) substr($work['date_sortie'], 0, 4) ?></p>
                    </a>
                </article>
            <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
            <nav class="pagination" aria-label="<?= htmlspecialchars(t('pagination.label')) ?>">
                <?php if ($page > 1): ?>
                    <a href="/worksCatalog.php?<?= htmlspecialchars(http_build_query(['type' => $type, 'page' => $page - 1])) ?>"><?= htmlspecialchars(t('pagination.previous')) ?></a>
                <?php endif; ?>

                <span><?= htmlspecialchars(t('pagination.current', ['page' => $page, 'total' => $totalPages])) ?></span>

                <?php if ($page < $totalPages): ?>
                    <a href="/worksCatalog.php?<?= htmlspecialchars(http_build_query(['type' => $type, 'page' => $page + 1])) ?>"><?= htmlspecialchars(t('pagination.next')) ?></a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

    </main>

    <?php render('footer', []); ?>

</body>

</html>
