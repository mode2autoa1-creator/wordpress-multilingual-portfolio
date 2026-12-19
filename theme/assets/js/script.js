const translations = {
  ru: {
    nav: {
      services: "Услуги",
      portfolio: "Портфолио",
      process: "Этапы",
      about: "Обо мне",
      contacts: "Контакты",
      cta: "Обсудить проект",
    },
    hero: {
      eyebrow: "Pavlo · landing pages & AI automation",
      title: ["Лендинги и AI-автоматизации", "для заявок, процессов", "и роста."],
      lead:
        "Создаю посадочные страницы, связываю сервисы и убираю ручную рутину через n8n, Make, Telegram, CRM, Google Sheets, API и базы данных.",
      primaryCta: "Обсудить проект",
      secondaryCta: "Посмотреть работы",
      pointOne: "Стратегия лендинга под заявки и рекламу",
      pointTwo: "Автоматизация таблиц, CRM, мессенджеров и API",
      pointThree: "WordPress-ready структура для будущего переноса",
      cardOneTitle: "AI workflows",
      cardOneText: "n8n · Make · API",
      cardTwoTitle: "Lead systems",
      cardTwoText: "Landing · CRM · Telegram",
      cardThreeTitle: "Data flow",
      cardThreeText: "Sheets · Notion · Databases",
    },
    services: {
      eyebrow: "Services",
      title: "С какими задачами я помогаю",
      lead:
        "Помогаю собрать понятную систему: от первого клика по рекламе до заявки, обработки данных и дальнейшего развития сайта.",
      more: "Что это?",
      cards: {
        landing: {
          title: "Лендинги под заявки",
          text: "Посадочные страницы для рекламы, теста идеи, услуги или продукта.",
          explain:
            "Одностраничные сайты для рекламы, продажи услуги, теста идеи или личного портфолио. Помогают быстро объяснить предложение и получить заявку.",
        },
        automation: {
          title: "AI-автоматизация",
          text: "Workflow через n8n / Make для рутины, уведомлений, заявок и данных.",
          explain:
            "Сценарии, которые берут рутинные действия на себя: обработка заявок, уведомления, отчёты, таблицы, контент или работа с клиентскими данными.",
        },
        integrations: {
          title: "Интеграции сервисов",
          text: "Telegram, WhatsApp, CRM, Google Sheets и Notion в одной логике.",
          explain:
            "Соединяю Telegram, WhatsApp, CRM, Google Sheets, Notion и другие инструменты в одну понятную систему, чтобы данные не терялись.",
        },
        api: {
          title: "API-связки",
          text: "Соединяю инструменты, когда стандартной интеграции уже недостаточно.",
          explain:
            "API помогает разным сервисам обмениваться данными. Например, можно связать Google Sheets, AI, Telegram и CRM в один рабочий процесс.",
        },
        data: {
          title: "Данные и таблицы",
          text: "Сбор, распределение, подсчеты и контроль данных в таблицах и базах.",
          explain:
            "Настраиваю сбор, распределение и обработку данных в таблицах или базах, чтобы меньше считать вручную и снизить риск ошибок.",
        },
        wp: {
          title: "WordPress-ready",
          text: "Структура секций и контента, которую проще перенести в тему WordPress.",
          explain:
            "Строю структуру сайта так, чтобы позже её было проще перенести в WordPress и удобно редактировать тексты, блоки и формы.",
        },
      },
    },
    pain: {
      eyebrow: "Process leaks",
      title: "Где бизнес теряет заявки, время и деньги",
      lead:
        "Часто проблема не в рекламе и не в продукте. Клиенты теряются между формой, мессенджерами, таблицами, менеджерами и ручными процессами.",
      items: {
        lost: {
          title: "Заявки теряются",
          text:
            "Клиент оставил заявку, но менеджер ответил поздно или забыл вернуться. Без системы часть обращений просто исчезает.",
        },
        speed: {
          title: "Медленная реакция",
          text:
            "Если клиент долго ждёт ответа, он уходит к конкуренту. Скорость первого контакта напрямую влияет на шанс закрыть сделку.",
        },
        messengers: {
          title: "Хаос в мессенджерах",
          text:
            "Переписки ведутся в личных Telegram или WhatsApp. При смене менеджера теряется история общения и клиентская база.",
        },
        followup: {
          title: "Нет повторных касаний",
          text:
            "Клиент сказал “я подумаю” — и сделка зависла. Без задач и напоминаний тёплые заявки не доводятся до результата.",
        },
        manual: {
          title: "Ручная работа забирает часы",
          text:
            "Данные переносятся из чатов в таблицы, из таблиц в CRM, из CRM в отчёты. Это долго и часто приводит к ошибкам.",
        },
        money: {
          title: "Деньги утекают незаметно",
          text:
            "Реклама работает, заявки идут, но из-за слабой обработки, хаоса в учёте и лишних сервисов бизнес не видит реальную картину.",
        },
      },
      summary: [
        "Первый шаг — разобрать путь клиента: от клика по рекламе до заявки,",
        "ответа менеджера, CRM, повторного касания и финального результата.",
      ],
      cta: "Разобрать мой процесс",
    },
    flow: {
      eyebrow: "Flow",
      title: "Как я это решаю",
      lead:
        "Выстраиваю путь заявки так, чтобы клиент не терялся, данные попадали в нужные сервисы, а команда видела понятный процесс.",
      hint: "листайте →",
      steps: {
        ads: {
          title: "Реклама",
          text: "Приводим целевой трафик на понятный оффер.",
        },
        landing: {
          title: "Лендинг",
          text: "Объясняем услугу, снимаем сомнения и ведём к заявке.",
        },
        form: {
          title: "Форма",
          text: "Собираем контакт и ключевые данные без лишних шагов.",
        },
        systems: {
          title: "Telegram / CRM / Google Sheets",
          text: "Передаём заявку туда, где с ней удобно работать.",
        },
        processing: {
          title: "Обработка заявки",
          text: "Менеджер получает контекст, напоминания и следующий шаг.",
        },
      },
      summary: "Так заявка не просто приходит — она попадает в систему.",
    },
    portfolio: {
      eyebrow: "Portfolio",
      title: "Портфолио",
      lead:
        "Несколько примеров лендингов и automation-систем, которые показывают мой подход: структура, логика, визуал и практическая польза для бизнеса.",
      cta: "Смотреть проект",
      liveCta: "Открыть сайт",
    },
    about: {
      eyebrow: "ABOUT / ОБО МНЕ",
      title: "Я соединяю лендинги, автоматизацию и бизнес-логику",
      leadOne:
        "Я смотрю на сайт не только как на визуальный экран, а как на путь клиента: от первого касания и оффера до заявки, обработки обращения и следующего шага.",
      leadTwo:
        "Опыт в продажах помогает видеть, где человек сомневается, что мешает оставить заявку и какие блоки должны работать на доверие, CTA и понятную структуру предложения.",
      leadThree:
        "А автоматизация через n8n, Make, Telegram, CRM, Google Sheets, API и базы данных помогает убрать ручную рутину: заявки быстрее попадают в работу, данные не теряются, а процессы становятся прозрачнее.",
      cards: {
        sales: {
          title: "Sales mindset",
          text: "Собираю структуру вокруг оффера, возражений, CTA и пути клиента.",
        },
        automation: {
          title: "Automation logic",
          text:
            "Продумываю, куда попадает заявка, кто её обрабатывает и какие данные нужно передать дальше.",
        },
        wp: {
          title: "WordPress-ready structure",
          text: "Делаю секции и тексты так, чтобы сайт было проще перенести и редактировать дальше.",
        },
      },
      skillsEyebrow: "Skills",
      skillsTitle: "Skills",
      skillsLead:
        "Основной фокус — лендинги, заявки, автоматизация и рабочие процессы. HTML / CSS / JavaScript использую как техническую основу для реализации.",
      skills: {
        strategy: "Landing page strategy",
        wp: "WordPress-ready structure",
        n8n: "n8n",
        make: "Make",
        telegram: "Telegram bots",
        api: "API integrations",
        sheets: "Google Sheets",
        notion: "Notion",
        crm: "CRM integrations",
        databases: "Databases",
        ai: "AI automation",
        codex: "Codex",
        claude: "Claude Code",
        foundation: "HTML / CSS / JavaScript",
      },
      visualCardOneTitle: "Lead path",
      visualCardOneText: "Оффер → заявка",
      visualCardTwoTitle: "AI flow",
      visualCardTwoText: "n8n · Make · API",
    },
    workProcess: {
      eyebrow: "PROCESS / ЭТАПЫ РАБОТЫ",
      title: "От идеи до готового решения — по понятным этапам",
      lead:
        "Я не начинаю с хаотичной разработки. Сначала разбираю задачу, выстраиваю логику, потом собираю сайт, автоматизацию или связку инструментов под конкретный бизнес-процесс.",
      steps: {
        discovery: {
          title: "Разбор задачи",
          text:
            "Понимаем, что нужно бизнесу: лендинг, автоматизация, связка сервисов или улучшение текущего процесса.",
        },
        structure: {
          title: "Структура и логика",
          text:
            "Определяем путь клиента, ключевые блоки, CTA, данные, сервисы и точки автоматизации.",
        },
        prototype: {
          title: "Прототип / дизайн-направление",
          text:
            "Фиксируем визуальный стиль, структуру секций, референсы и удобство для desktop/mobile.",
        },
        development: {
          title: "Разработка",
          text:
            "Собираю сайт или workflow аккуратно, с чистой структурой, адаптивом и будущей возможностью переноса в WordPress.",
        },
        integrations: {
          title: "Интеграции и автоматизация",
          text:
            "Подключаю формы, Telegram, Google Sheets, CRM, API, n8n / Make или другие нужные сервисы.",
        },
        launch: {
          title: "Тестирование и запуск",
          text: "Проверяем мобильную версию, формы, скорость, сценарии заявок и готовность к рекламе.",
        },
      },
    },
    contact: {
      eyebrow: "CONTACT / СВЯЗЬ",
      title: "Есть задача? Давайте разберём, как её лучше решить",
      lead:
        "Опишите коротко, что нужно: лендинг, автоматизация, интеграция сервисов или улучшение текущего процесса. Я посмотрю задачу и предложу понятный следующий шаг.",
      modalTitle: "Обсудить проект",
      modalClose: "Закрыть форму",
      directText: "Можно не заполнять форму — просто напишите мне напрямую.",
      telegram: "Написать в Telegram",
      whatsapp: "Написать в WhatsApp",
      email: "Email",
      form: {
        name: "Имя",
        namePlaceholder: "",
        contact: "Email или Telegram",
        contactPlaceholder: "",
        type: "Что нужно сделать?",
        typePlaceholder: "Выберите вариант",
        options: {
          landing: "Лендинг",
          automation: "Автоматизация",
          integration: "Интеграция сервисов",
          consultation: "Консультация",
          other: "Другое",
        },
        message: "Краткое описание задачи — необязательно",
        messagePlaceholder: "",
        privacyText: "Я согласен с обработкой данных и",
        privacyLink: "политикой\u00a0конфиденциальности.",
        submit: "Отправить заявку",
        success: "Спасибо! Ваша заявка отправлена. Скоро я свяжусь с вами.",
      },
    },
    footer: {
      note: "Solution studio — лендинги, AI-автоматизация и бизнес-процессы.",
      privacy: "Политика конфиденциальности",
    },
    privacy: {
      metaTitle: "Политика конфиденциальности | Solution studio",
      metaDescription: "Политика конфиденциальности Solution studio для формы заявки и прямых каналов связи.",
      back: "Вернуться к сайту",
      eyebrow: "PRIVACY POLICY",
      title: "Политика конфиденциальности",
      lead:
        "Эта страница кратко объясняет, какие данные могут быть переданы через форму заявки и прямые каналы связи Solution studio.",
      sections: {
        data: {
          title: "Какие данные могут передаваться",
          text:
            "Через форму пользователь может передать имя, email или Telegram, тип задачи и короткое описание проекта. Эти данные нужны только для ответа на запрос.",
        },
        use: {
          title: "Как используются данные",
          text:
            "Данные используются, чтобы связаться с пользователем, уточнить задачу и предложить понятный следующий шаг по лендингу, автоматизации или интеграции.",
        },
        channels: {
          title: "Каналы связи",
          text:
            "Пользователь может написать напрямую в Telegram, WhatsApp или на email. При переходе в эти сервисы действуют их собственные правила обработки данных.",
        },
        storage: {
          title: "Хранение и будущие интеграции",
          text:
            "Сейчас форма работает как frontend-only подготовка. После подключения backend или WordPress заявки могут отправляться в email, Telegram, CRM или Google Sheets в зависимости от выбранной настройки.",
        },
        rights: {
          title: "Вопросы и удаление данных",
          text:
            "Если нужно уточнить, изменить или удалить переданную информацию, можно написать на email hello@example.com.",
        },
      },
    },
    casePage: {
      back: "Назад к портфолио",
      projectType: "Тип проекта",
      what: "Что это за проект",
      task: "Для кого / какая задача",
      work: "Что было сделано",
      gallery: "Галерея скриншотов",
      desktopGallery: "Desktop gallery",
      mobileGallery: "Mobile gallery",
      noScreens: "Для этого формата скриншотов в материалах нет.",
      stack: "Инструменты / stack",
      value: "Что показывает этот кейс",
      ctaTitle: "Хотите похожее решение?",
      ctaText:
        "Можно разобрать вашу задачу, понять путь заявки или рутины и собрать понятную структуру лендинга или автоматизации.",
      ctaPrimary: "Обсудить проект",
      liveSite: "Открыть сайт",
      contacts: "Telegram / WhatsApp / Email",
      prevSlide: "Предыдущий слайд",
      nextSlide: "Следующий слайд",
      openImage: "Открыть скриншот",
      closePreview: "Закрыть просмотр",
      prevImage: "Предыдущее изображение",
      nextImage: "Следующее изображение",
      notFoundTitle: "Проект не найден",
      notFoundText: "Вернитесь в портфолио и выберите один из доступных кейсов.",
    },
    meta: {
      title: "Solution studio | Лендинги и AI-автоматизации",
      description:
        "Pavlo помогает бизнесу запускать продающие лендинги и автоматизировать процессы через AI, n8n, Make, CRM, Telegram, Google Sheets, API и базы данных.",
    },
  },
  ua: {
    nav: {
      services: "Послуги",
      portfolio: "Портфоліо",
      process: "Етапи",
      about: "Про мене",
      contacts: "Контакти",
      cta: "Обговорити проєкт",
    },
    hero: {
      eyebrow: "Pavlo · landing pages & AI automation",
      title: ["Лендінги та AI-автоматизації", "для заявок, процесів", "і зростання."],
      lead:
        "Створюю посадкові сторінки, поєдную сервіси та прибираю ручну рутину через n8n, Make, Telegram, CRM, Google Sheets, API і бази даних.",
      primaryCta: "Обговорити проєкт",
      secondaryCta: "Подивитись роботи",
      pointOne: "Стратегія лендінгу під заявки та рекламу",
      pointTwo: "Автоматизація таблиць, CRM, месенджерів і API",
      pointThree: "WordPress-ready структура для майбутнього перенесення",
      cardOneTitle: "AI workflows",
      cardOneText: "n8n · Make · API",
      cardTwoTitle: "Lead systems",
      cardTwoText: "Landing · CRM · Telegram",
      cardThreeTitle: "Data flow",
      cardThreeText: "Sheets · Notion · Databases",
    },
    services: {
      eyebrow: "Services",
      title: "З якими задачами я допомагаю",
      lead:
        "Допомагаю зібрати зрозумілу систему: від першого кліку по рекламі до заявки, обробки даних і подальшого розвитку сайту.",
      more: "Що це?",
      cards: {
        landing: {
          title: "Лендінги під заявки",
          text: "Посадкові сторінки для реклами, тесту ідеї, послуги або продукту.",
          explain:
            "Односторінкові сайти для реклами, продажу послуги, тесту ідеї або особистого портфоліо. Допомагають швидко пояснити пропозицію й отримати заявку.",
        },
        automation: {
          title: "AI-автоматизація",
          text: "Workflow через n8n / Make для рутини, сповіщень, заявок і даних.",
          explain:
            "Сценарії, які беруть рутинні дії на себе: обробка заявок, сповіщення, звіти, таблиці, контент або робота з клієнтськими даними.",
        },
        integrations: {
          title: "Інтеграції сервісів",
          text: "Telegram, WhatsApp, CRM, Google Sheets і Notion в одній логіці.",
          explain:
            "Поєдную Telegram, WhatsApp, CRM, Google Sheets, Notion та інші інструменти в одну зрозумілу систему, щоб дані не губилися.",
        },
        api: {
          title: "API-зв'язки",
          text: "Поєдную інструменти, коли стандартної інтеграції вже недостатньо.",
          explain:
            "API допомагає різним сервісам обмінюватися даними. Наприклад, можна зв'язати Google Sheets, AI, Telegram і CRM в один робочий процес.",
        },
        data: {
          title: "Дані та таблиці",
          text: "Збір, розподіл, підрахунки й контроль даних у таблицях і базах.",
          explain:
            "Налаштовую збір, розподіл і обробку даних у таблицях або базах, щоб менше рахувати вручну й знизити ризик помилок.",
        },
        wp: {
          title: "WordPress-ready",
          text: "Структура секцій і контенту, яку простіше перенести в тему WordPress.",
          explain:
            "Будую структуру сайту так, щоб пізніше її було простіше перенести в WordPress і зручно редагувати тексти, блоки та форми.",
        },
      },
    },
    pain: {
      eyebrow: "Process leaks",
      title: "Де бізнес втрачає заявки, час і гроші",
      lead:
        "Часто проблема не в рекламі й не в продукті. Клієнти губляться між формою, месенджерами, таблицями, менеджерами та ручними процесами.",
      items: {
        lost: {
          title: "Заявки губляться",
          text:
            "Клієнт залишив заявку, але менеджер відповів пізно або забув повернутися. Без системи частина звернень просто зникає.",
        },
        speed: {
          title: "Повільна реакція",
          text:
            "Якщо клієнт довго чекає відповіді, він іде до конкурента. Швидкість першого контакту напряму впливає на шанс закрити угоду.",
        },
        messengers: {
          title: "Хаос у месенджерах",
          text:
            "Листування ведеться в особистих Telegram або WhatsApp. При зміні менеджера губиться історія спілкування й клієнтська база.",
        },
        followup: {
          title: "Немає повторних дотиків",
          text:
            "Клієнт сказав “я подумаю” — і угода зависла. Без задач і нагадувань теплі заявки не доходять до результату.",
        },
        manual: {
          title: "Ручна робота забирає години",
          text:
            "Дані переносяться з чатів у таблиці, з таблиць у CRM, з CRM у звіти. Це довго й часто призводить до помилок.",
        },
        money: {
          title: "Гроші витікають непомітно",
          text:
            "Реклама працює, заявки йдуть, але через слабку обробку, хаос в обліку й зайві сервіси бізнес не бачить реальну картину.",
        },
      },
      summary: [
        "Перший крок — розібрати шлях клієнта: від кліку по рекламі до заявки,",
        "відповіді менеджера, CRM, повторного дотику й фінального результату.",
      ],
      cta: "Розібрати мій процес",
    },
    flow: {
      eyebrow: "Flow",
      title: "Як я це вирішую",
      lead:
        "Вибудовую шлях заявки так, щоб клієнт не губився, дані потрапляли в потрібні сервіси, а команда бачила зрозумілий процес.",
      hint: "гортайте →",
      steps: {
        ads: {
          title: "Реклама",
          text: "Приводимо цільовий трафік на зрозумілий офер.",
        },
        landing: {
          title: "Лендінг",
          text: "Пояснюємо послугу, знімаємо сумніви й ведемо до заявки.",
        },
        form: {
          title: "Форма",
          text: "Збираємо контакт і ключові дані без зайвих кроків.",
        },
        systems: {
          title: "Telegram / CRM / Google Sheets",
          text: "Передаємо заявку туди, де з нею зручно працювати.",
        },
        processing: {
          title: "Обробка заявки",
          text: "Менеджер отримує контекст, нагадування й наступний крок.",
        },
      },
      summary: "Так заявка не просто приходить — вона потрапляє в систему.",
    },
    portfolio: {
      eyebrow: "Portfolio",
      title: "Портфоліо",
      lead:
        "Кілька прикладів лендінгів та automation-систем, які показують мій підхід: структура, логіка, візуал і практична користь для бізнесу.",
      cta: "Дивитись проєкт",
      liveCta: "Відкрити сайт",
    },
    about: {
      eyebrow: "ABOUT / ПРО МЕНЕ",
      title: "Я поєдную лендінги, автоматизацію та бізнес-логіку",
      leadOne:
        "Я дивлюся на сайт не лише як на візуальний екран, а як на шлях клієнта: від першого контакту й офера до заявки, обробки звернення та наступного кроку.",
      leadTwo:
        "Досвід у продажах допомагає бачити, де людина сумнівається, що заважає залишити заявку і які блоки мають працювати на довіру, CTA та зрозумілу структуру пропозиції.",
      leadThree:
        "А автоматизація через n8n, Make, Telegram, CRM, Google Sheets, API і бази даних допомагає прибрати ручну рутину: заявки швидше потрапляють у роботу, дані не губляться, а процеси стають прозорішими.",
      cards: {
        sales: {
          title: "Sales mindset",
          text: "Збираю структуру навколо офера, заперечень, CTA і шляху клієнта.",
        },
        automation: {
          title: "Automation logic",
          text:
            "Продумую, куди потрапляє заявка, хто її обробляє і які дані потрібно передати далі.",
        },
        wp: {
          title: "WordPress-ready structure",
          text: "Роблю секції та тексти так, щоб сайт було простіше перенести й редагувати далі.",
        },
      },
      skillsEyebrow: "Skills",
      skillsTitle: "Skills",
      skillsLead:
        "Основний фокус — лендінги, заявки, автоматизація та робочі процеси. HTML / CSS / JavaScript використовую як технічну основу для реалізації.",
      skills: {
        strategy: "Landing page strategy",
        wp: "WordPress-ready structure",
        n8n: "n8n",
        make: "Make",
        telegram: "Telegram bots",
        api: "API integrations",
        sheets: "Google Sheets",
        notion: "Notion",
        crm: "CRM integrations",
        databases: "Databases",
        ai: "AI automation",
        codex: "Codex",
        claude: "Claude Code",
        foundation: "HTML / CSS / JavaScript",
      },
      visualCardOneTitle: "Lead path",
      visualCardOneText: "Офер → заявка",
      visualCardTwoTitle: "AI flow",
      visualCardTwoText: "n8n · Make · API",
    },
    workProcess: {
      eyebrow: "PROCESS / ЕТАПИ РОБОТИ",
      title: "Від ідеї до готового рішення — зрозумілими етапами",
      lead:
        "Я не починаю з хаотичної розробки. Спочатку розбираю задачу, вибудовую логіку, а потім збираю сайт, автоматизацію або зв'язку інструментів під конкретний бізнес-процес.",
      steps: {
        discovery: {
          title: "Розбір задачі",
          text:
            "Розуміємо, що потрібно бізнесу: лендінг, автоматизація, зв'язка сервісів або покращення поточного процесу.",
        },
        structure: {
          title: "Структура і логіка",
          text:
            "Визначаємо шлях клієнта, ключові блоки, CTA, дані, сервіси й точки автоматизації.",
        },
        prototype: {
          title: "Прототип / дизайн-напрям",
          text:
            "Фіксуємо візуальний стиль, структуру секцій, референси та зручність для desktop/mobile.",
        },
        development: {
          title: "Розробка",
          text:
            "Збираю сайт або workflow акуратно, з чистою структурою, адаптивом і майбутньою можливістю перенесення в WordPress.",
        },
        integrations: {
          title: "Інтеграції та автоматизація",
          text:
            "Підключаю форми, Telegram, Google Sheets, CRM, API, n8n / Make або інші потрібні сервіси.",
        },
        launch: {
          title: "Тестування і запуск",
          text: "Перевіряємо мобільну версію, форми, швидкість, сценарії заявок і готовність до реклами.",
        },
      },
    },
    contact: {
      eyebrow: "CONTACT / ЗВ'ЯЗОК",
      title: "Є задача? Давайте розберемо, як її краще вирішити",
      lead:
        "Опишіть коротко, що потрібно: лендінг, автоматизація, інтеграція сервісів або покращення поточного процесу. Я перегляну задачу й запропоную зрозумілий наступний крок.",
      modalTitle: "Обговорити проєкт",
      modalClose: "Закрити форму",
      directText: "Можна не заповнювати форму — просто напишіть мені напряму.",
      telegram: "Написати в Telegram",
      whatsapp: "Написати в WhatsApp",
      email: "Email",
      form: {
        name: "Ім'я",
        namePlaceholder: "",
        contact: "Email або Telegram",
        contactPlaceholder: "",
        type: "Що потрібно зробити?",
        typePlaceholder: "Оберіть варіант",
        options: {
          landing: "Лендінг",
          automation: "Автоматизація",
          integration: "Інтеграція сервісів",
          consultation: "Консультація",
          other: "Інше",
        },
        message: "Короткий опис задачі — необов'язково",
        messagePlaceholder: "",
        privacyText: "Я погоджуюсь з обробкою даних і",
        privacyLink: "політикою конфіденційності.",
        submit: "Надіслати заявку",
        success: "Дякую! Вашу заявку надіслано. Я скоро зв’яжуся з вами.",
      },
    },
    footer: {
      note: "Solution studio — лендінги, AI-автоматизація та бізнес-процеси.",
      privacy: "Політика конфіденційності",
    },
    privacy: {
      metaTitle: "Політика конфіденційності | Solution studio",
      metaDescription: "Політика конфіденційності Solution studio для форми заявки та прямих каналів зв'язку.",
      back: "Повернутися до сайту",
      eyebrow: "PRIVACY POLICY",
      title: "Політика конфіденційності",
      lead:
        "Ця сторінка коротко пояснює, які дані можуть бути передані через форму заявки та прямі канали зв'язку Solution studio.",
      sections: {
        data: {
          title: "Які дані можуть передаватися",
          text:
            "Через форму користувач може передати ім'я, email або Telegram, тип задачі та короткий опис проєкту. Ці дані потрібні тільки для відповіді на запит.",
        },
        use: {
          title: "Як використовуються дані",
          text:
            "Дані використовуються, щоб зв'язатися з користувачем, уточнити задачу та запропонувати зрозумілий наступний крок щодо лендінгу, автоматизації або інтеграції.",
        },
        channels: {
          title: "Канали зв'язку",
          text:
            "Користувач може написати напряму в Telegram, WhatsApp або на email. Після переходу в ці сервіси діють їхні власні правила обробки даних.",
        },
        storage: {
          title: "Зберігання та майбутні інтеграції",
          text:
            "Зараз форма працює як frontend-only підготовка. Після підключення backend або WordPress заявки можуть надсилатися в email, Telegram, CRM або Google Sheets залежно від обраного налаштування.",
        },
        rights: {
          title: "Питання та видалення даних",
          text:
            "Якщо потрібно уточнити, змінити або видалити передану інформацію, можна написати на email hello@example.com.",
        },
      },
    },
    casePage: {
      back: "Назад до портфоліо",
      projectType: "Тип проєкту",
      what: "Що це за проєкт",
      task: "Для кого / яка задача",
      work: "Що було зроблено",
      gallery: "Галерея скриншотів",
      desktopGallery: "Desktop gallery",
      mobileGallery: "Mobile gallery",
      noScreens: "Для цього формату скриншотів у матеріалах немає.",
      stack: "Інструменти / stack",
      value: "Що показує цей кейс",
      ctaTitle: "Хочете схоже рішення?",
      ctaText:
        "Можна розібрати вашу задачу, зрозуміти шлях заявки або рутини та зібрати зрозумілу структуру лендінгу чи автоматизації.",
      ctaPrimary: "Обговорити проєкт",
      liveSite: "Відкрити сайт",
      contacts: "Telegram / WhatsApp / Email",
      prevSlide: "Попередній слайд",
      nextSlide: "Наступний слайд",
      openImage: "Відкрити скриншот",
      closePreview: "Закрити перегляд",
      prevImage: "Попереднє зображення",
      nextImage: "Наступне зображення",
      notFoundTitle: "Проєкт не знайдено",
      notFoundText: "Поверніться в портфоліо та виберіть один із доступних кейсів.",
    },
    meta: {
      title: "Solution studio | Лендінги та AI-автоматизації",
      description:
        "Pavlo допомагає бізнесу запускати продаючі лендінги та автоматизувати процеси через AI, n8n, Make, CRM, Telegram, Google Sheets, API і бази даних.",
    },
  },
  en: {
    nav: {
      services: "Services",
      portfolio: "Portfolio",
      process: "Process",
      about: "About",
      contacts: "Contacts",
      cta: "Discuss project",
    },
    hero: {
      eyebrow: "Pavlo · landing pages & AI automation",
      title: "Landing pages and AI automations for leads, workflows and growth.",
      lead:
        "I build landing pages, connect services and remove repetitive work with n8n, Make, Telegram, CRM, Google Sheets, API and databases.",
      primaryCta: "Discuss project",
      secondaryCta: "See work",
      pointOne: "Landing strategy for ads and qualified leads",
      pointTwo: "Automation for sheets, CRM, messengers and API",
      pointThree: "WordPress-ready structure for future migration",
      cardOneTitle: "AI workflows",
      cardOneText: "n8n · Make · API",
      cardTwoTitle: "Lead systems",
      cardTwoText: "Landing · CRM · Telegram",
      cardThreeTitle: "Data flow",
      cardThreeText: "Sheets · Notion · Databases",
    },
    services: {
      eyebrow: "Services",
      title: "Tasks I help with",
      lead:
        "I help build a clear system: from the first ad click to the lead, data processing and future website growth.",
      more: "What is it?",
      cards: {
        landing: {
          title: "Landing pages for leads",
          text: "Focused pages for ads, idea validation, services and products.",
          explain:
            "One-page websites for ads, selling a service, testing an idea or presenting a personal portfolio. They explain the offer fast and help get a lead.",
        },
        automation: {
          title: "AI automation",
          text: "Workflows with n8n / Make for repetitive tasks, alerts, leads and data.",
          explain:
            "Scenarios that take routine actions off your hands: lead processing, alerts, reports, sheets, content or work with customer data.",
        },
        integrations: {
          title: "Service integrations",
          text: "Telegram, WhatsApp, CRM, Google Sheets and Notion in one clear logic.",
          explain:
            "I connect Telegram, WhatsApp, CRM, Google Sheets, Notion and other tools into one clear system so data does not get lost.",
        },
        api: {
          title: "API connections",
          text: "I connect tools when a standard integration is no longer enough.",
          explain:
            "API lets different services exchange data. For example, Google Sheets, AI, Telegram and CRM can work as one process.",
        },
        data: {
          title: "Data and sheets",
          text: "Collecting, routing, calculating and checking data in sheets and databases.",
          explain:
            "I set up data collection, routing and processing in sheets or databases, so there is less manual counting and fewer mistakes.",
        },
        wp: {
          title: "WordPress-ready",
          text: "Section and content structure that is easier to migrate into a WordPress theme.",
          explain:
            "I build the site structure so it can later move to WordPress more easily, with editable texts, sections and forms.",
        },
      },
    },
    pain: {
      eyebrow: "Process leaks",
      title: "Where business loses leads, time and money",
      lead:
        "Often the problem is not the ads or the product. Clients get lost between the form, messengers, sheets, managers and manual processes.",
      items: {
        lost: {
          title: "Leads get lost",
          text:
            "A client leaves a request, but the manager replies late or forgets to return. Without a system, some inquiries simply disappear.",
        },
        speed: {
          title: "Slow response",
          text:
            "If a client waits too long, they go to a competitor. First-contact speed directly affects the chance to close a deal.",
        },
        messengers: {
          title: "Messenger chaos",
          text:
            "Conversations happen in personal Telegram or WhatsApp chats. When a manager changes, the history and client base are lost.",
        },
        followup: {
          title: "No follow-ups",
          text:
            "The client says “I will think about it” and the deal freezes. Without tasks and reminders, warm leads do not reach a result.",
        },
        manual: {
          title: "Manual work takes hours",
          text:
            "Data moves from chats to sheets, from sheets to CRM, from CRM to reports. It is slow and often creates mistakes.",
        },
        money: {
          title: "Money leaks quietly",
          text:
            "Ads work and leads arrive, but weak processing, messy tracking and extra tools hide the real picture from the business.",
        },
      },
      summary: [
        "The first step is to map the client path: from ad click to lead,",
        "manager response, CRM, follow-up and final result.",
      ],
      cta: "Review my process",
    },
    flow: {
      eyebrow: "Flow",
      title: "How I solve it",
      lead:
        "I build the lead path so the client is not lost, data reaches the right tools and the team sees a clear process.",
      hint: "swipe →",
      steps: {
        ads: {
          title: "Ads",
          text: "Bring targeted traffic to a clear offer.",
        },
        landing: {
          title: "Landing",
          text: "Explain the service, remove doubts and guide the visitor to a lead.",
        },
        form: {
          title: "Form",
          text: "Collect contact and key details without extra steps.",
        },
        systems: {
          title: "Telegram / CRM / Google Sheets",
          text: "Send the lead where it is convenient to work with it.",
        },
        processing: {
          title: "Lead processing",
          text: "The manager gets context, reminders and the next step.",
        },
      },
      summary: "So the lead does not just arrive — it enters the system.",
    },
    portfolio: {
      eyebrow: "Portfolio",
      title: "Portfolio",
      lead:
        "A few examples of landing pages and automation systems that show my approach: structure, logic, visuals and practical business value.",
      cta: "View project",
      liveCta: "Open live site",
    },
    about: {
      eyebrow: "ABOUT",
      title: "I connect landing pages, automation and business logic",
      leadOne:
        "I look at a website not only as a visual screen, but as a client path: from the first touch and offer to the lead, request processing and the next step.",
      leadTwo:
        "Sales experience helps me see where a person hesitates, what blocks a lead and which sections should build trust, CTA logic and a clear offer structure.",
      leadThree:
        "Automation with n8n, Make, Telegram, CRM, Google Sheets, API and databases helps remove manual routine: leads move into work faster, data is not lost and processes become clearer.",
      cards: {
        sales: {
          title: "Sales mindset",
          text: "I build the structure around the offer, objections, CTA and client path.",
        },
        automation: {
          title: "Automation logic",
          text:
            "I think through where the lead goes, who handles it and what data should move to the next step.",
        },
        wp: {
          title: "WordPress-ready structure",
          text: "I shape sections and content so the site is easier to migrate and edit later.",
        },
      },
      skillsEyebrow: "Skills",
      skillsTitle: "Skills",
      skillsLead:
        "The main focus is landing pages, leads, automation and workflows. HTML / CSS / JavaScript are the technical foundation for implementation.",
      skills: {
        strategy: "Landing page strategy",
        wp: "WordPress-ready structure",
        n8n: "n8n",
        make: "Make",
        telegram: "Telegram bots",
        api: "API integrations",
        sheets: "Google Sheets",
        notion: "Notion",
        crm: "CRM integrations",
        databases: "Databases",
        ai: "AI automation",
        codex: "Codex",
        claude: "Claude Code",
        foundation: "HTML / CSS / JavaScript",
      },
      visualCardOneTitle: "Lead path",
      visualCardOneText: "Offer → lead",
      visualCardTwoTitle: "AI flow",
      visualCardTwoText: "n8n · Make · API",
    },
    workProcess: {
      eyebrow: "PROCESS",
      title: "From idea to finished solution in clear stages",
      lead:
        "I do not start with chaotic development. First I clarify the task and build the logic, then I create the website, automation or tool connection around a specific business process.",
      steps: {
        discovery: {
          title: "Task discovery",
          text:
            "We understand what the business needs: a landing page, automation, service connection or improvement of the current process.",
        },
        structure: {
          title: "Structure and logic",
          text:
            "We define the client path, key sections, CTA, data, services and automation points.",
        },
        prototype: {
          title: "Prototype / design direction",
          text:
            "We fix the visual style, section structure, references and usability for desktop/mobile.",
        },
        development: {
          title: "Development",
          text:
            "I build the website or workflow carefully, with clean structure, responsive layout and future WordPress migration in mind.",
        },
        integrations: {
          title: "Integrations and automation",
          text:
            "I connect forms, Telegram, Google Sheets, CRM, API, n8n / Make or other required services.",
        },
        launch: {
          title: "Testing and launch",
          text: "We check mobile, forms, speed, lead scenarios and readiness for advertising.",
        },
      },
    },
    contact: {
      eyebrow: "CONTACT",
      title: "Have a task? Let’s find the best way to solve it",
      lead:
        "Briefly describe what you need: a landing page, automation, service integration or improvement of an existing process. I will review the task and suggest a clear next step.",
      modalTitle: "Discuss project",
      modalClose: "Close form",
      directText: "You can skip the form and message me directly.",
      telegram: "Message on Telegram",
      whatsapp: "Message on WhatsApp",
      email: "Email",
      form: {
        name: "Name",
        namePlaceholder: "",
        contact: "Email or Telegram",
        contactPlaceholder: "",
        type: "What needs to be done?",
        typePlaceholder: "Choose an option",
        options: {
          landing: "Landing page",
          automation: "Automation",
          integration: "Service integration",
          consultation: "Consultation",
          other: "Other",
        },
        message: "Short task description — optional",
        messagePlaceholder: "",
        privacyText: "I agree to data processing and the",
        privacyLink: "Privacy Policy.",
        submit: "Send request",
        success: "Thank you! Your request has been sent. I’ll contact you soon.",
      },
    },
    footer: {
      note: "Solution studio — landing pages, AI automation and business processes.",
      privacy: "Privacy Policy",
    },
    privacy: {
      metaTitle: "Privacy Policy | Solution studio",
      metaDescription: "Solution studio Privacy Policy for the contact form and direct communication channels.",
      back: "Back to site",
      eyebrow: "PRIVACY POLICY",
      title: "Privacy Policy",
      lead:
        "This page briefly explains what data may be shared through the request form and direct communication channels of Solution studio.",
      sections: {
        data: {
          title: "What data may be shared",
          text:
            "Through the form, a user may share their name, email or Telegram, task type and a short project description. This data is used only to reply to the request.",
        },
        use: {
          title: "How the data is used",
          text:
            "The data is used to contact the user, clarify the task and suggest a clear next step for a landing page, automation or integration.",
        },
        channels: {
          title: "Contact channels",
          text:
            "A user can contact me directly via Telegram, WhatsApp or email. When moving to these services, their own data processing rules apply.",
        },
        storage: {
          title: "Storage and future integrations",
          text:
            "The form currently works as a frontend-only preparation. After backend or WordPress integration, requests may be sent to email, Telegram, CRM or Google Sheets depending on the selected setup.",
        },
        rights: {
          title: "Questions and data removal",
          text:
            "To clarify, update or delete submitted information, contact me by email at hello@example.com.",
        },
      },
    },
    casePage: {
      back: "Back to portfolio",
      projectType: "Project type",
      what: "What this project is",
      task: "Audience / task",
      work: "What was done",
      gallery: "Screenshot gallery",
      desktopGallery: "Desktop gallery",
      mobileGallery: "Mobile gallery",
      noScreens: "No screenshots for this format are available in the project materials.",
      stack: "Tools / stack",
      value: "What this case shows",
      ctaTitle: "Want a similar solution?",
      ctaText:
        "We can map your task, the lead path or repetitive workflow and build a clear landing page or automation structure.",
      ctaPrimary: "Discuss project",
      liveSite: "Open live site",
      contacts: "Telegram / WhatsApp / Email",
      prevSlide: "Previous slide",
      nextSlide: "Next slide",
      openImage: "Open screenshot",
      closePreview: "Close preview",
      prevImage: "Previous image",
      nextImage: "Next image",
      notFoundTitle: "Project not found",
      notFoundText: "Go back to the portfolio and choose one of the available cases.",
    },
    meta: {
      title: "Solution studio | Landing pages and AI automation",
      description:
        "Pavlo helps businesses launch conversion-focused landing pages and automate processes with AI, n8n, Make, CRM, Telegram, Google Sheets, API and databases.",
    },
  },
};

