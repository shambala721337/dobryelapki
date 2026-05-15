<?php include 'header.php'; ?> 


    </section>
<section>
    <h2>Наши животные</h2> 
    <div class="filters">
        <input type="text" id="search" placeholder="🔍Поиск (по имени)">
        <input type="number" id="age-min" placeholder="Мин. возраст (мес.)">
        <input type="number" id="age-max" placeholder="Макс. возраст (мес.)">
        <select id="filter">
            <option value="all">Все типы</option>
                <option value="dog">🐕 Собаки</option>
                <option value="cat">🐈 Кошки</option>
                
        </select>
    </div>

    <div class="animals">
        <?php
        $animals = [
            ['name'=>'Барсик', 'type'=>'cat', 'age'=>3, 'img'=>'https://s00.yaplakal.com/pics/pics_original/3/5/1/8746153.jpg'],
            ['name'=>'Феликс', 'type'=>'cat', 'age'=>5, 'img'=>'https://i.pinimg.com/736x/3a/69/81/3a6981e4501043b47e861e02fe8cf7f5.jpg'],
            ['name'=>'Смоки', 'type'=>'cat', 'age'=>1, 'img'=>'https://60.img.avito.st/image/1/1.8U8HEba4XaYxuJ-jaVKNfQSzX6C5sN-ucbVfpLe4Vayx.r22TOQHBrmt3PQz-RbxfJK0ZmTGP3drvnZwKETZOhh4'],
            ['name'=>'Лайка', 'type'=>'dog', 'age'=>1, 'img'=>'https://i.pinimg.com/736x/a1/97/9b/a1979bb3c595c946e57abddb0f7a7ec4.jpg'],
            ['name'=>'Мурзик', 'type'=>'cat', 'age'=>4, 'img'=>'https://s00.yaplakal.com/pics/pics_original/0/7/6/6907670.jpg'],
            ['name'=>'Снежка', 'type'=>'cat', 'age'=>2, 'img'=>'https://avatars.mds.yandex.net/i?id=1821ad1ced264f6881681076e9c11329_l-4432102-images-thumbs&ref=rim&n=13&w=1536&h=1024'],
            ['name'=>'Рекс', 'type'=>'dog', 'age'=>6, 'img'=>'https://avatars.mds.yandex.net/i?id=104db0cd310ac28312bbf53b0436ea8c28282a49-10414170-images-thumbs&n=13&w=1536&h=1024'],
            ['name'=>'Белка', 'type'=>'dog', 'age'=>3, 'img'=>'https://avatars.mds.yandex.net/i?id=b6ef5000f5ba566b3960476c0e0fc57d_l-10686310-images-thumbs&n=13&w=1536&h=1024'],
           
        ];

        // Сортировка массива по возрасту (от меньшего к большему)
        usort($animals, fn($a,$b) => $a['age'] <=> $b['age']);

        foreach($animals as $animal):
        ?>
            <div class="card" data-type="<?= $animal['type'] ?>" data-age="<?= $animal['age'] ?>">
                <!-- Карточка животного -->
                <!-- data-type и data-age нужны для фильтрации через JS -->

                <img src="<?= $animal['img'] ?>" alt="<?= $animal['name'] ?>" class="dop-img">
                

                <h3>
                    <?= $animal['type'] === 'cat' ? 'Кот '.$animal['name'] : 'Собака '.$animal['name'] ?>
                </h3>
                <!-- Если кот → "Кот Барсик", если собака → "Собака Рекс" -->

                <p>
                    Возраст: <?= $animal['age'] ?> месяц<?= $animal['age'] > 1 ? 'ев' : '' ?>
                </p>
                <!-- Вывод возраста + окончание (месяц / месяцев) -->

                <button onclick="openAdoptModal('<?= htmlspecialchars($animal['name'], ENT_QUOTES, 'UTF-8') ?>')">
    <i class="fas fa-home"></i> Забрать друга
</button>
            </div>
        <?php endforeach; ?>
    
    </div>
</section>
<div class="modal-overlay" id="adoptModal">
    <div class="modal">

        <button type="button" class="modal-close" onclick="closeModal()">✕</button>

        <h2 style="color:#1a8c7a; margin-bottom:20px;">
            <i class="fas fa-home"></i> Забрать питомца
        </h2>

        <div id="formMessage" style="display:none;"></div>

        <form id="adoptForm">

            <div class="form-group">
                <label>Имя питомца</label>

                <input type="hidden" name="animalname" id="animalNameInput">

                <input
                    type="text"
                    id="animalNameDisplay"
                    readonly
                    disabled
                    style="background:#eee;border:1px solid #ddd;padding:10px;"
                >
            </div>

            <div class="form-group">
                <label>Ваше имя</label>
                <input type="text" name="name" placeholder="Иван Иванов" required>
            </div>

            <div class="form-group">
                <label>Телефон</label>
                <input type="tel" name="phone" placeholder="+7 (999) 123-45-67" required>
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="ivan@example.com" required>
            </div>

            <div class="form-group">
                <label>Опыт содержания животных</label>
                <select name="experience" required>
                    <option value="">Выберите...</option>
                    <option value="Есть опыт">Есть опыт</option>
                    <option value="Нет опыта">Нет опыта</option>
                    <option value="Есть другие животные">Есть другие животные</option>
                </select>
            </div>

            <div class="form-group">
                <label>Почему хотите взять это животное?</label>
                <textarea
                    name="reason"
                    rows="3"
                    placeholder="Расскажите..."
                    required
                    style="padding:10px; border-radius:8px; border:1px solid #ddd; resize:vertical;"
                ></textarea>
            </div>

            <button type="submit" id="submitBtn">
                <i class="fas fa-paper-plane"></i> Отправить заявку
            </button>

        </form>
    </div>
</div>
<?php include 'footer.php'; ?> 
 