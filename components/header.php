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
            <?php } else { ?>
                <li><a href="/auth/login.php"><?= htmlspecialchars(t('nav.login')) ?></a></li>
                <li><a href="/auth/registration.php"><?= htmlspecialchars(t('nav.register')) ?></a></li>
            <?php } ?>
        </ul>

        <form action="/language.php" method="post">
            <input type="hidden" name="redirect" value="<?= htmlspecialchars($_SERVER['REQUEST_URI']) ?>">
            <label for="language"><?= htmlspecialchars(t('language.label')) ?></label>
            <select name="language" id="language">
                <option value="fr" <?= $translator->getLanguage() === 'fr' ? 'selected' : '' ?>>Français</option>
                <option value="en" <?= $translator->getLanguage() === 'en' ? 'selected' : '' ?>>English</option>
            </select>
            <button type="submit"><?= htmlspecialchars(t('language.submit')) ?></button>
        </form>
    </div>
</header>