const contactLinks = {
  telegram: "https://t.me/your_handle",
  whatsapp: "https://wa.me/<WHATSAPP_NUMBER>",
  email: "mailto:hello@example.com",
};

const contactChannels = [
  { key: "telegram", label: "Telegram" },
  { key: "whatsapp", label: "WhatsApp" },
  { key: "email", label: "Email" },
];

const projects = [
  {
    slug: "ai-skills-course-landing",
    category: "Landing",
    liveUrl: "https://ai-skills.example.com/",
    cover: "portfolio/portfolio-landing AI-01/01-hero-desktop.png",
    coverOptimized: "assets/optimized/portfolio-ai-skills-cover.jpg",
    screens: {
      desktop: [
        "assets/optimized/cases/portfolio-landing-ai-01/01-hero-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/02-cover-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/03-section-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/04-section-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/05-cta-pakage-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/06-cta-desktop.jpg",
      ],
      mobile: [
        "assets/optimized/cases/portfolio-landing-ai-01/01-mobile-hero.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/02-mobile-menu-hero.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/03-mobile-section.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/04-cta-pakage-mobile.jpg",
        "assets/optimized/cases/portfolio-landing-ai-01/05-form-mobile-or-cta.jpg",
      ],
    },
    tags: ["Landing", "AI course", "RU / EN", "CTA", "FAQ"],
    content: {
      ru: {
        title: "AI Skills — лендинг онлайн-курса по работе с ИИ",
        summary:
          "Лендинг для образовательного продукта: оффер, программа, тарифы, FAQ и заявки на консультацию.",
        mini: "Показывает упаковку сложной AI-темы в понятную структуру продаж.",
        what:
          "Продающий лендинг для практического курса по использованию искусственного интеллекта в работе, бизнесе, обучении, контенте и автоматизации.",
        task:
          "Проект рассчитан на людей и команды, которым важно понять ценность курса, увидеть программу, сравнить тарифы и оставить заявку на консультацию.",
        work: [
          "Собрана логика страницы: проблема, решение, программа, тарифы, FAQ и финальный CTA.",
          "Продуманы несколько точек конверсии по странице и консультационный блок в первом экране.",
          "Показаны мобильные экраны и структура, которую удобно адаптировать под рекламный трафик.",
        ],
        value:
          "Кейс показывает, как сложную тему AI-обучения подать простым языком и довести посетителя до заявки без перегруза.",
      },
      ua: {
        title: "AI Skills — лендінг онлайн-курсу з роботи з ШІ",
        summary:
          "Лендінг для освітнього продукту: офер, програма, тарифи, FAQ і заявки на консультацію.",
        mini: "Показує пакування складної AI-теми у зрозумілу структуру продажу.",
        what:
          "Продаючий лендінг для практичного курсу з використання штучного інтелекту в роботі, бізнесі, навчанні, контенті та автоматизації.",
        task:
          "Проєкт розрахований на людей і команди, яким важливо зрозуміти цінність курсу, побачити програму, порівняти тарифи та залишити заявку.",
        work: [
          "Зібрана логіка сторінки: проблема, рішення, програма, тарифи, FAQ і фінальний CTA.",
          "Продумані кілька точок конверсії по сторінці та консультаційний блок у першому екрані.",
          "Показані мобільні екрани й структура, яку зручно адаптувати під рекламний трафік.",
        ],
        value:
          "Кейс показує, як складну тему AI-навчання подати простою мовою та довести відвідувача до заявки без перевантаження.",
      },
      en: {
        title: "AI Skills — landing page for an AI course",
        summary:
          "A landing page for an educational product: offer, program, pricing, FAQ and consultation request flow.",
        mini: "Shows how a complex AI topic can be packaged into a clear sales structure.",
        what:
          "A conversion-focused landing page for a practical course on using artificial intelligence in work, business, learning, content and automation.",
        task:
          "The page is built for people and teams who need to understand the course value, review the program, compare pricing and request a consultation.",
        work: [
          "Built the page logic: problem, solution, program, pricing, FAQ and final CTA.",
          "Planned several conversion points and a consultation block in the first screen.",
          "Prepared mobile screens and a structure that can work well with paid traffic.",
        ],
        value:
          "The case shows how to explain AI education in simple language and guide visitors toward a request without overload.",
      },
    },
  },
  {
    slug: "flowmind-ai-landing",
    category: "Landing",
    liveUrl: "https://flowmind.example.com/",
    cover: "portfolio/portfolio-landing-02/01-cover-desktop.png",
    coverOptimized: "assets/optimized/portfolio-flowmind-cover.jpg",
    screens: {
      desktop: [
        "assets/optimized/cases/portfolio-landing-02/01-cover-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-02/02-section-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-02/03-section-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-02/04-section-desktop.jpg",
        "assets/optimized/cases/portfolio-landing-02/05-form-desctop-cta.jpg",
      ],
      mobile: [
        "assets/optimized/cases/portfolio-landing-02/01-mobile-hero.jpg",
        "assets/optimized/cases/portfolio-landing-02/02-mobile-section.jpg",
        "assets/optimized/cases/portfolio-landing-02/menu-mobile-03.jpg",
        "assets/optimized/cases/portfolio-landing-02/04-mobile-section.jpg",
        "assets/optimized/cases/portfolio-landing-02/05-fullpage-mobile-preview.jpg",
        "assets/optimized/cases/portfolio-landing-02/06-form-mobile-or-cta.jpg",
      ],
    },
    tags: ["Landing", "B2B", "AI automation", "CRM", "API"],
    content: {
      ru: {
        title: "FlowMind AI — лендинг услуг AI‑автоматизации",
        summary:
          "B2B-лендинг, который объясняет автоматизацию через заявки, CRM, Telegram, Google Sheets, API и понятный бизнес-процесс.",
        mini: "Фокус на практической пользе автоматизации, а не на технологии ради технологии.",
        what:
          "Лендинг для продвижения услуг по автоматизации бизнес-процессов с помощью AI, CRM, Telegram, Google Sheets, API, почты и рабочих инструментов.",
        task:
          "Сайт ориентирован на малый и средний бизнес, где заявки, клиенты, таблицы, отчёты и повторяющиеся действия требуют более понятной системы.",
        work: [
          "Сформирована подача через бизнес-проблемы: потеря заявок, ручной перенос данных и отсутствие прозрачности.",
          "Показаны workflow-сценарии, интеграции и логика обработки заявки.",
          "Подготовлены desktop и mobile-экраны с CTA на аудит процесса.",
        ],
        value:
          "Кейс показывает, как объяснить AI-автоматизацию через понятный путь заявки и конкретные рабочие инструменты бизнеса.",
      },
      ua: {
        title: "FlowMind AI — лендінг послуг AI‑автоматизації",
        summary:
          "B2B-лендінг, який пояснює автоматизацію через заявки, CRM, Telegram, Google Sheets, API і зрозумілий бізнес-процес.",
        mini: "Фокус на практичній користі автоматизації, а не на технології заради технології.",
        what:
          "Лендінг для просування послуг автоматизації бізнес-процесів за допомогою AI, CRM, Telegram, Google Sheets, API, пошти й робочих інструментів.",
        task:
          "Сайт орієнтований на малий і середній бізнес, де заявки, клієнти, таблиці, звіти й повторювані дії потребують зрозумілішої системи.",
        work: [
          "Сформована подача через бізнес-проблеми: втрата заявок, ручне перенесення даних і відсутність прозорості.",
          "Показані workflow-сценарії, інтеграції та логіка обробки заявки.",
          "Підготовлені desktop і mobile-екрани з CTA на аудит процесу.",
        ],
        value:
          "Кейс показує, як пояснити AI-автоматизацію через зрозумілий шлях заявки та конкретні робочі інструменти бізнесу.",
      },
      en: {
        title: "FlowMind AI — landing page for AI automation services",
        summary:
          "A B2B landing page explaining automation through leads, CRM, Telegram, Google Sheets, API and a clear business process.",
        mini: "Focuses on practical automation value instead of technology for its own sake.",
        what:
          "A landing page for promoting business process automation with AI, CRM, Telegram, Google Sheets, API, email and everyday work tools.",
        task:
          "The site is aimed at small and mid-sized businesses where leads, clients, sheets, reports and repetitive work need a clearer system.",
        work: [
          "Structured the message around business problems: lost leads, manual data transfer and lack of visibility.",
          "Showed workflow scenarios, integrations and lead-processing logic.",
          "Prepared desktop and mobile screens with a process-audit CTA.",
        ],
        value:
          "The case shows how to explain AI automation through a clear lead path and real business tools.",
      },
    },
  },
  {
    slug: "crypto-wallet-monitoring",
    category: "Automation",
    cover: "portfolio/portfolio-automation-01/  01-workflow-overview.png",
    coverOptimized: "assets/optimized/portfolio-crypto-workflow-cover.jpg",
    screens: {
      desktop: [
        "assets/optimized/cases/portfolio-automation-01/01-workflow-overview.jpg",
        "assets/optimized/cases/portfolio-automation-01/02-workflow-overview.jpg",
      ],
      mobile: ["assets/optimized/cases/portfolio-automation-01/system-management-telegram.jpg"],
    },
    tags: ["Automation", "n8n", "Telegram", "Google Sheets", "AI"],
    content: {
      ru: {
        title: "Система мониторинга крипто-активности",
        summary:
          "Автоматизация ежедневно анализирует активность 10 кошельков, обновляет Google Sheets и отправляет рекомендации в Telegram.",
        mini: "Показывает связку анализа, рекомендаций, таблиц и управления через Telegram.",
        what:
          "Многофункциональная automation-система для отслеживания финансовой активности в криптовалютных кошельках и фиксации действий в таблицах.",
        task:
          "Задача — убрать ручную проверку данных, обновление таблиц и подготовку рекомендаций, оставив человеку финальный контроль решения.",
        work: [
          "Настроена логика ежедневного анализа активности по 10 кошелькам.",
          "Данные обновляются в 5 связанных Google Sheets таблицах.",
          "Telegram-бот отправляет сводку, принимает подтверждение или ручные корректировки.",
          "Второй workflow обрабатывает ручной, автоматический и полуавтоматический режим.",
        ],
        value:
          "Кейс показывает, как n8n, AI-анализ, Telegram и Google Sheets можно объединить в систему контроля, где данные не приходится собирать вручную.",
      },
      ua: {
        title: "Система моніторингу крипто-активності",
        summary:
          "Автоматизація щодня аналізує активність 10 гаманців, оновлює Google Sheets і надсилає рекомендації в Telegram.",
        mini: "Показує зв'язку аналізу, рекомендацій, таблиць і керування через Telegram.",
        what:
          "Багатофункціональна automation-система для відстеження фінансової активності в криптовалютних гаманцях і фіксації дій у таблицях.",
        task:
          "Задача — прибрати ручну перевірку даних, оновлення таблиць і підготовку рекомендацій, залишивши людині фінальний контроль рішення.",
        work: [
          "Налаштована логіка щоденного аналізу активності по 10 гаманцях.",
          "Дані оновлюються в 5 пов'язаних Google Sheets таблицях.",
          "Telegram-бот надсилає зведення, приймає підтвердження або ручні коригування.",
          "Другий workflow обробляє ручний, автоматичний і напівавтоматичний режим.",
        ],
        value:
          "Кейс показує, як n8n, AI-аналіз, Telegram і Google Sheets можна об'єднати в систему контролю, де дані не потрібно збирати вручну.",
      },
      en: {
        title: "Crypto activity monitoring system",
        summary:
          "An automation that analyzes activity across 10 wallets, updates Google Sheets and sends recommendations to Telegram.",
        mini: "Shows analysis, recommendations, sheets and Telegram control working together.",
        what:
          "A multi-step automation system for tracking financial activity in crypto wallets and recording actions in structured sheets.",
        task:
          "The goal was to reduce manual data checking, sheet updates and recommendation preparation while keeping the final decision with a person.",
        work: [
          "Set up daily activity analysis across 10 wallets.",
          "Updated data in 5 connected Google Sheets files.",
          "Telegram bot sends summaries and accepts confirmations or manual corrections.",
          "A second workflow handles manual, automatic and semi-automatic modes.",
        ],
        value:
          "The case shows how n8n, AI analysis, Telegram and Google Sheets can form a control system without collecting data manually.",
      },
    },
  },
  {
    slug: "content-monitoring-ai-workflow",
    category: "Automation",
    cover: "portfolio/portfolio-automation-02/  01-workflow-overview.png",
    coverOptimized: "assets/optimized/portfolio-content-workflow-cover.jpg",
    screens: {
      desktop: [
        "assets/optimized/cases/portfolio-automation-02/01-workflow-overview.jpg",
        "assets/optimized/cases/portfolio-automation-02/02-workflow-overview.jpg",
      ],
      mobile: ["assets/optimized/cases/portfolio-automation-02/system-management-telegram.jpg"],
    },
    tags: ["Automation", "AI Agent", "Telegram", "Google Sheets", "Content"],
    content: {
      ru: {
        title: "AI-система мониторинга контента и подготовки постов",
        summary:
          "Workflow собирает данные из выбранных источников, обрабатывает их AI-агентом, отправляет результат в Telegram и фиксирует историю в Google Sheets.",
        mini: "Пример автоматизации контента с человеческим подтверждением результата.",
        what:
          "Система из двух workflow: сбор информации из выбранных X / Twitter-источников, AI-обработка, отправка результата в Telegram и запись активности в Google Sheets.",
        task:
          "Подходит для личных и бизнес-каналов, где нужно регулярно отслеживать источники, отбирать идеи и готовить черновики публикаций.",
        work: [
          "Настроен ежедневный сбор информации из выбранных источников.",
          "AI-агент обрабатывает данные по заданным параметрам и готовит результат для публикации.",
          "Черновик приходит в Telegram, где его можно подтвердить или отправить на доработку.",
          "История работы и полученные данные фиксируются в Google Sheets.",
        ],
        value:
          "Кейс показывает, как автоматизировать мониторинг источников и подготовку контента, сохранив финальный контроль за человеком.",
      },
      ua: {
        title: "AI-система моніторингу контенту та підготовки постів",
        summary:
          "Workflow збирає дані з вибраних джерел, обробляє їх AI-агентом, надсилає результат у Telegram і фіксує історію в Google Sheets.",
        mini: "Приклад автоматизації контенту з людським підтвердженням результату.",
        what:
          "Система з двох workflow: збір інформації з вибраних X / Twitter-джерел, AI-обробка, надсилання результату в Telegram і запис активності в Google Sheets.",
        task:
          "Підходить для особистих і бізнес-каналів, де потрібно регулярно відстежувати джерела, відбирати ідеї й готувати чернетки публікацій.",
        work: [
          "Налаштований щоденний збір інформації з вибраних джерел.",
          "AI-агент обробляє дані за заданими параметрами й готує результат для публікації.",
          "Чернетка приходить у Telegram, де її можна підтвердити або відправити на доопрацювання.",
          "Історія роботи та отримані дані фіксуються в Google Sheets.",
        ],
        value:
          "Кейс показує, як автоматизувати моніторинг джерел і підготовку контенту, зберігши фінальний контроль за людиною.",
      },
      en: {
        title: "AI content monitoring and post-preparation system",
        summary:
          "A workflow collects data from selected sources, processes it with an AI agent, sends the result to Telegram and logs history in Google Sheets.",
        mini: "An example of content automation with human approval at the end.",
        what:
          "A two-workflow system: collecting information from selected X / Twitter sources, AI processing, Telegram delivery and Google Sheets logging.",
        task:
          "Useful for personal and business channels that need regular source monitoring, idea selection and publication draft preparation.",
        work: [
          "Set up daily information collection from selected sources.",
          "AI agent processes data by defined parameters and prepares a publication-ready draft.",
          "The draft arrives in Telegram, where it can be approved or sent for revision.",
          "Work history and collected data are logged in Google Sheets.",
        ],
        value:
          "The case shows how to automate source monitoring and content preparation while keeping final control with a person.",
      },
    },
  },
  {
    slug: "google-sheets-recalculation-workflow",
    category: "Automation",
    cover: "portfolio/portfolio-automation-03/  01-workflow-overview.png",
    coverOptimized: "assets/optimized/portfolio-sheets-workflow-cover.jpg",
    screens: {
      desktop: ["assets/optimized/cases/portfolio-automation-03/01-workflow-overview.jpg"],
      mobile: [],
    },
    tags: ["Automation", "Google Sheets", "Data", "Reports", "Workflow"],
    content: {
      ru: {
        title: "Google Sheets workflow для пересчёта и распределения данных",
        summary:
          "Простой workflow для ручного запуска пересчёта таблиц и распределения данных по нужным Google Sheets.",
        mini: "Показывает, что полезная автоматизация может быть компактной и практичной.",
        what:
          "Простой workflow, который запускается вручную, берёт данные из сводной таблицы и распределяет их по другим таблицам или расчётам.",
        task:
          "Подходит для бухгалтерских сводок, учёта заказов и оплат, сверки данных, внутренних отчётов и регулярного пересчёта показателей.",
        work: [
          "Настроен ручной запуск workflow под контролем пользователя.",
          "Данные берутся из сводной таблицы и распределяются в нужные направления.",
          "Логику можно адаптировать под заполнение таблиц, подсчёты и сверку данных.",
        ],
        value:
          "Кейс показывает, как убрать ручное распределение данных между таблицами и снизить риск ошибок без сложной инфраструктуры.",
      },
      ua: {
        title: "Google Sheets workflow для перерахунку та розподілу даних",
        summary:
          "Простий workflow для ручного запуску перерахунку таблиць і розподілу даних по потрібних Google Sheets.",
        mini: "Показує, що корисна автоматизація може бути компактною та практичною.",
        what:
          "Простий workflow, який запускається вручну, бере дані зі зведеної таблиці й розподіляє їх по інших таблицях або розрахунках.",
        task:
          "Підходить для бухгалтерських зведень, обліку замовлень і оплат, звірки даних, внутрішніх звітів і регулярного перерахунку показників.",
        work: [
          "Налаштований ручний запуск workflow під контролем користувача.",
          "Дані беруться зі зведеної таблиці й розподіляються в потрібні напрямки.",
          "Логіку можна адаптувати під заповнення таблиць, підрахунки й звірку даних.",
        ],
        value:
          "Кейс показує, як прибрати ручний розподіл даних між таблицями та знизити ризик помилок без складної інфраструктури.",
      },
      en: {
        title: "Google Sheets workflow for recalculation and data routing",
        summary:
          "A simple workflow for manually triggering sheet recalculation and routing data into the required Google Sheets.",
        mini: "Shows that useful automation can be compact and practical.",
        what:
          "A simple workflow triggered manually: it takes data from a source sheet and distributes it into other sheets or calculations.",
        task:
          "Useful for accounting summaries, orders and payments, data reconciliation, internal reports and recurring metric recalculations.",
        work: [
          "Set up manual workflow launch under user control.",
          "Data is taken from a summary sheet and routed to the needed destinations.",
          "The logic can be adapted for filling sheets, calculations and reconciliation.",
        ],
        value:
          "The case shows how to remove manual data distribution between sheets and reduce mistakes without complex infrastructure.",
      },
    },
  },
];

