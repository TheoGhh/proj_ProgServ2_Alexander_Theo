<?php
session_start();

require_once __DIR__ . '/../../src/autoloader.php';
require_once __DIR__ . '/../../src/functions.php';

use Database\Database;
use Users\UsersManager;
use I18n\Translator;

$translator = new Translator();

if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST["username"] ?? '');
    $password = $_POST["password"] ?? '';

    $errors = [];

    if (empty($username) || empty($password)) {
        $errors['required'] = 'errors.login_required';
    } else {
        try {
            $usersManager = new UsersManager(new Database());
            $user = $usersManager->getUserByUsername($username);

            if ($user && $user->verifyPassword($password)) {
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['username'] = $user->getUsername();
                $_SESSION['is_admin'] = $user->isAdmin();

                header('Location: /index.php');
                exit;
            }

            $errors['login'] = "errors.login_invalid";
        } catch (PDOException $e) {
            $errors['exception'] = "errors.connection";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<?php render('head', [
    'title' => "login.page_title",
    'description' => "login.page_description"
]); ?>

<body>
    <?php render('header', []); ?>

    <main>
        <section class="formCard">
            <h1><?= htmlspecialchars(t('login.title')) ?></h1>

            <?php if (!empty($errors)) { ?>
                <div class="formErrors">
                    <p><?= htmlspecialchars(t('errors.form_has_errors')) ?></p>
                    <ul>
                        <?php foreach ($errors as $error) { ?>
                            <li><?= htmlspecialchars(t($error)) ?></li>
                        <?php } ?>
                    </ul>
                </div>
            <?php } ?>

            <?php if (isset($_GET['success'])) { ?>
                <p class="formSuccess"><?= htmlspecialchars(t('login.success')) ?></p>
            <?php } else { ?>
                <form action="./login.php" method="POST">
                    <label for="username"><?= htmlspecialchars(t('form.username')) ?></label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username ?? ''); ?>" required>

                    <label for="password"><?= htmlspecialchars(t('form.password')) ?></label>
                    <input type="password" id="password" name="password" required>

                    <button type="submit"><?= htmlspecialchars(t('login.submit')) ?></button>
                </form>
            <?php } ?>
        </section>
    </main>
</body>

</html>
