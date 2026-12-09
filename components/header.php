<?php global $translator; ?>
<header>
    <div id="navigationSection">
        <a href="/index.php" class="logo"><span>PopCorn</span></a>
        <nav>
            <ul>
                <li><a href="/actorsCatalog.php"><?= htmlspecialchars(t('nav.actors')) ?></a></li>
                <li><a href="/filmsSeriesCatalog.php"><?= htmlspecialchars(t('nav.works')) ?></a></li>
            </ul>
        </nav>
    </div>

    <div class="connectionSection">
        <ul>
            <?php if (isset($_SESSION['user_id'])) { ?>
                <li><a href="/auth/logout.php"><?= htmlspecialchars(t('nav.logout')) ?></a></li>
                <li><a href="/auth/myProfile.php"><?= htmlspecialchars(t('nav.profile')) ?></a></li>
                <?php if (!empty($_SESSION['is_admin'])) { ?>
                    <li><a href="/admin/reviews.php"><?= htmlspecialchars(t('nav.admin')) ?></a></li>
                <?php } ?>
            <?php } else { ?>
                <li><a href="/auth/login.php"><?= htmlspecialchars(t('nav.login')) ?></a></li>
                <li><a href="/auth/registration.php"><?= htmlspecialchars(t('nav.register')) ?></a></li>
            <?php } ?>
        </ul>

        <form action="/language.php" method="post" class="languageSwitch">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
            <button type="submit" name="language" value="fr" lang="fr" <?= $translator->getLanguage() === 'fr' ? 'aria-current="true"' : '' ?>>FR</button>
            <button type="submit" name="language" value="en" lang="en" <?= $translator->getLanguage() === 'en' ? 'aria-current="true"' : '' ?>>EN</button>
        </form>
    </div>
</header>
