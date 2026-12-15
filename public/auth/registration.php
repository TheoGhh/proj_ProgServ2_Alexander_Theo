<?php
session_start();

require_once __DIR__ . '/../../src/autoloader.php';
require_once __DIR__ . '/../../src/functions.php';

use Database\Database;
use Users\User;
use Users\UsersManager;
use I18n\Translator;
use Mail\Mailer;


if (isset($_SESSION['user_id'])) {
    header('Location: /index.php');
    exit;
}

$translator = new Translator();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST["username"] ?? '';
    $email = $_POST["email"] ?? '';
    $password = $_POST["password"] ?? '';

    $errors = [];

    try {
        $user = new User(null, $username, $email, $password);
    } catch (InvalidArgumentException $e) {
        $errors['form'] = $e->getMessage();
    }

    if (empty($errors)) {
        $usersManager = new UsersManager(new Database());

        if ($usersManager->isUsernameTaken($username)) {
            $errors['username'] = 'errors.username_taken';
        }

        if ($usersManager->isEmailTaken($email)) {
            $errors['email'] = 'errors.email_taken';
        }
    }

    if (empty($errors)) {
        try {
            $usersManager->addUser($user);

            // E-mail de bienvenue : un échec d'envoi ne doit pas bloquer l'inscription
            try {
                $mailer = new Mailer();
                $mailer->send(
                    $user->getEmail(),
                    $user->getUsername(),
                    t('mail.welcome.subject'),
                    t('mail.welcome.html', ['username' => htmlspecialchars($user->getUsername())]),
                    t('mail.welcome.text', ['username' => $user->getUsername()])
                );
            } catch (Exception $e) {
                error_log("Envoi de l'e-mail de bienvenue impossible : " . $e->getMessage());
            }

            header('Location: ./registration.php?success=1');
            exit;
        } catch (PDOException $e) {
            $errors['form'] = 'errors.registration_failed';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($translator->getLanguage()) ?>">

<?php render('head', [
    'title' => t('registration.page_title'),
    'description' => t('registration.page_description')
]); ?>

<body>
    <?php render('header', []); ?>

    <main>
        <section class="formCard">
            <h1><?= htmlspecialchars(t('registration.title')) ?></h1>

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
                <p class="formSuccess"><?= htmlspecialchars(t('registration.success')) ?></p>
            <?php } else { ?>
                <form action="./registration.php" method="POST">
                    <label for="username"><?= htmlspecialchars(t('form.username')) ?></label>
                    <input type="text" id="username" name="username" value="<?= htmlspecialchars($username ?? ''); ?>" required minlength="<?= User::USERNAME_MIN_LENGTH ?>" maxlength="<?= User::USERNAME_MAX_LENGTH ?>">

                    <label for="email"><?= htmlspecialchars(t('form.email')) ?></label>
                    <input type="email" id="email" name="email" value="<?= htmlspecialchars($email ?? ''); ?>" required maxlength="<?= User::EMAIL_MAX_LENGTH ?>">

                    <label for="password"><?= htmlspecialchars(t('form.password')) ?></label>
                    <input type="password" id="password" name="password" required minlength="<?= User::PASSWORD_MIN_LENGTH ?>">

                    <button type="submit"><?= htmlspecialchars(t('registration.submit')) ?></button>
                </form>
            <?php } ?>
        </section>
    </main>
</body>

</html>