const state = {
  lang: localStorage.getItem("site-language") || "ru",
  lightboxItems: [],
  lightboxGroups: {},
  lightboxGroup: "",
  lightboxIndex: 0,
  caseSliders: {},
};

const getTranslation = (path, lang = state.lang) =>
  path.split(".").reduce((value, key) => value?.[key], translations[lang]);

const preventHangingWords = (value) => {
  if (typeof value !== "string" || !["ru", "ua"].includes(state.lang)) return value;
  return value.replace(
    /(^|\s)(и|в|во|с|со|к|ко|о|об|обо|на|по|за|для|от|до|из|у|а|но|та|й|і|у|в|з|зі|із|до|на|по|для|від)\s+/giu,
    "$1$2\u00a0",
  );
};

const setText = (element, value) => {
  if (!element || value === undefined || value === null) return;
  element.textContent = preventHangingWords(value);
};

const createElement = (tag, className, text) => {
  const element = document.createElement(tag);
  if (className) element.className = className;
  if (text !== undefined) setText(element, text);
  return element;
};

const getHashTarget = () => {
  const hash = window.location.hash.replace(/^#/, "");
  if (!hash) return null;

  try {
    return document.getElementById(decodeURIComponent(hash));
  } catch {
    return document.getElementById(hash);
  }
};

const syncHashTarget = ({ scroll = false } = {}) => {
  const target = getHashTarget();
  if (!target) return;

  target.classList.add("is-visible");
  target.querySelectorAll(".reveal-on-scroll").forEach((element) => element.classList.add("is-visible"));

  if (scroll) {
    window.requestAnimationFrame(() => {
      const isMobileContact =
        target.id === "contacts" && window.matchMedia("(max-width: 899px)").matches;
      const scrollTarget = isMobileContact ? target.querySelector(".contact-form") || target : target;
      const offset = Number.parseFloat(
        getComputedStyle(document.documentElement).getPropertyValue("--header-offset"),
      ) || 0;
      const top = Math.max(0, scrollTarget.getBoundingClientRect().top + window.scrollY - offset);
      const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

      if (reduceMotion || isMobileContact) {
        const previousScrollBehavior = document.documentElement.style.scrollBehavior;
        document.documentElement.style.scrollBehavior = "auto";
        window.scrollTo(0, top);
        document.documentElement.style.scrollBehavior = previousScrollBehavior;
        return;
      }

      window.scrollTo({ top, behavior: "smooth" });
    });
  }
};

const getProjectContent = (project) => project.content[state.lang] || project.content.ru;

const getProjectHref = (project) => `project.html?project=${encodeURIComponent(project.slug)}`;

function renderPortfolio() {
  const grid = document.querySelector("[data-portfolio-grid]");
  if (!grid) return;

  grid.replaceChildren(
    ...projects.map((project) => {
      const content = getProjectContent(project);
      const article = createElement("article", "portfolio-card");
      article.dataset.category = project.category.toLowerCase();
      if (project.liveUrl) article.classList.add("has-live");

      const link = createElement("a", "portfolio-card__link");
      link.href = getProjectHref(project);
      link.setAttribute("aria-label", `${getTranslation("portfolio.cta")}: ${content.title}`);

      const media = createElement("div", "portfolio-card__media");
      const image = document.createElement("img");
      image.src = project.coverOptimized || project.cover;
      image.alt = content.title;
      image.loading = "lazy";
      image.decoding = "async";
      media.append(image, createElement("span", "portfolio-card__summary", content.mini));

      const body = createElement("div", "portfolio-card__body");
      const meta = createElement("div", "portfolio-card__meta");
      meta.append(createElement("span", "portfolio-card__category", project.category));

      const title = createElement("h3", "", content.title);
      const summary = createElement("p", "portfolio-card__text", content.summary);
      const tags = createElement("div", "portfolio-tags");
      project.tags.forEach((tag) => tags.append(createElement("span", "", tag)));

      const cta = createElement("span", "portfolio-card__cta", getTranslation("portfolio.cta"));
      body.append(meta, title, summary, tags, cta);
      link.append(media, body);
      article.append(link);

      if (project.liveUrl) {
        const liveLink = createElement("a", "portfolio-card__live", getTranslation("portfolio.liveCta"));
        liveLink.href = project.liveUrl;
        liveLink.target = "_blank";
        liveLink.rel = "noopener noreferrer";
        liveLink.setAttribute("aria-label", `${getTranslation("portfolio.liveCta")}: ${content.title}`);
        article.append(liveLink);
      }

      return article;
    }),
  );
}

const createCaseSection = (titleKey, content, className = "case-section") => {
  const section = createElement("section", className);
  section.append(createElement("p", "case-section__label", getTranslation(titleKey)));

  if (Array.isArray(content)) {
    const list = createElement("ul", "case-list");
    content.forEach((item) => {
      const li = createElement("li", "", item);
      list.append(li);
    });
    section.append(list);
    return section;
  }

  section.append(createElement("p", "case-section__text", content));
  return section;
};

const getProjectScreens = (project) => ({
  desktop: project.screens?.desktop || [],
  mobile: project.screens?.mobile || [],
});

const formatCounter = (index, total) =>
  `${String(index + 1).padStart(2, "0")} / ${String(total).padStart(2, "0")}`;

const createLightboxItems = (images, groupKey, type) =>
  images.map((src, index) => ({
    src,
    type,
    groupKey,
    groupIndex: index,
  }));

const getLightboxIndex = (groupKey, groupIndex) =>
  Math.max(0, state.lightboxGroups[groupKey]?.findIndex(
    (item) => item.groupKey === groupKey && item.groupIndex === groupIndex,
  ) ?? groupIndex);

const getCaseSliderGroup = (track, panel) => {
  if (track.dataset.caseSlider) return track.dataset.caseSlider;

  const panelGroup = [...(panel?.classList || [])]
    .find((className) => className.startsWith("case-gallery-panel--"))
    ?.replace("case-gallery-panel--", "");

  return panelGroup || "gallery";
};

const setupRenderedCaseLightboxGroups = () => {
  const slides = [...document.querySelectorAll(".case-slide[data-lightbox-src]")];
  if (!slides.length) return;

  const groups = {};

  slides.forEach((slide) => {
    const panel = slide.closest(".case-gallery-panel");
    const groupKey = slide.dataset.originalLightboxGroup || slide.dataset.lightboxGroup || getCaseSliderGroup(
      panel?.querySelector("[data-case-slider]") || slide.closest("[data-case-slider]"),
      panel,
    );
    slide.dataset.originalLightboxGroup = groupKey;

    if (!groups[groupKey]) groups[groupKey] = [];

    const item = {
      src: slide.dataset.lightboxSrc,
      type: slide.dataset.lightboxType || panel?.querySelector("h3")?.textContent?.trim() || "",
      groupKey,
      groupIndex: groups[groupKey].length,
    };

    groups[groupKey].push(item);
    slide.dataset.lightboxGroup = groupKey;
    slide.dataset.lightboxIndex = String(item.groupIndex);
  });

  state.lightboxGroups = groups;
  state.lightboxItems = [];
};

const setupCaseSliders = () => {
  state.caseSliders = {};

  document.querySelectorAll("[data-case-slider]").forEach((track) => {
    const panel = track.closest(".case-gallery-panel");
    const slides = [...track.querySelectorAll(".case-slide")];
    const counter = panel?.querySelector("[data-slider-counter]");
    const prev = panel?.querySelector("[data-slider-prev]");
    const next = panel?.querySelector("[data-slider-next]");
    if (!panel || !slides.length || !counter || !prev || !next) return;

    const groupKey = getCaseSliderGroup(track, panel);
    track.dataset.caseSlider = groupKey;
    const isReady = track.dataset.sliderReady === "true";
    let activeIndex = 0;
    let isProgrammaticScroll = false;
    const getSlideLeft = (slide) => {
      const trackRect = track.getBoundingClientRect();
      const slideRect = slide.getBoundingClientRect();
      return slideRect.left - trackRect.left + track.scrollLeft;
    };
    const getActiveIndex = () =>
      slides.reduce((closestIndex, slide, index) => {
        const currentDistance = Math.abs(getSlideLeft(slide) - track.scrollLeft);
        const closestDistance = Math.abs(getSlideLeft(slides[closestIndex]) - track.scrollLeft);
        return currentDistance < closestDistance ? index : closestIndex;
      }, 0);

    const update = ({ force = false } = {}) => {
      if (isProgrammaticScroll && !force) return;
      activeIndex = getActiveIndex();
      setText(counter, formatCounter(activeIndex, slides.length));
      prev.disabled = slides.length < 2;
      next.disabled = slides.length < 2;
    };

    const goToIndex = (index, behavior = "smooth") => {
      const nextIndex = ((index % slides.length) + slides.length) % slides.length;
      isProgrammaticScroll = true;
      activeIndex = nextIndex;
      setText(counter, formatCounter(activeIndex, slides.length));
      track.scrollTo({ left: getSlideLeft(slides[nextIndex]), behavior });
      window.setTimeout(() => {
        isProgrammaticScroll = false;
        update({ force: true });
      }, 520);
    };

    const goTo = (direction) => {
      const wrapsForward = direction > 0 && activeIndex === slides.length - 1;
      const wrapsBackward = direction < 0 && activeIndex === 0;
      goToIndex(activeIndex + direction, wrapsForward || wrapsBackward ? "auto" : "smooth");
    };

    if (!isReady) {
      prev.addEventListener("click", () => goTo(-1));
      next.addEventListener("click", () => goTo(1));
      track.addEventListener("scroll", () => window.requestAnimationFrame(update), { passive: true });
      track.dataset.sliderReady = "true";
    }

    if (groupKey) {
      state.caseSliders[groupKey] = {
        goToIndex,
        update,
      };
    }
    update();
  });
};

const initCaseGalleries = () => {
  setupRenderedCaseLightboxGroups();
  setupCaseSliders();
};

const createCaseSlider = (title, images, groupKey) => {
  const panel = createElement("div", `case-gallery-panel case-gallery-panel--${groupKey}`);
  const header = createElement("div", "case-gallery-panel__header");
  header.append(createElement("h3", "", title));

  if (!images.length) {
    panel.append(header, createElement("p", "case-gallery-empty", getTranslation("casePage.noScreens")));
    return panel;
  }

  const controls = createElement("div", "case-gallery-controls");
  const prev = createElement("button", "gallery-arrow", "←");
  prev.type = "button";
  prev.dataset.sliderPrev = "";
  prev.setAttribute("aria-label", getTranslation("casePage.prevSlide"));
  const counter = createElement("span", "gallery-counter", formatCounter(0, images.length));
  counter.dataset.sliderCounter = "";
  const next = createElement("button", "gallery-arrow", "→");
  next.type = "button";
  next.dataset.sliderNext = "";
  next.setAttribute("aria-label", getTranslation("casePage.nextSlide"));
  controls.append(prev, counter, next);
  header.append(controls);

  const track = createElement("div", "case-slider");
  track.dataset.caseSlider = groupKey;
  images.forEach((src, index) => {
    const slide = createElement("button", "case-slide");
    slide.type = "button";
    slide.dataset.lightboxGroup = groupKey;
    slide.dataset.lightboxIndex = String(getLightboxIndex(groupKey, index));
    slide.setAttribute("aria-label", `${getTranslation("casePage.openImage")} ${index + 1}`);
    const image = document.createElement("img");
    image.src = src;
    image.alt = `${title} — screenshot ${index + 1}`;
    image.loading = "lazy";
    image.decoding = "async";
    slide.append(image);
    track.append(slide);
  });

  panel.append(header, track);
  return panel;
};

const createCaseGallery = (project) => {
  const screens = getProjectScreens(project);
  const gallery = createElement("section", "case-section case-section--wide case-gallery-section");
  gallery.append(createElement("p", "case-section__label", getTranslation("casePage.gallery")));

  const desktopItems = createLightboxItems(screens.desktop, "desktop", getTranslation("casePage.desktopGallery"));
  const mobileItems = createLightboxItems(screens.mobile, "mobile", getTranslation("casePage.mobileGallery"));
  state.lightboxGroups = {
    desktop: desktopItems,
    mobile: mobileItems,
  };
  state.lightboxItems = [];

  const columns = createElement("div", "case-gallery-columns");
  columns.append(
    createCaseSlider(getTranslation("casePage.desktopGallery"), screens.desktop, "desktop"),
    createCaseSlider(getTranslation("casePage.mobileGallery"), screens.mobile, "mobile"),
  );
  gallery.append(columns);
  return gallery;
};

const createDesktopOnlyCaseGallery = (project) => {
  const screens = getProjectScreens(project);
  const gallery = createElement("section", "case-gallery-section case-gallery-section--single");

  const desktopItems = createLightboxItems(screens.desktop, "desktop", getTranslation("casePage.desktopGallery"));
  state.lightboxGroups = {
    desktop: desktopItems,
    mobile: [],
  };
  state.lightboxItems = [];

  gallery.append(createCaseSlider(getTranslation("casePage.desktopGallery"), screens.desktop, "desktop"));
  return gallery;
};

function renderProjectDetail() {
  const page = document.querySelector("[data-project-detail]");
  if (!page) return;

  const slug = new URLSearchParams(window.location.search).get("project");
  const project = projects.find((item) => item.slug === slug);

  if (!project) {
    const fallback = createElement("section", "case-hero section-shell");
    fallback.append(
      createElement("h1", "", getTranslation("casePage.notFoundTitle")),
      createElement("p", "hero__lead", getTranslation("casePage.notFoundText")),
    );
    page.replaceChildren(fallback);
    return;
  }

  const content = getProjectContent(project);

  document.title = `${content.title} | Solution studio`;
  const description = document.querySelector('meta[name="description"]');
  if (description) description.setAttribute("content", content.summary);

  const hero = createElement("section", "case-hero section-shell");
  const back = createElement("a", "case-back", getTranslation("casePage.back"));
  back.href = "index.html#portfolio";

  const heroGrid = createElement("div", "case-hero__grid");
  const heroText = createElement("div", "case-hero__text");
  heroText.append(
    createElement("p", "eyebrow", project.category),
    createElement("h1", "", content.title),
    createElement("p", "case-hero__lead", content.summary),
  );

  const heroTags = createElement("div", "case-stack case-stack--hero");
  project.tags.forEach((tag) => heroTags.append(createElement("span", "", tag)));
  heroText.append(heroTags);

  if (project.liveUrl) {
    const liveLink = createElement("a", "case-live-link", getTranslation("casePage.liveSite"));
    liveLink.href = project.liveUrl;
    liveLink.target = "_blank";
    liveLink.rel = "noopener noreferrer";
    liveLink.setAttribute("aria-label", `${getTranslation("casePage.liveSite")}: ${content.title}`);
    heroText.append(liveLink);
  }

  const heroMedia = createElement("div", "case-hero__media");
  const cover = document.createElement("img");
  cover.src = project.coverOptimized || project.cover;
  cover.alt = content.title;
  cover.loading = "eager";
  cover.decoding = "async";
  heroMedia.append(cover, createElement("span", "case-hero__note", content.mini));

  heroGrid.append(heroText, heroMedia);
  hero.append(back, heroGrid);

  const details = createElement("section", "case-content section-shell");
  details.append(
    createCaseSection("casePage.what", content.what, "case-section case-info-card"),
    createCaseSection("casePage.task", content.task, "case-section case-info-card"),
  );

  const work = createCaseSection("casePage.work", content.work, "case-section case-info-card case-work-section");
  const value = createCaseSection("casePage.value", content.value, "case-section case-info-card case-value-section");
  const resultGrid = createElement("div", "case-result-grid");
  resultGrid.append(work, value);

  const cta = createElement("section", "case-cta");
  cta.append(
    createElement("h2", "", getTranslation("casePage.ctaTitle")),
    createElement("p", "", getTranslation("casePage.ctaText")),
  );
  const ctaActions = createElement("div", "case-cta__actions");
  const channels = createElement("div", "case-contact-links");
  contactChannels.forEach((channel) => {
    const contact = createElement("a", "", channel.label);
    contact.href = contactLinks[channel.key];
    if (channel.key !== "email") {
      contact.target = "_blank";
      contact.rel = "noopener";
    }
    channels.append(contact);
  });
  ctaActions.append(channels);
  cta.append(ctaActions);

  if (project.slug === "google-sheets-recalculation-workflow") {
    const sheetsLayout = createElement("div", "case-sheets-layout");
    const sheetsInfo = createElement("div", "case-sheets-info");
    sheetsInfo.append(work, value);
    sheetsLayout.append(sheetsInfo, createDesktopOnlyCaseGallery(project));
    details.append(sheetsLayout, cta);
  } else {
    details.append(createCaseGallery(project), resultGrid, cta);
  }

  page.replaceChildren(hero, details);
  initCaseGalleries();
}

const ensureLightbox = () => {
  let lightbox = document.querySelector("[data-lightbox]");
  if (lightbox) return lightbox;

  lightbox = createElement("div", "lightbox");
  lightbox.dataset.lightbox = "";
  lightbox.setAttribute("aria-hidden", "true");

  const backdrop = createElement("button", "lightbox__backdrop");
  backdrop.type = "button";
  backdrop.dataset.lightboxClose = "";
  backdrop.setAttribute("aria-label", getTranslation("casePage.closePreview"));

  const dialog = createElement("div", "lightbox__dialog");
  dialog.setAttribute("role", "dialog");
  dialog.setAttribute("aria-modal", "true");

  const top = createElement("div", "lightbox__top");
  const counter = createElement("span", "lightbox__counter");
  counter.dataset.lightboxCounter = "";
  const close = createElement("button", "lightbox__close", "×");
  close.type = "button";
  close.dataset.lightboxClose = "";
  close.setAttribute("aria-label", getTranslation("casePage.closePreview"));
  top.append(counter, close);

  const stage = createElement("div", "lightbox__stage");
  const prev = createElement("button", "lightbox__nav lightbox__nav--prev", "←");
  prev.type = "button";
  prev.dataset.lightboxPrev = "";
  prev.setAttribute("aria-label", getTranslation("casePage.prevImage"));
  const image = document.createElement("img");
  image.dataset.lightboxImage = "";
  image.decoding = "async";
  const next = createElement("button", "lightbox__nav lightbox__nav--next", "→");
  next.type = "button";
  next.dataset.lightboxNext = "";
  next.setAttribute("aria-label", getTranslation("casePage.nextImage"));
  stage.append(prev, image, next);

  dialog.append(top, stage);
  lightbox.append(backdrop, dialog);
  document.body.append(lightbox);
  return lightbox;
};

const updateLightbox = () => {
  const lightbox = ensureLightbox();
  const item = state.lightboxItems[state.lightboxIndex];
  if (!item) return;

  const image = lightbox.querySelector("[data-lightbox-image]");
  const counter = lightbox.querySelector("[data-lightbox-counter]");
  const prev = lightbox.querySelector("[data-lightbox-prev]");
  const next = lightbox.querySelector("[data-lightbox-next]");
  const closeButtons = lightbox.querySelectorAll("[data-lightbox-close]");

  image.src = item.src;
  image.alt = `${item.type} — screenshot ${item.groupIndex + 1}`;
  setText(counter, `${item.type} · ${formatCounter(state.lightboxIndex, state.lightboxItems.length)}`);
  prev.disabled = state.lightboxItems.length <= 1;
  next.disabled = state.lightboxItems.length <= 1;
  prev.setAttribute("aria-label", getTranslation("casePage.prevImage"));
  next.setAttribute("aria-label", getTranslation("casePage.nextImage"));
  closeButtons.forEach((button) => button.setAttribute("aria-label", getTranslation("casePage.closePreview")));
};

const syncCaseSliderWithLightbox = () => {
  const item = state.lightboxItems[state.lightboxIndex];
  if (!item) return;

  state.caseSliders[item.groupKey]?.goToIndex(item.groupIndex, "smooth");
};

const openLightbox = (groupKey, index) => {
  state.lightboxGroup = groupKey;
  state.lightboxItems = state.lightboxGroups[groupKey] || [];
  if (!state.lightboxItems.length) return;
  state.lightboxIndex = Math.min(Math.max(index, 0), state.lightboxItems.length - 1);
  const lightbox = ensureLightbox();
  updateLightbox();
  lightbox.classList.add("is-open");
  lightbox.setAttribute("aria-hidden", "false");
  document.body.classList.add("is-lightbox-open");
  lightbox.querySelector("[data-lightbox-close]")?.focus();
};

const closeLightbox = () => {
  const lightbox = document.querySelector("[data-lightbox]");
  if (!lightbox) return;
  lightbox.classList.remove("is-open");
  lightbox.setAttribute("aria-hidden", "true");
  document.body.classList.remove("is-lightbox-open");
};

const moveLightbox = (direction) => {
  if (state.lightboxItems.length <= 1) return;
  state.lightboxIndex =
    (state.lightboxIndex + direction + state.lightboxItems.length) % state.lightboxItems.length;
  updateLightbox();
  syncCaseSliderWithLightbox();
};

const initLightbox = () => {
  let touchStartX = 0;

  document.addEventListener("click", (event) => {
    const trigger = event.target.closest("[data-lightbox-index]");
    if (trigger) {
      openLightbox(trigger.dataset.lightboxGroup, Number(trigger.dataset.lightboxIndex));
      return;
    }

    if (event.target.closest("[data-lightbox-close]")) {
      closeLightbox();
      return;
    }

    if (event.target.closest("[data-lightbox-prev]")) {
      moveLightbox(-1);
      return;
    }

    if (event.target.closest("[data-lightbox-next]")) {
      moveLightbox(1);
    }
  });

  document.addEventListener("keydown", (event) => {
    const isOpen = document.querySelector("[data-lightbox]")?.classList.contains("is-open");
    if (!isOpen) return;
    if (event.key === "Escape") closeLightbox();
    if (event.key === "ArrowLeft") moveLightbox(-1);
    if (event.key === "ArrowRight") moveLightbox(1);
  });

  document.addEventListener(
    "touchstart",
    (event) => {
      if (!event.target.closest("[data-lightbox]")) return;
      touchStartX = event.changedTouches[0].clientX;
    },
    { passive: true },
  );

  document.addEventListener(
    "touchend",
    (event) => {
      if (!event.target.closest("[data-lightbox]")) return;
      const diff = event.changedTouches[0].clientX - touchStartX;
      if (Math.abs(diff) > 48) moveLightbox(diff > 0 ? -1 : 1);
    },
    { passive: true },
  );
};

const applyLanguage = (lang) => {
  state.lang = translations[lang] ? lang : "ru";
  localStorage.setItem("site-language", state.lang);
  document.documentElement.lang = state.lang === "ua" ? "uk" : state.lang;

  document.querySelectorAll("[data-i18n]").forEach((element) => {
    const value = getTranslation(element.dataset.i18n);
    if (Array.isArray(value)) {
      element.replaceChildren(
        ...value.map((line) => {
          const span = document.createElement("span");
          span.className = "title-line";
          span.textContent = preventHangingWords(line);
          return span;
        }),
      );
    } else if (value) {
      element.textContent = preventHangingWords(value);
    }
  });

  document.querySelectorAll("[data-i18n-placeholder]").forEach((element) => {
    const value = getTranslation(element.dataset.i18nPlaceholder);
    if (value !== undefined && value !== null) {
      element.setAttribute("placeholder", preventHangingWords(value));
    }
  });

  document.querySelectorAll("[data-i18n-aria-label]").forEach((element) => {
    const value = getTranslation(element.dataset.i18nAriaLabel);
    if (value) {
      element.setAttribute("aria-label", preventHangingWords(value));
    }
  });

  document.querySelectorAll("[data-tooltip-i18n]").forEach((element) => {
    const value = getTranslation(element.dataset.tooltipI18n);
    if (value) {
      element.dataset.tooltip = preventHangingWords(value);
    }
  });

  document.querySelectorAll("[data-lang]").forEach((button) => {
    button.classList.toggle("is-active", button.dataset.lang === state.lang);
  });

  const pageKey = document.body.dataset.page;
  const metaTitle = pageKey ? getTranslation(`${pageKey}.metaTitle`) : null;
  const metaDescription = pageKey ? getTranslation(`${pageKey}.metaDescription`) : null;

  if (pageKey && metaTitle) {
    document.title = metaTitle;
  }

  if (pageKey && metaDescription) {
    const description = document.querySelector('meta[name="description"]');
    if (description) {
      description.setAttribute("content", metaDescription);
    }
  }

  renderPortfolio();
  renderProjectDetail();
};

const initPreloader = () => {
  const preloader = document.querySelector("[data-preloader]");
  const textElement = document.querySelector("[data-preloader-text]");
  if (!preloader || !textElement) return;

  document.body.classList.add("is-loading");

  const typingDelay = 190;
  const finalDelay = 420;
  const word = "Solution Studio";
  let index = 0;
  const type = () => {
    textElement.textContent = word.slice(0, index);
    index += 1;

    if (index <= word.length) {
      window.setTimeout(type, typingDelay);
      return;
    }

    window.setTimeout(() => {
      preloader.classList.add("is-hidden");
      document.body.classList.remove("is-loading");
      sessionStorage.setItem("preloader-seen", "true");
      syncHashTarget({ scroll: true });
    }, finalDelay);
  };

  type();
};

const initMenu = () => {
  const toggle = document.querySelector("[data-menu-toggle]");
  const menu = document.querySelector("[data-mobile-menu]");
  if (!toggle || !menu) return;

  const setOpen = (isOpen) => {
    toggle.classList.toggle("is-open", isOpen);
    menu.classList.toggle("is-open", isOpen);
    toggle.setAttribute("aria-expanded", String(isOpen));
  };

  toggle.addEventListener("click", () => {
    setOpen(!menu.classList.contains("is-open"));
  });

  menu.querySelectorAll("a").forEach((link) => {
    link.addEventListener("click", () => setOpen(false));
  });

  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setOpen(false);
  });
};

