<?php
session_start();

require_once __DIR__ . '/../../src/autoloader.php';
require_once __DIR__ . '/../../src/functions.php';

use Database\Database;
use Reviews\ReviewsManager;
use I18n\Translator;

$translator = new Translator();

if (!isset($_SESSION['user_id'])) {
    header('Location: /auth/login.php');
    exit;
}

if (empty($_SESSION['is_admin'])) {
    echo htmlspecialchars(t('admin.forbidden'));
    exit;
}

$reviewsManager = new ReviewsManager(new Database());

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reviewId = (int) ($_POST['review_id'] ?? 0);
    $reviewsManager->deleteReview($reviewId);

    header('Location: /admin/reviews.php?deleted=1');
    exit;
}

$reviews = $reviewsManager->getAllReviews();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($translator->getLanguage()) ?>">

<?php render('head', [
    'title' => t('admin.page_title'),
    'description' => t('admin.page_title')
]); ?>

<body>
    <?php render('header', []); ?>

    <main id="adminReviews">
        <h1><?= htmlspecialchars(t('admin.title')) ?></h1>

        <?php if (isset($_GET['deleted'])): ?>
            <p class="formSuccess" role="status"><?= htmlspecialchars(t('admin.deleted')) ?></p>
        <?php endif; ?>

        <?php if (empty($reviews)): ?>
            <p><?= htmlspecialchars(t('admin.no_reviews')) ?></p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th><?= htmlspecialchars(t('admin.author')) ?></th>
                        <th><?= htmlspecialchars(t('admin.performance')) ?></th>
                        <th><?= htmlspecialchars(t('admin.rating')) ?></th>
                        <th><?= htmlspecialchars(t('admin.comment')) ?></th>
                        <th><?= htmlspecialchars(t('admin.date')) ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reviews as $review): ?>
                        <tr>
                            <td><?= htmlspecialchars($review['auteur']) ?></td>
                            <td>
                                <?= htmlspecialchars($review['acteur']) ?> · <?= htmlspecialchars($review['personnage']) ?><br>
                                <?= htmlspecialchars($review['titre']) ?>
                            </td>
                            <td><?= (int) $review['note'] ?>/5</td>
                            <td><?= htmlspecialchars($review['commentaire'] ?? '') ?></td>
                            <td><?= htmlspecialchars(date(t('format.date'), strtotime($review['date_creation']))) ?></td>
                            <td>
                                <form method="post" action="/admin/reviews.php"
                                    onsubmit="return confirm('<?= htmlspecialchars(t('admin.confirm_delete'), ENT_QUOTES) ?>');">
                                    <input type="hidden" name="review_id" value="<?= (int) $review['id'] ?>">
                                    <button type="submit"><?= htmlspecialchars(t('admin.delete')) ?></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>

    <?php render('footer', []); ?>
</body>

</html>
