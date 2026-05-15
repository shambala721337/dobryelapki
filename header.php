
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">   
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
  <link rel="stylesheet" href="style15.css">
</head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
  
    </style>
</head>

<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<header class="header">
    <h1>🐾 Добрые лапки</h1>

    <div class="burger" onclick="toggleMenu()">☰</div>

    <nav class="head" id="nav">
        <a href="index.php" class="<?= $current_page == 'index.php' ? 'active' : '' ?>">Главная</a>
        <a href="about.php" class="<?= $current_page == 'about.php' ? 'active' : '' ?>">О нас</a>
        <a href="osnova.php" class="<?= $current_page == 'osnova.php' ? 'active' : '' ?>">Наши животные</a>
        <a href="donate.php" class="<?= $current_page == 'donate.php' ? 'active' : '' ?>">Пожертвование</a>
        <a href="help.php" class="<?= $current_page == 'help.php' ? 'active' : '' ?>">Форма заявок</a>
        <a href="services.php" class="<?= $current_page == 'services.php' ? 'active' : '' ?>">Услуги</a>
        <a href="FAQ.php" class="<?= $current_page == 'FAQ.php' ? 'active' : '' ?>">FAQ</a>
        <a href="contact.php" class="<?= $current_page == 'contact.php' ? 'active' : '' ?>">Контакты</a>
    </nav>
</header>
    <script>
function toggleMenu() {
    document.getElementById("nav").classList.toggle("show");
}
</script>



