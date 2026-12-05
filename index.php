<?php
require_once __DIR__ . '/includes/functions.php';
$pageTitle = 'Анкета: цифрові звички';
include __DIR__ . '/includes/header.php';
?>
<main class="container">
    <h1>Анкета: цифрові звички</h1>
    <p class="intro">Допоможіть дослідити, як студенти використовують цифрові технології.</p>

    <form action="submit.php" method="POST" class="survey-form">
        <label for="name">Ім’я респондента</label>
        <input type="text" id="name" name="name" maxlength="80" required>

        <label for="email">Email респондента</label>
        <input type="email" id="email" name="email" maxlength="120" required>

        <fieldset>
            <legend>1. Як часто ви користуєтеся комп’ютером?</legend>
            <label class="option"><input type="radio" name="q1" value="Щодня" required> Щодня</label>
            <label class="option"><input type="radio" name="q1" value="Кілька разів на тиждень"> Кілька разів на тиждень</label>
            <label class="option"><input type="radio" name="q1" value="Рідко"> Рідко</label>
        </fieldset>

        <fieldset>
            <legend>2. Для чого найчастіше використовуєте комп’ютер?</legend>
            <label class="option"><input type="radio" name="q2" value="Навчання" required> Навчання</label>
            <label class="option"><input type="radio" name="q2" value="Робота"> Робота</label>
            <label class="option"><input type="radio" name="q2" value="Ігри та розваги"> Ігри та розваги</label>
            <label class="option"><input type="radio" name="q2" value="Інше"> Інше</label>
        </fieldset>

        <fieldset>
            <legend>3. Якою операційною системою ви користуєтеся найчастіше?</legend>
            <label class="option"><input type="radio" name="q3" value="Windows" required> Windows</label>
            <label class="option"><input type="radio" name="q3" value="Linux"> Linux</label>
            <label class="option"><input type="radio" name="q3" value="macOS"> macOS</label>
            <label class="option"><input type="radio" name="q3" value="Інша"> Інша</label>
        </fieldset>

        <fieldset>
            <legend>4. Який напрям ІТ вам найбільш цікавий?</legend>
            <label class="option"><input type="radio" name="q4" value="Програмування" required> Програмування</label>
            <label class="option"><input type="radio" name="q4" value="Дизайн"> Дизайн</label>
            <label class="option"><input type="radio" name="q4" value="Кібербезпека"> Кібербезпека</label>
            <label class="option"><input type="radio" name="q4" value="Мережі"> Комп’ютерні мережі</label>
        </fieldset>

        <label for="comment">Додатковий коментар (необов’язково)</label>
        <textarea id="comment" name="comment" rows="4" maxlength="1000"></textarea>

        <button type="submit">Надіслати відповіді</button>
    </form>
</main>
<?php include __DIR__ . '/includes/footer.php'; ?>
