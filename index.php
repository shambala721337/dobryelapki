<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">   
    <title>Добрые лапки - Главная</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 100%22><text y=%22.9em%22 font-size=%2290%22>🐾</text></svg>">
</head>
<body>

    <?php include 'header.php'; ?>

<section class="hero">
<div class="slider">
    <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?w=1200&h=600&fit=crop" class="slider-img active">
            <img src="https://images.unsplash.com/photo-1574158622682-e40e69881006?w=1200&h=600&fit=crop"  class="slider-img">
            <img src="https://images.unsplash.com/photo-1587300003388-59208cc962cb?w=1200&h=600&fit=crop"  class="slider-img">
            <img src="https://images.unsplash.com/photo-1514888286974-6c03e2ca1dba?w=1200&h=600&fit=crop"  class="slider-img">
            <img src="https://images.unsplash.com/photo-1601758228041-f3b2795255f1?w=1200&h=600&fit=crop"  class="slider-img">
    <div>
        <img style='opacity: 1; height: 40px;' class="prev controlls" src="images/left.png" >
    </div>

    <div>
        <img style='opacity: 1; height: 40px;'  class="next controlls" src="images/right.png" >
    </div>



        <div class="hero-text">
        <h1>Найди своего лучшего друга
            
        </h1>
        <p>Мы помогаем бездомным животным найти тепло и заботу. Каждое второе сердце стучит только ради вас.</p>
            <a href="osnova.php" class="hero-btn">Посмотреть животных</a>
        </div>
    </div>
</section>

    <section class="container section-about">
        <h2>Почему мы?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <h3>🏠 Любящий дом</h3>
                <p>Мы не просто держим животных в клетках. Мы создаем атмосферу дома, где каждый чувствует себя любимым.</p>
            </div>
            <div class="feature-card">
                <h3>🩺 Врачебный контроль</h3>
                <p>Все наши питомцы проходят полную проверку у ветеринаров, вакцинацию и лечение перед поиском дома.</p>
            </div>
            <div class="feature-card">
                <h3>🤗 Поддержка</h3>
                <p>Мы помогаем новым хозяевам адаптироваться и консультируем по уходу и воспитанию после усыновления.</p>
            </div>
        </div>
    </section>
    <section class="section-help">
            <p class="help-intro">Мы существуем только благодаря вашей поддержке. Сделайте вклад сегодня!</p>
            <div class="help-options">
                <div class="help-item">
                    <div class="icon">💳</div>
                    <h3>Денежный Donation</h3>
                    <p>Средства идут на еду и лекарства.</p>
                   
                    <a href="donate.php" class="hero-btn">Подать заявку</a>
                </div>
                <div class="help-item">

                  
                    <div class="icon">🎁</div>
                    <h3>Вещи и корм</h3>
                    <p>Привезите сухой корм, одеяла или миски.</p>
                    <a href="donate.php" class="hero-btn">Подать заявку</a>
                </div>
                <div class="help-item">
                    <div class="icon">🕒</div>
                    <h3>Стать волонтером</h3>
                    <p>Помогите выгуливать собак или убирать в вольерах.</p>
                    <a href="help.php" class="hero-btn">Подать заявку</a>
                </div>
            </div>
        </div>
    </section>
    
    <section class="reviews">
    <h2>Отзывы</h2>

    <div class="review">
        <p>“Спасибо вам за нашего кота! Это лучший друг ❤️”</p>
        <span>— Алина</span>
    </div>

    <div class="review">
        <p>“Очень отзывчивые люди, помогли выбрать питомца”</p>
        <span>— Данияр</span>
    </div>
</section>

   <section class="cta">
    <h2>Подари дом животному ❤️</h2>
    <p>Каждое животное ждёт своего человека</p>
    <a href="osnova.php" class="hero-btn">Выбрать питомца</a>
</section>
    <?php include 'footer.php'; ?>

   
</body>
</html>