const initScrollReveal = () => {
  const elements = document.querySelectorAll(".reveal-on-scroll");
  if (!elements.length) return;

  const revealVisibleElements = () => {
    elements.forEach((element) => {
      const rect = element.getBoundingClientRect();
      if (rect.top < window.innerHeight * 0.92 && rect.bottom > 0) {
        element.classList.add("is-visible");
      }
    });
  };

  revealVisibleElements();
  window.requestAnimationFrame(revealVisibleElements);
  window.setTimeout(revealVisibleElements, 260);
  syncHashTarget();

  const observer = new IntersectionObserver(
    (entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is-visible");
          observer.unobserve(entry.target);
        }
      });
    },
    { threshold: 0.16 },
  );

  elements.forEach((element) => observer.observe(element));
};

const initHashAnchors = () => {
  document
    .querySelectorAll('a[href="#contacts"]:not(.header-cta):not(.mobile-menu__cta)')
    .forEach((link) => {
      link.addEventListener("click", (event) => {
        event.preventDefault();
        if (window.location.hash === "#contacts") {
          window.history.replaceState(null, "", "#contacts");
        } else {
          window.history.pushState(null, "", "#contacts");
        }

        window.requestAnimationFrame(() => syncHashTarget({ scroll: true }));
        window.setTimeout(() => syncHashTarget({ scroll: true }), 220);
      });
    });

  if (window.location.hash) {
    window.setTimeout(() => syncHashTarget({ scroll: true }), 380);
    window.setTimeout(() => syncHashTarget({ scroll: true }), 3600);
  }

  window.addEventListener("hashchange", () => {
    window.setTimeout(() => syncHashTarget({ scroll: true }), 30);
  });
};

