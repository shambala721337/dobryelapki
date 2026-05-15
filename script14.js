document.addEventListener('DOMContentLoaded', () => {

    // ================= SLIDER =================
    const images = document.querySelectorAll('.slider-img');
    const prevBtn = document.querySelector('.prev');
    const nextBtn = document.querySelector('.next');

    let currentIndex = 0;
    let interval = null;

    function showSlide(index) {
        if (!images.length) return;

        images.forEach(img => img.classList.remove('active'));
        images[index].classList.add('active');
        currentIndex = index;
    }

    function nextSlide() {
        showSlide((currentIndex + 1) % images.length);
    }

    function prevSlide() {
        showSlide((currentIndex - 1 + images.length) % images.length);
    }

    if (images.length) {
        showSlide(0);
        interval = setInterval(nextSlide, 3000);
    }

    nextBtn?.addEventListener('click', () => {
        clearInterval(interval);
        nextSlide();
        interval = setInterval(nextSlide, 3000);
    });

    prevBtn?.addEventListener('click', () => {
        clearInterval(interval);
        prevSlide();
        interval = setInterval(nextSlide, 3000);
    });


    // ================= FILTER =================
    const cards = document.querySelectorAll('.card');
    const searchInput = document.getElementById('search');
    const ageMinInput = document.getElementById('age-min');
    const ageMaxInput = document.getElementById('age-max');
    const typeFilter = document.getElementById('filter');

    let filterTimeout = null;

    function filterAnimals() {
        const searchText = searchInput?.value.toLowerCase().trim() || '';
        const minAge = Number(ageMinInput?.value) || 0;
        const maxAge = Number(ageMaxInput?.value) || 999;
        const selectedType = typeFilter?.value || 'all';

        cards.forEach(card => {
            const name = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const age = Number(card.dataset.age) || 0;
            const type = card.dataset.type || '';

            const matchesSearch = name.includes(searchText);
            const matchesAge = age >= minAge && age <= maxAge;
            const matchesType = selectedType === 'all' || selectedType === type;

            card.style.display = matchesSearch && matchesAge && matchesType
                ? 'block'
                : 'none';
        });
    }

    function debouncedFilter() {
        clearTimeout(filterTimeout);
        filterTimeout = setTimeout(filterAnimals, 300);
    }

    searchInput?.addEventListener('input', debouncedFilter);
    ageMinInput?.addEventListener('input', filterAnimals);
    ageMaxInput?.addEventListener('input', filterAnimals);
    typeFilter?.addEventListener('change', filterAnimals);


    // ================= DONATE =================
    window.setAmount = function(amount, button) {
        const input = document.getElementById('donateAmount');
        const messageEl = document.getElementById('donateMessage');

        if (!input) return;

        input.value = amount;

        document.querySelectorAll('.donate-amounts button')
            .forEach(btn => btn.classList.remove('selected'));

        button.classList.add('selected');

        if (messageEl) messageEl.style.display = 'none';
    };

    window.processDonation = function() {
        const input = document.getElementById('donateAmount');
        const messageEl = document.getElementById('donateMessage');
        const amount = Number(input?.value);

        if (!amount || amount < 50) {
            if (messageEl) {
                messageEl.style.display = 'block';
                messageEl.style.background = '#f8d7da';
                messageEl.style.color = '#721c24';
                messageEl.textContent = 'Минимальная сумма — 50 ₽';
            }
            return false;
        }

        document.getElementById('donateForm')?.submit();
        return true;
    };


    // ================= ADOPT MODAL =================
    const modal = document.getElementById('adoptModal');
    const adoptForm = document.getElementById('adoptForm');
    const animalNameInput = document.getElementById('animalNameInput');
    const animalNameDisplay = document.getElementById('animalNameDisplay');
    const formMessage = document.getElementById('formMessage');
    const submitBtn = document.getElementById('submitBtn');
    const modalCloseBtn = document.querySelector('.modal-close');

    window.openAdoptModal = function(animalName) {
        if (!modal) return;

        animalNameInput.value = animalName;
        animalNameDisplay.value = animalName;

        modal.classList.add('active');
        document.body.style.overflow = 'hidden';

        formMessage.style.display = 'none';
        formMessage.textContent = '';
    };

    window.closeModal = function() {
        if (!modal) return;

        modal.classList.remove('active');
        document.body.style.overflow = '';

        adoptForm.reset();

        formMessage.style.display = 'none';
        formMessage.textContent = '';
    };

    modalCloseBtn?.addEventListener('click', closeModal);

    modal?.addEventListener('click', e => {
        if (e.target === modal) closeModal();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && modal?.classList.contains('active')) {
            closeModal();
        }
    });

    adoptForm?.addEventListener('submit', async e => {
        e.preventDefault();

        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Отправляем...';

        formMessage.style.display = 'none';

        try {
            const formData = new FormData(adoptForm);

            const response = await fetch('adoption.php', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();

            formMessage.textContent = data.message;
            formMessage.style.display = 'block';

            if (data.status === 'success') {
                formMessage.style.color = 'green';

                setTimeout(() => {
                    closeModal();
                }, 2000);

            } else {
                formMessage.style.color = 'red';
            }

        } catch (error) {
            formMessage.textContent = 'Ошибка отправки формы';
            formMessage.style.display = 'block';
            formMessage.style.color = 'red';
        }

        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> Отправить заявку';
    });


    // ================= FAQ =================
    const faqItems = document.querySelectorAll('.faq-item');

    faqItems.forEach(item => {
        const question = item.querySelector('.faq-question');

        question?.addEventListener('click', () => {
            faqItems.forEach(i => {
                if (i !== item) i.classList.remove('active');
            });

            item.classList.toggle('active');
        });
    });

});
document.addEventListener('DOMContentLoaded', () => {

    // ================= SERVICES FILTER =================
    const serviceCards = document.querySelectorAll('.service-card');
    const serviceSearch = document.getElementById('searchService');
    const categoryFilter = document.getElementById('categoryFilter');

    function filterServices() {
        const searchText = serviceSearch?.value.toLowerCase().trim() || '';
        const selectedCategory = categoryFilter?.value || '';

        serviceCards.forEach(card => {
            const title = card.querySelector('h3')?.textContent.toLowerCase() || '';
            const category = card.dataset.category || '';

            const matchesSearch = title.includes(searchText);
            const matchesCategory =
                !selectedCategory || category === selectedCategory;

            card.style.display =
                matchesSearch && matchesCategory ? 'flex' : 'none';
        });
    }

    serviceSearch?.addEventListener('input', filterServices);
    categoryFilter?.addEventListener('change', filterServices);


    // ================= SERVICES MODAL =================
    const serviceModal = document.getElementById('serviceModal');
    const modalContent = document.getElementById('modalContent');

    const serviceDescriptions = {
        'Ветеринарная помощь': `
            Мы оказываем бесплатную ветеринарную помощь бездомным животным, оказавшимся в трудной ситуации.
Наша команда сотрудничает с опытными ветеринарами и клиниками, чтобы обеспечить животным своевременное лечение, диагностику и уход.

В рамках программы помощи животные получают:

первичный медицинский осмотр;
вакцинацию и обработку от паразитов;
лечение травм и заболеваний;
стерилизацию и кастрацию;
послеоперационный уход и реабилитацию.

Каждое спасённое животное получает шанс на здоровую жизнь благодаря поддержке неравнодушных людей и наших волонтёров.
Мы верим, что качественная ветеринарная помощь — это первый шаг к новой, счастливой жизни для каждого питомца.
        `,
        'Кормление и уход': `
            Мы обеспечиваем бездомных животных полноценным питанием и ежедневным уходом, помогая им восстановить силы, здоровье и доверие к людям.
Каждое животное в нашем приюте получает заботу, внимание и комфортные условия для временного проживания.

В рамках программы ухода мы предоставляем:

регулярное и сбалансированное питание;
чистую питьевую воду и комфортное место для отдыха;
ежедневную уборку и дезинфекцию помещений;
гигиенический уход за шерстью, глазами и ушами;
наблюдение за общим состоянием здоровья животных.

Благодаря постоянной заботе и вниманию животные быстрее восстанавливаются после улицы, становятся спокойнее, здоровее и готовыми к переезду в новый дом.
        `,
        'Поиск нового дома': `
            Мы помогаем бездомным животным найти любящих и ответственных хозяев, для которых питомец станет настоящим членом семьи.
Наша цель — не просто пристроить животное, а подобрать для него безопасный и заботливый дом на долгие годы.

В рамках программы пристройства мы:

публикуем анкеты животных на сайте и в социальных сетях;
проводим собеседования с будущими хозяевами;
консультируем по вопросам ухода и адаптации питомца;
помогаем подобрать животное под образ жизни семьи;
сопровождаем процесс адаптации после переезда в новый дом.

Каждое успешное пристройство — это шанс подарить животному новую жизнь, наполненную заботой, любовью и безопасностью.
        `,
        'Социализация': `
            Мы помогаем бездомным животным заново научиться доверять людям и адаптироваться к жизни в домашней среде.
Многие питомцы, попавшие с улицы, испытывают страх, стресс и недоверие, поэтому социализация играет важную роль в их подготовке к новой семье.

В рамках программы социализации мы:

проводим регулярное общение и адаптационные занятия;
приучаем животных к контакту с людьми;
помогаем преодолеть страхи и тревожность;
обучаем базовым навыкам поведения в доме;
подготавливаем питомцев к переезду в новую семью.

Благодаря заботе, терпению и вниманию наших волонтёров животные становятся более спокойными, дружелюбными и готовыми к счастливой жизни рядом с человеком.
        `,
        'Просвещение': `
            Мы занимаемся просветительской деятельностью, чтобы формировать ответственное отношение к животным и привлекать внимание общества к проблеме бездомных питомцев.
Через обучение и информирование мы стремимся изменить отношение людей к вопросам защиты животных.

В рамках просветительской программы мы:

проводим информационные кампании и социальные акции;
рассказываем о важности стерилизации и ответственного содержания животных;
делимся советами по уходу, воспитанию и адаптации питомцев;
организуем образовательные мероприятия и встречи;
распространяем материалы о защите прав животных и волонтёрстве.

Мы верим, что просвещение общества помогает уменьшить число бездомных животных и создать более гуманное отношение к каждому живому существу.
        `,
        'Поиск пропавших': `
            Мы помогаем владельцам в поиске пропавших домашних животных и поддерживаем семьи в сложный момент разлуки с питомцем.
Быстрые и скоординированные действия значительно увеличивают шанс вернуть животное домой.

В рамках программы поиска мы:

размещаем объявления о пропаже на сайте и в социальных сетях;
распространяем ориентировки среди волонтёров и партнёров;
консультируем по эффективным методам поиска;
помогаем координировать поисковые мероприятия;
содействуем в проверке найденных животных и совпадений по описанию.

Мы делаем всё возможное, чтобы как можно больше питомцев смогли вернуться к своим хозяевам целыми и невредимыми.
        `
    };

    window.openServiceModal = function(title) {
        if (!serviceModal) return;

        modalContent.innerHTML = `
            <h2>${title}</h2>
            <p>${serviceDescriptions[title] || 'Описание услуги скоро появится.'}</p>
        `;

        serviceModal.classList.add('active');
        document.body.style.overflow = 'hidden';
    };

    window.closeServiceModal = function() {
        if (!serviceModal) return;

        serviceModal.classList.remove('active');
        document.body.style.overflow = '';
    };

    serviceModal?.addEventListener('click', e => {
        if (e.target === serviceModal) closeServiceModal();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && serviceModal?.classList.contains('active')) {
            closeServiceModal();
        }
    });

});