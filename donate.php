<?php include 'header.php'; ?>

<?php
$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['donate'])) {

    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $amount = (int)($_POST['amount'] ?? 0);
    $currency = $_POST['currency'] ?? 'KZT';

    $symbols = [
        'KZT' => '₸',
        'RUB' => '₽',
        'USD' => '$',
        'EUR' => '€'
    ];

    if ($name && $email && $amount > 0) {

        file_put_contents(
            'submissions.txt',
            "$name | $email | $amount $currency\n",
            FILE_APPEND | LOCK_EX
        );

        $symbol = $symbols[$currency] ?? '';

        $message = "Спасибо, $name! Ваш донат: $amount $symbol";
        $messageType = 'success';

    } else {
        $message = "Заполните все поля корректно!";
        $messageType = 'error';
    }
}
?>

<section class="form-card donate">
    <h2>💳 Поддержать приют</h2>

    <?php if ($message): ?>
        <div class="message <?= $messageType ?>">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form id="donateForm" method="POST" onsubmit="return validateDonateForm()">

        <input type="hidden" name="donate" value="1">

        <div class="form-group">
            <label>Имя</label>
            <input type="text" name="name" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Сумма</label>
            <input type="number" id="donateAmount" name="amount" min="100" required>
        </div>

        <div class="form-group">
            <label>Валюта</label>
            <select name="currency">
                <option value="KZT">Тенге ₸</option>
                <option value="RUB">Рубли ₽</option>
                <option value="USD">Доллар $</option>
                <option value="EUR">Евро €</option>
            </select>
        </div>

        <div class="donate-amounts">
            <button type="button" onclick="setAmount(100, this)">100</button>
            <button type="button" onclick="setAmount(500, this)">500</button>
            <button type="button" onclick="setAmount(1000, this)">1000</button>
            <button type="button" onclick="setAmount(1500, this)">1500</button>
            <button type="button" onclick="setAmount(2000, this)">2000</button>
        </div>

        <div class="card-box">
            <label>Номер карты</label>
            <input type="text" maxlength="19" oninput="formatCard(this)" placeholder="0000 0000 0000 0000">

            <div class="card-row">
                <input type="text" maxlength="5" oninput="formatDate(this)" placeholder="MM/YY">
                <input type="text" maxlength="3" placeholder="CVC">
            </div>
        </div>

        <button type="submit">Отправить ❤️</button>
    </form>
</section>


   
<?php include 'footer.php'; ?>