const initServiceExplainers = () => {
  document.querySelectorAll("[data-tooltip-toggle]").forEach((button) => {
    button.addEventListener("click", () => {
      const card = button.closest(".service-card");
      if (!card) return;

      const isOpen = card.classList.toggle("is-explainer-open");
      button.setAttribute("aria-expanded", String(isOpen));
    });
  });
};

const initHeaderContactModal = () => {
  const triggers = document.querySelectorAll(".header-cta, .mobile-menu__cta");
  if (!triggers.length) return;

  const modal = document.querySelector("[data-header-contact-modal]");
  if (!modal) return;

  let lastTrigger = null;
  let hideTimer = null;

  const openModal = (trigger) => {
    window.clearTimeout(hideTimer);
    lastTrigger = trigger;
    modal.hidden = false;
    document.body.classList.add("is-modal-open");
    window.requestAnimationFrame(() => modal.classList.add("is-open"));
    window.setTimeout(() => {
      const firstCard = modal.querySelector("[data-header-contact-card]");
      const closeButton = modal.querySelector("[data-header-contact-modal-close]");
      (firstCard || closeButton)?.focus();
    }, 120);
  };

  const closeModal = () => {
    if (modal.hidden) return;
    modal.classList.remove("is-open");
    document.body.classList.remove("is-modal-open");
    hideTimer = window.setTimeout(() => {
      modal.hidden = true;
      const focusTarget = lastTrigger?.getClientRects?.().length
        ? lastTrigger
        : document.querySelector("[data-menu-toggle]");
      focusTarget?.focus?.();
    }, 180);
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      openModal(trigger);
    });
  });

  modal.addEventListener("click", (event) => {
    if (event.target.closest("[data-header-contact-modal-close]")) closeModal();
  });

  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.hidden) closeModal();
  });
};

