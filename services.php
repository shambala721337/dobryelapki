<?php include 'header.php'; ?>

<section id="services">
    <h2>Чем мы помогаем</h2>

    <div class="about-intro">
        Мы предоставляем комплексную поддержку для животных, попавших в беду — от первой помощи до поиска нового дома.
    </div>

    
    <div class="filters">
        <input type="text" id="searchService" placeholder="🔍 Поиск услуги...">
        <select id="categoryFilter">
            <option value="">Все категории</option>
            <option value="medicine">Медицина</option>
            <option value="care">Уход</option>
            <option value="home">Дом</option>
        </select>
    </div>

    <!-- SERVICES GRID -->
    <div class="services-grid">

        <div class="service-card" data-category="medicine">
            <img src="https://tse1.mm.bing.net/th/id/OIP.-M5mGk7DrhET2j2YFYjtXgHaJ4?r=0&w=853&h=1138&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Ветеринарная помощь">
            <div class="service-content">
                <div class="service-icon">🩺</div>
                <h3>Ветеринарная помощь</h3>
                <p>Первичный осмотр, лечение травм, вакцинация и стерилизация для контроля популяции.</p>
                <button onclick="openServiceModal('Ветеринарная помощь')">Подробнее</button>
            </div>
        </div>

        <div class="service-card" data-category="care">
            <img src="https://tse1.mm.bing.net/th/id/OIP.MembU4ZFvRiQs2QYIXbk7AHaFB?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Кормление">
            <div class="service-content">
                <div class="service-icon">🍖</div>
                <h3>Кормление и уход</h3>
                <p>Обеспечение животных качественным кормом и комфортными условиями проживания.</p>
                <button onclick="openServiceModal('Кормление и уход')">Подробнее</button>
            </div>
        </div>

        <div class="service-card" data-category="home">
            <img src="https://th.bing.com/th/id/OIP.PwdDQzhtqrSu0Wwr1o-JpQHaHa?r=0&o=7rm=3&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Новый дом">
            <div class="service-content">
                <div class="service-icon">🏡</div>
                <h3>Поиск нового дома</h3>
                <p>Помогаем животным найти заботливых и ответственных хозяев.</p>
                <button onclick="openServiceModal('Поиск нового дома')">Подробнее</button>
            </div>
        </div>

        <div class="service-card" data-category="care">
            <img src="https://static.tildacdn.com/tild3831-6336-4064-b131-643936616536/1.jpg" alt="Социализация">
            <div class="service-content">
                <div class="service-icon">❤️</div>
                <h3>Социализация</h3>
                <p>Работа с кинологами и зоопсихологами для адаптации животных.</p>
                <button onclick="openServiceModal('Социализация')">Подробнее</button>
            </div>
        </div>

        <div class="service-card" data-category="care">
            <img src="https://tse2.mm.bing.net/th/id/OIP.C5jy5sAQQltNr-OScAWx9AHaFr?r=0&rs=1&pid=ImgDetMain&o=7&rm=3" alt="Просвещение">
            <div class="service-content">
                <div class="service-icon">📢</div>
                <h3>Просвещение</h3>
                <p>Лекции и программы об ответственном отношении к животным.</p>
                <button onclick="openServiceModal('Просвещение')">Подробнее</button>
            </div>
        </div>

        <div class="service-card" data-category="home">
            <img src="https://avatars.dzeninfra.ru/get-zen_doc/5332912/pub_6102ecb1391cbd4230b8c1fb_6102ed37b320db6f2031827e/scale_1200" alt="Поиск животных">
            <div class="service-content">
                <div class="service-icon">🔎</div>
                <h3>Поиск пропавших</h3>
                <p>Помогаем находить потерявшихся питомцев через сеть волонтёров.</p>
                <button onclick="openServiceModal('Поиск пропавших')">Подробнее</button>
            </div>
        </div>

    </div>
</section>

<!-- MODAL -->
<div class="modal-overlay" id="serviceModal">
    <div class="modal">
        <button class="modal-close" onclick="closeServiceModal()">×</button>
        <div id="modalContent">
            <h2>Услуга</h2>
            <p>Описание услуги появится здесь.</p>
        </div>
    </div>
</div>


<?php include 'footer.php'; ?>