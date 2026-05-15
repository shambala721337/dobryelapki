<?php include 'header.php'; ?>

<?php
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['help'])) {

    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $type = htmlspecialchars(trim($_POST['type'] ?? ''));

    if ($name && $email && $type) {

        file_put_contents(
            'submissions.txt',
            "$name | $email | $type\n",
            FILE_APPEND | LOCK_EX
        );

        $message = "Спасибо, $name! Ваша заявка принята.";
        $messageType = "success";

    } else {
        $message = "Заполните все поля!";
        $messageType = "error";
    }
}
?>

<section class="form-card help">
    <h2>🤝 Стать волонтёром</h2>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" onsubmit="return validateHelpForm()">

        <input type="hidden" name="help" value="1">

        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>
<div class="form-group">
                <label><i class="fas fa-phone"></i> Телефон</label>
                <input type="tel" placeholder="+7 (999) 123-45-67" required>
            </div>
           
            <div class="form-group">
                <label><i class="fas fa-calendar"></i> Возраст</label>
                <input type="number" min="18" max="80" placeholder="От 18 лет" required>
            </div>
        <div class="form-group">
            <label>Тип помощи</label>
            <select name="type" required>
                <option value="">Выберите...</option>
                <option value="care">Уход за животными</option>
                <option value="walk">Выгуливание</option>
                <option value="clean">Уборка приюта</option>
                <option value="donation">Финансовая помощь</option>
            </select>
        </div>

        <button type="submit">Отправить заявку ❤️</button>
    </form>
</section>

<?php include 'footer.php'; ?>