const initContactModal = () => {
  const triggers = document.querySelectorAll("[data-contact-modal-trigger]");
  if (!triggers.length) return;

  const modal = document.querySelector("[data-contact-modal]");
  if (!modal) return;

  let lastTrigger = null;
  let hideTimer = null;

  const openModal = (trigger) => {
    window.clearTimeout(hideTimer);
    lastTrigger = trigger;
    modal.querySelectorAll("[data-contact-form]").forEach((form) => {
      form.classList.remove("is-submitted", "is-error", "is-sending");
      const status = form.querySelector("[data-contact-status]");
      if (status) status.hidden = true;
    });
    modal.hidden = false;
    document.body.classList.add("is-modal-open");
    window.requestAnimationFrame(() => modal.classList.add("is-open"));
    window.setTimeout(() => modal.querySelector("input")?.focus(), 120);
  };

  const closeModal = () => {
    if (modal.hidden) return;
    modal.classList.remove("is-open");
    document.body.classList.remove("is-modal-open");
    hideTimer = window.setTimeout(() => {
      modal.hidden = true;
      lastTrigger?.focus?.();
    }, 180);
  };

  triggers.forEach((trigger) => {
    trigger.addEventListener("click", (event) => {
      event.preventDefault();
      openModal(trigger);
    });
  });

  modal.addEventListener("click", (event) => {
    if (event.target.closest("[data-contact-modal-close]")) closeModal();
  });

  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape" && !modal.hidden) closeModal();
  });

  window.addEventListener("solutionstudio:contact-popup-success", () => {
    closeModal();
  });
};

const trackedLeadForms = new WeakMap();

const pushLeadEvent = (formType, form = null) => {
  const normalizedFormType = formType === "popup" ? "popup" : "footer";
  const now = Date.now();

  if (form) {
    const lastTrackedAt = trackedLeadForms.get(form) || 0;

    if (now - lastTrackedAt < 3000) return;

    trackedLeadForms.set(form, now);
  }

  window.dataLayer = window.dataLayer || [];
  window.dataLayer.push({
    event: "qualify_lead",
    form_type: normalizedFormType,
  });
};

const initContactFormTrackingFallback = () => {
  document.addEventListener("wpcf7mailsent", (event) => {
    const form = event.target instanceof HTMLFormElement ? event.target : null;
    const formType =
      form?.dataset.formType ||
      form?.closest("[data-form-type]")?.dataset.formType ||
      "footer";

    pushLeadEvent(formType, form);
  });
};

const initContactForm = () => {
  const forms = document.querySelectorAll("[data-contact-form]");
  if (!forms.length) return;

  forms.forEach((form) => {
    const status = form.querySelector("[data-contact-status]");
    if (!status) return;

    const submitButton = form.querySelector(".contact-submit");
    const getSuccessMessage = () =>
      preventHangingWords(status.dataset.successText || getTranslation("contact.form.success"));
    const getErrorMessage = () =>
      preventHangingWords(
        status.dataset.errorText ||
          "Не удалось отправить заявку. Напишите мне напрямую в Telegram, WhatsApp или на email."
      );

    const setStatus = (message, type) => {
      status.hidden = false;
      status.textContent = preventHangingWords(message);
      form.classList.remove("is-submitted", "is-error", "is-sending");
      form.classList.add(type === "error" ? "is-error" : "is-submitted");
    };

    form.addEventListener("submit", async (event) => {
      event.preventDefault();

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      const config = window.solutionStudioTheme || {};
      const ajaxUrl = config.ajaxUrl;
      const contactNonce = config.contactNonce;

      if (!ajaxUrl || !contactNonce) {
        setStatus(getErrorMessage(), "error");
        return;
      }

      const formType = form.dataset.formType === "popup" ? "popup" : "footer";
      const formData = new FormData(form);
      formData.set("action", "solution_studio_contact_form");
      formData.set("nonce", contactNonce);
      formData.set("page-url", window.location.href);
      formData.set("form-type", formType);
      formData.set("form-lang", document.documentElement.lang || state.lang || "ru");

      form.classList.remove("is-submitted", "is-error");
      form.classList.add("is-sending");
      status.hidden = true;

      if (submitButton) {
        submitButton.disabled = true;
      }

      try {
        const response = await fetch(ajaxUrl, {
          method: "POST",
          body: formData,
          credentials: "same-origin",
        });
        const result = await response.json().catch(() => null);
        const message = result?.data?.message;

        if (!response.ok || !result?.success) {
          setStatus(message || getErrorMessage(), "error");
          return;
        }

        const finalMessage = message || getSuccessMessage();

        pushLeadEvent(formType, form);

        if (formType === "popup") {
          form.reset();
          status.hidden = true;
          form.classList.remove("is-submitted", "is-error");
          window.dispatchEvent(
            new CustomEvent("solutionstudio:contact-popup-success", {
              detail: { message: finalMessage },
            })
          );
          return;
        }

        setStatus(finalMessage, "success");
        form.reset();
      } catch (error) {
        setStatus(getErrorMessage(), "error");
      } finally {
        form.classList.remove("is-sending");

        if (submitButton) {
          submitButton.disabled = false;
        }
      }
    });

    const clearStatus = () => {
      if (status.hidden) return;
      status.hidden = true;
      form.classList.remove("is-submitted", "is-error");
    };

    form.addEventListener("input", clearStatus);
    form.addEventListener("change", clearStatus);
  });
};

const initContactFab = () => {
  const fab = document.querySelector("[data-contact-fab]");
  if (!fab) return;

  const toggle = fab.querySelector("[data-contact-fab-toggle]");
  const menu = fab.querySelector("[data-contact-fab-menu]");
  const links = fab.querySelectorAll(".contact-fab__item");
  if (!toggle || !menu) return;

  const setOpen = (isOpen) => {
    fab.classList.toggle("is-open", isOpen);
    toggle.setAttribute("aria-expanded", String(isOpen));
    menu.setAttribute("aria-hidden", String(!isOpen));
    links.forEach((link) => {
      link.tabIndex = isOpen ? 0 : -1;
    });
  };

  setOpen(false);

  toggle.addEventListener("click", () => {
    setOpen(!fab.classList.contains("is-open"));
  });

  links.forEach((link) => {
    link.addEventListener("click", () => setOpen(false));
  });

  document.addEventListener("click", (event) => {
    if (!fab.classList.contains("is-open") || fab.contains(event.target)) return;
    setOpen(false);
  });

  window.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setOpen(false);
  });
};

initHeaderContactModal();
initContactModal();
document.querySelectorAll("[data-lang]").forEach((button) => {
  button.addEventListener("click", () => applyLanguage(button.dataset.lang));
});
applyLanguage(state.lang);
initCaseGalleries();
initMenu();
initPreloader();
initScrollReveal();
initHashAnchors();
initServiceExplainers();
initContactForm();
initContactFormTrackingFallback();
initContactFab();
initLightbox();
