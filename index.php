<?php
header("Cache-Control: no-cache, no-store, must-revalidate"); // HTTP 1.1
header("Pragma: no-cache"); // HTTP 1.0
header("Expires: 0"); // Запрет для прокси-серверов
?>
<!doctype html>
<html lang="ru">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>
      Литонов Александр Михайлович — юрист для граждан и бизнеса | Нижний
      Новгород
    </title>
    <meta
      name="description"
      content="Юрист Александр Литонов. Юридическая помощь гражданам и бизнесу: консультации, договоры, претензии и судебные споры. Дистанционно по России."
    />
    <meta
      name="keywords"
      content="Юрист Нижний Новгород, Александр Литонов, юридические услуги, юридические консультации, гражданские споры, арбитражные споры, защита прав потребителей, семейные споры, трудовые споры, налоговые споры, таможенные споры, банкротство граждан, договорная работа"
    />
    <meta
      property="og:title"
      content="Литонов Александр Михайлович — юрист для граждан и бизнеса | Нижний Новгород"
    />
    <meta
      property="og:description"
      content="Юрист Александр Литонов. Юридическая помощь гражданам и бизнесу: консультации, договоры, претензии и судебные споры. Дистанционно по России."
    />
    <meta property="og:type" content="website" />
    <link rel="icon" type="image/png" href="./favicon.png" />
    <link rel="stylesheet" href="./src/styles.css" />
  </head>
  <body>
    <a class="visually-hidden" href="#main-content"
      >Перейти к основному содержимому</a
    >

    <!-- ===== ШАПКА ===== -->
    <header class="site-header" id="site-header">
      <div class="container header-inner">
        <a href="#top" class="logo" data-scroll>
          <span class="logo-mark">
            <img
              src="./logo.png"
              alt=""
              onerror="
                this.src =
                  'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 92 92%22><rect width=%2292%22 height=%2292%22 rx=%2216%22 fill=%22%230b1220%22/><rect x=%227%22 y=%227%22 width=%2278%22 height=%2278%22 rx=%2211%22 fill=%22none%22 stroke=%22%23c9a45c%22 stroke-opacity=%22.45%22 stroke-width=%222%22/><text x=%2246%22 y=%2261%22 font-family=%22Arial%22 font-size=%2246%22 font-weight=%22bold%22 fill=%22%23c9a45c%22 text-anchor=%22middle%22>Л</text></svg>'
              "
            />
          </span>
          <span class="logo-text">
            <strong>Юрист Литонов</strong>
            <span>Н.Новгород · Нижегородская область</span>
          </span>
        </a>

        <nav class="main-nav" aria-label="Основная навигация">
          <a href="#about">Обо мне</a>
          <a href="#services">Услуги</a>
          <a href="#principles">Принципы</a>
          <a href="#reviews">Отзывы</a>
          <a href="#faq">Вопросы</a>
        </nav>

        <div class="header-cta">
          <a href="tel:+79081625159" class="header-phone">+7 (908) 162-51-59</a>
          <a href="#contacts" class="btn btn-gold btn-sm" data-scroll
            >Консультация</a
          >
        </div>

        <button
          class="burger"
          id="burger"
          aria-label="Открыть меню"
          aria-expanded="false"
        >
          <span></span><span></span><span></span>
        </button>
      </div>

      <div class="mobile-menu" id="mobile-menu">
        <nav aria-label="Мобильная навигация">
          <a href="#about" data-scroll>Обо мне</a>
          <a href="#services" data-scroll>Услуги</a>
          <a href="#principles" data-scroll>Принципы</a>
          <a href="#reviews" data-scroll>Отзывы</a>
          <a href="#faq" data-scroll>Вопросы</a>
          <a href="#contacts" data-scroll>Контакты</a>
        </nav>
        <a href="tel:+79081625159" class="mobile-phone">+7 (908) 162-51-59</a>
        <a href="#contacts" class="btn btn-gold" data-scroll
          >Записаться на консультацию</a
        >
      </div>
    </header>

    <main id="main-content">
      <!-- ===== HERO ===== -->
      <section class="hero" id="top">
        <div class="hero-bg"></div>
        <span class="hero-ghost" aria-hidden="true">Ш</span>

        <div class="container hero-content">
          <div class="hero-kicker">
            <span class="pulse-dot"></span>
            Юрист · Н.Новгород · Нижегородская область
          </div>

          <h1>
            <span class="line"><span>Литонов</span></span>
            <span class="line gold"><span>Александр</span></span>
            <span class="line gold"><span>Михайлович</span></span>
          </h1>

          <p class="hero-spec">
            <b>Специализация:</b>
            <span class="type-word" id="typewriter"></span>
          </p>

          <p class="hero-desc">
            Квалифицированная юридическая помощь физическим и юридическим лицам.
            Более 5 лет в юриспруденции.
          </p>

          <div class="hero-actions">
            <a href="#contacts" class="btn btn-gold" data-scroll
              >Записаться на консультацию</a
            >
            <button class="btn btn-outline" id="btn-services">
              Узнать об услугах
            </button>
          </div>

          <div class="hero-badges">
            <span class="hero-badge">
              <svg
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"
                />
                <path d="M15 5l4 4" />
              </svg>
              Письменные консультации
            </span>
            <span class="hero-badge">
              <svg
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"
                />
                <polyline points="14 2 14 8 20 8" />
                <line x1="8" y1="13" x2="16" y2="13" />
                <line x1="8" y1="17" x2="13" y2="17" />
              </svg>
              Подготовка претензий и исков
            </span>
            <span class="hero-badge">
              <svg
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="m11 17 2 2a1 1 0 1 0 3-3" />
                <path
                  d="m14 14 2.5 2.5a1 1 0 1 0 3-3l-3.88-3.88a3 3 0 0 0-4.24 0l-.88.88a1 1 0 1 1-3-3l2.81-2.81a5.79 5.79 0 0 1 7.06-.87l.47.28a2 2 0 0 0 1.42.23L21 4"
                />
                <path d="m21 3 1 1 1 1" />
                <path d="m14 14 1 1" />
              </svg>
              Договорная работа
            </span>
            <span class="hero-badge">
              <svg
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path
                  d="M4 21h16M5 8.5h14M12 3 4 8h16l-8-5ZM6.5 8.5V18M10.2 8.5V18M13.8 8.5V18M17.5 8.5V18M4 18h16"
                />
              </svg>
              Представительство в судах
            </span>
            <span class="hero-badge">
              <svg
                width="16"
                height="16"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                <path
                  d="M12 7l1.5 3 3.5.5-2.5 2.5.5 3.5-3-1.5-3 1.5.5-3.5-2.5-2.5 3.5-.5z"
                />
              </svg>
              Защита прав участников СВО, ветеранов боевых действий и членов их
              семей
            </span>
          </div>
        </div>

        <button
          class="hero-scroll"
          id="hero-scroll"
          aria-label="Прокрутить вниз"
        >
          <span class="wheel"></span>
          Прокрутить
        </button>
      </section>

      <!-- ===== БЕГУЩАЯ СТРОКА ===== -->
      <div class="marquee" role="presentation">
        <div class="marquee-track">
          <!-- ПЕРВАЯ ГРУППА (Все элементы вместе) -->
          <div class="marquee-group" aria-hidden="true">
            <span class="marquee-item"
              >ГРАЖДАНСКИЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >СЕМЕЙНОЕ ПРАВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ТРУДОВОЕ ПРАВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЗАЩИТА ПОТРЕБИТЕЛЕЙ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >АРБИТРАЖНЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >НАЛОГОВЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ТАМОЖЕННЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >БАНКРОТСТВО ФИЗИЧЕСКИХ ЛИЦ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ДОГОВОРНАЯ РАБОТА<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ИСПОЛНИТЕЛЬНОЕ ПРОИЗВОДСТВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ПРОФЕССИОНАЛИЗМ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >НАДЁЖНОСТЬ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЧЕСТНОСТЬ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >РЕЗУЛЬТАТ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >СУДЕБНОЕ ПРЕДСТАВИТЕЛЬСТВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЗАЩИТА ПРАВ УЧАСТНИКОВ СВО, ВЕТЕРАНОВ БОЕВЫХ ДЕЙСТВИЙ И ЧЛЕНОВ ИХ
              СЕМЕЙ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
          </div>

          <!-- ВТОРАЯ ГРУППА (Точная копия первой) -->
          <div class="marquee-group" aria-hidden="true">
            <span class="marquee-item"
              >ГРАЖДАНСКИЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >СЕМЕЙНОЕ ПРАВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ТРУДОВОЕ ПРАВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЗАЩИТА ПОТРЕБИТЕЛЕЙ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >АРБИТРАЖНЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >НАЛОГОВЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ТАМОЖЕННЫЕ СПОРЫ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >БАНКРОТСТВО ФИЗИЧЕСКИХ ЛИЦ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ДОГОВОРНАЯ РАБОТА<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ИСПОЛНИТЕЛЬНОЕ ПРОИЗВОДСТВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ПРОФЕССИОНАЛИЗМ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >НАДЁЖНОСТЬ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЧЕСТНОСТЬ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >РЕЗУЛЬТАТ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >СУДЕБНОЕ ПРЕДСТАВИТЕЛЬСТВО<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
            <span class="marquee-item"
              >ЗАЩИТА ПРАВ УЧАСТНИКОВ СВО, ВЕТЕРАНОВ БОЕВЫХ ДЕЙСТВИЙ И ЧЛЕНОВ ИХ
              СЕМЕЙ<svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                <path
                  d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                /></svg
            ></span>
          </div>
        </div>
      </div>

      <!-- ===== ОБО МНЕ ===== -->
      <section class="section" id="about">
        <div class="container">
          <div class="about-grid">
            <div class="about-photo" data-reveal="left">
              <div class="about-photo-frame">
                <img
                  src="./photo.jpg"
                  alt="Юрист Литонов Александр Михайлович"
                  loading="lazy"
                  onerror="
                    this.src =
                      'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 540 720%22><rect width=%22540%22 height=%22720%22 fill=%22%2315223c%22/><rect x=%2214%22 y=%2214%22 width=%22512%22 height=%22692%22 fill=%22none%22 stroke=%22%23c9a45c%22 stroke-opacity=%22.35%22 stroke-width=%222%22/><circle cx=%22270%22 cy=%22270%22 r=%2292%22 fill=%22%230d1628%22 stroke=%22%23c9a45c%22 stroke-width=%223%22/><path d=%22M130 640c18-120 74-180 140-180s122 60 140 180%22 fill=%22%230d1628%22 stroke=%22%23c9a45c%22 stroke-width=%223%22/><text x=%22270%22 y=%22700%22 font-family=%22Arial%22 font-size=%2226%22 fill=%22%23c9a45c%22 text-anchor=%22middle%22 font-weight=%22bold%22>ФОТО</text></svg>'
                  "
                />
              </div>
              <div class="about-exp-badge">
                <b>5+</b>
                <span>лет в юриспруденции</span>
              </div>
            </div>

            <div class="about-text" data-reveal="right">
              <span class="section-label">Обо мне</span>
              <h2 class="section-title">
                Александр <span class="accent">Михайлович</span> Литонов
              </h2>

              <p>
                Являюсь частнопрактикующим юристом. Окончил юридический
                факультет ННГУ им. Н. И. Лобачевского по гражданско-правовой
                специализации. Оказываю юридическую помощь гражданам и бизнесу:
                консультирую по правовым вопросам, анализирую документы,
                разрабатываю договоры, подготавливаю претензии и процессуальные
                документы, представляю интересы доверителей в судах общей
                юрисдикции и арбитражных судах.
              </p>
              <p>
                Основной формат моей работы — письменный правовой анализ.
                Внимательно изучаю обстоятельства дела и представленные
                документы, оцениваю правовые риски и предлагаю обоснованные
                варианты решения поставленных задач.
              </p>
              <p>
                Для меня быть юристом — значит быть опорой для тех, кто
                нуждается в защите закона, и способствовать справедливости в
                обществе.
              </p>

              <blockquote class="about-quote" id="about-quote"></blockquote>

              <a href="#contacts" class="btn btn-gold" data-scroll
                >Записаться на консультацию</a
              >
            </div>
          </div>
        </div>
      </section>

      <!-- ===== УСЛУГИ ===== -->
      <section class="section" id="services">
        <div class="container">
          <div class="section-head center" data-reveal>
            <span class="section-label">Направления практики</span>
            <h2 class="section-title">
              Услуги <span class="accent">юриста</span>
            </h2>
          </div>
          <div class="services-grid">
            <article class="service-card" data-reveal>
              <div class="service-card-head">
                <span class="service-icon"
                  ><svg
                    width="26"
                    height="26"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                    <path
                      d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                    /></svg
                ></span>
                <h3>Для граждан</h3>
              </div>
              <ul>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Защита прав потребителей
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Договорные и долговые споры
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Семейные споры: алименты, расторжение брака
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Трудовые споры: заработная плата, увольнение
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Жилищные и имущественные споры, возмещение ущерба
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Представительство по делам о банкротстве граждан
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Защита прав участников СВО, ветеранов боевых действий и
                  членов их семей
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Юридические консультации, подготовка претензий и исков
                </li>
              </ul>
              <a class="service-link" href="#contacts" data-scroll
                >Записаться на консультацию</a
              >
            </article>

            <article class="service-card" data-reveal style="--rd: 120ms">
              <div class="service-card-head">
                <span class="service-icon"
                  ><svg
                    width="26"
                    height="26"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="M4 21h16M5 8.5h14M12 3 4 8h16l-8-5ZM6.5 8.5V18M10.2 8.5V18M13.8 8.5V18M17.5 8.5V18M4 18h16"
                    /></svg
                ></span>
                <h3>Для бизнеса</h3>
              </div>
              <ul>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Взыскание дебиторской задолженности
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Договорные и арбитражные споры
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Разработка и правовая экспертиза договоров
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Претензионная и исковая работа
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Налоговые споры
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Таможенные споры
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Подготовка юридических заключений и процессуальных документов
                </li>
                <li>
                  <svg
                    width="15"
                    height="15"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2.4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="m5 12.5 4.5 4.5L19 7.5" /></svg
                  >Юридическое сопровождение бизнеса
                </li>
              </ul>
              <a class="service-link" href="#contacts" data-scroll
                >Записаться на консультацию</a
              >
            </article>
          </div>
        </div>
      </section>

      <!-- ===== ПРИНЦИПЫ ===== -->
      <section class="section principles" id="principles">
        <div class="container">
          <div class="section-head" data-reveal>
            <span class="section-label">Почему я</span>
            <h2 class="section-title">
              Моя работа основана <span class="accent">на</span>
            </h2>
          </div>
          <div class="principles-grid">
            <article class="principle" data-reveal>
              <span class="principle-num">01</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path d="M12 3v18M8 21h8M12 6l-5.5 2M12 6l5.5 2" />
                    <path
                      d="M3.5 13.5 6.5 8l3 5.5a3.2 3.2 0 0 1-6 0ZM14.5 13.5 17.5 8l3 5.5a3.2 3.2 0 0 1-6 0Z"
                    /></svg
                  >Честности и порядочности
                </h3>
                <p>
                  Открыто говорю о перспективах дела, соблюдаю договорённости и
                  не навязываю ненужные услуги
                </p>
              </div>
            </article>
            <article class="principle" data-reveal style="--rd: 90ms">
              <span class="principle-num">02</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="M9.5 3.5A2.7 2.7 0 0 0 6.8 6.2c-1.7.4-2.8 1.8-2.8 3.6 0 .9.3 1.7.9 2.3a3.7 3.7 0 0 0 1.2 6c.5 1.4 1.8 2.4 3.4 2.4 1 0 1.9-.4 2.5-1V4.9a2.6 2.6 0 0 0-2.5-1.4Z"
                    />
                    <path
                      d="M14.5 3.5a2.7 2.7 0 0 1 2.7 2.7c1.7.4 2.8 1.8 2.8 3.6 0 .9-.3 1.7-.9 2.3a3.7 3.7 0 0 1-1.2 6c-.5 1.4-1.8 2.4-3.4 2.4-1 0-1.9-.4-2.5-1"
                    /></svg
                  >Разумности
                </h3>
                <p>Взвешенные решения на основе правового анализа</p>
              </div>
            </article>
            <article class="principle" data-reveal style="--rd: 180ms">
              <span class="principle-num">03</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="m11.5 6.5-3.3 3.2a1.6 1.6 0 0 0 2.3 2.3l2.2-2.2 5.6 5.5a1.4 1.4 0 0 1-2 2l-2.4-2.3"
                    />
                    <path
                      d="M2.5 7 7 4.5l4.5 2 4-2 6 3.5-2 5.5M13.7 17.4l-1.4 1.4a1.35 1.35 0 0 1-1.9-1.9"
                    />
                    <path d="m11.8 19.3-1 1a1.3 1.3 0 0 1-1.9-1.9" /></svg
                  >Добросовестности
                </h3>
                <p>Внимательное и ответственное отношение к делу</p>
              </div>
            </article>
            <article class="principle" data-reveal style="--rd: 270ms">
              <span class="principle-num">04</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="M7 11.5V6.8a1.6 1.6 0 0 1 3.2 0V11m0-5.4a1.6 1.6 0 0 1 3.2 0V11m0-3.4a1.6 1.6 0 0 1 3.2 0v6.2c0 3.9-2.6 6.7-6.3 6.7-3 0-4.6-1.6-6.4-4.9L2.5 12.8a1.5 1.5 0 0 1 2.4-1.8L7 13.5"
                    /></svg
                  >Принципиальности
                </h3>
                <p>
                  Последовательная защита прав и законных интересов доверителя
                </p>
              </div>
            </article>
            <article class="principle" data-reveal style="--rd: 270ms">
              <span class="principle-num">05</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"
                    />
                    <path d="M9 4V3a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v1" />
                    <path d="m9 14 2 2 4-4" />
                  </svg>
                  Ответственности
                </h3>
                <p>
                  Внимательное отношение к принятым обязательствам, соблюдение
                  согласованных сроков и качества юридической работы
                </p>
              </div>
            </article>
            <article class="principle" data-reveal style="--rd: 270ms">
              <span class="principle-num">06</span>
              <div>
                <h3>
                  <svg
                    width="22"
                    height="22"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.9"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                  >
                    <path
                      d="M5 11h14a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-6a2 2 0 0 1 2-2z"
                    />
                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                  </svg>
                  Конфиденциальности
                </h3>
                <p>
                  Бережное отношение к полученной информации, документам и
                  персональным данным доверителя
                </p>
              </div>
            </article>
          </div>
        </div>
      </section>

      <!-- ===== ОТЗЫВЫ ===== -->
      <section class="section" id="reviews">
        <div class="container">
          <div class="section-head center" data-reveal>
            <span class="section-label">Мнения доверителей</span>
            <h2 class="section-title"><span class="accent">Отзывы</span></h2>
          </div>
          <div class="reviews-wrap" data-reveal id="reviews-wrap">
            <div class="reviews-viewport" id="reviews-viewport">
              <div class="reviews-track" id="reviews-track"></div>
            </div>
            <div class="reviews-nav">
              <button
                class="review-arrow"
                id="review-prev"
                aria-label="Предыдущий отзыв"
              >
                <svg
                  width="22"
                  height="22"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.4"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="m14.5 5.5-6.5 6.5 6.5 6.5" />
                </svg>
              </button>
              <div class="reviews-dots" id="reviews-dots"></div>
              <button
                class="review-arrow"
                id="review-next"
                aria-label="Следующий отзыв"
              >
                <svg
                  width="22"
                  height="22"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.4"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path d="m9.5 5.5 6.5 6.5-6.5 6.5" />
                </svg>
              </button>
            </div>
          </div>

          <!-- ===== КНОПКА "ВСЕ ОТЗЫВЫ НА АВИТО" ===== -->
          <div class="reviews-avito" data-reveal>
            <a
              class="btn btn-outline reviews-avito-btn"
              href="https://www.avito.ru/user/395297538d1459bbecaf80fea39ad251/profile"
              target="_blank"
              rel="noreferrer noopener"
            >
              Посмотреть все отзывы на Авито
              <svg
                width="17"
                height="17"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.9"
                stroke-linecap="round"
                stroke-linejoin="round"
              >
                <path d="M5 12h14" />
                <path d="m12 5 7 7-7 7" />
              </svg>
            </a>
          </div>
        </div>
      </section>

      <!-- ===== FAQ ===== -->
      <section class="section" id="faq">
        <div class="container container-narrow">
          <div class="section-head center" data-reveal>
            <span class="section-label">FAQ</span>
            <h2 class="section-title">
              Частые <span class="accent">вопросы</span>
            </h2>
          </div>
          <div class="faq-list" data-reveal id="faq-list"></div>
        </div>
      </section>

      <!-- ===== КОНТАКТЫ ===== -->
      <section class="section" id="contacts">
        <div class="container">
          <div class="section-head" data-reveal>
            <span class="section-label">Связаться</span>
            <h2 class="section-title"><span class="accent">Контакты</span></h2>
          </div>

          <div class="contacts-grid">
            <!-- ===== ЛЕВАЯ КОЛОНКА ===== -->
            <div data-reveal="left">
              <!-- 1. Телефон и E-mail -->
              <div class="contact-cards">
                <div class="contact-card">
                  <span class="contact-card-icon">
                    <svg
                      width="21"
                      height="21"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path
                        d="M5.5 4h3l1.7 4.2-2.1 1.6a12.8 12.8 0 0 0 6.1 6.1l1.6-2.1L20 15.5v3a1.9 1.9 0 0 1-2 1.9C10.4 20 4 13.6 3.6 6a1.9 1.9 0 0 1 1.9-2Z"
                      />
                    </svg>
                  </span>
                  <small>Телефон</small>
                  <a href="tel:+79081625159">+7 (908) 162-51-59</a>
                </div>
                <div class="contact-card">
                  <span class="contact-card-icon">
                    <svg
                      width="21"
                      height="21"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <rect x="3.5" y="5.5" width="17" height="13" rx="2" />
                      <path d="m4.5 7.5 7.5 6 7.5-6" />
                    </svg>
                  </span>
                  <small>E-mail</small>
                  <a href="mailto:a.m.litonov@yandex.ru"
                    >a.m.litonov@yandex.ru</a
                  >
                </div>
              </div>

              <!-- 2. Формат работы -->
              <div class="contact-fullwidth">
                <div class="contact-fullwidth-head">
                  <span class="contact-fullwidth-icon">
                    <svg
                      width="21"
                      height="21"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <rect x="2" y="4" width="20" height="12" rx="2" />
                      <path d="M8 20h8" />
                      <path d="M12 16v4" />
                    </svg>
                  </span>
                  <h4>Формат работы</h4>
                </div>
                <p>
                  Юридическая помощь дистанционно по России. Консультации и
                  подготовка документов - по предварительному согласованию
                </p>
              </div>

              <!-- 3. Режим работы + 24/7 -->
              <div class="contact-split">
                <div class="contact-split-col">
                  <span class="contact-card-icon">
                    <svg
                      width="21"
                      height="21"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <circle cx="12" cy="12" r="8.5" />
                      <path d="M12 7.5V12l3 2" />
                    </svg>
                  </span>
                  <small>Режим работы</small>
                  <span class="val"
                    >Пн–Пт: 9:00 – 18:00<br /><span class="gold-text"
                      >Московское время (МСК)</span
                    ></span
                  >
                </div>
                <div class="contact-split-col">
                  <span class="contact-card-icon">
                    <svg
                      width="21"
                      height="21"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M12 2v4" />
                      <path d="M12 18v4" />
                      <path d="M4.93 4.93l2.83 2.83" />
                      <path d="M16.24 16.24l2.83 2.83" />
                      <path d="M2 12h4" />
                      <path d="M18 12h4" />
                      <path d="M4.93 19.07l2.83-2.83" />
                      <path d="M16.24 7.76l2.83-2.83" />
                    </svg>
                  </span>
                  <small>Обращения принимаются круглосуточно</small>
                  <span class="val"
                    >Направить сообщение или заявку можно в любое время. Ответ
                    предоставляется в рабочие часы</span
                  >
                </div>
              </div>

              <!-- 5. Мессенджеры (ПЕРЕНЕСЕНЫ СЮДА) -->
              <div class="messengers">
                <a
                  class="messenger tg"
                  href="https://t.me/AlexLitonov"
                  target="_blank"
                  rel="noreferrer"
                >
                  <svg
                    width="19"
                    height="19"
                    viewBox="0 0 24 24"
                    fill="currentColor"
                  >
                    <path
                      d="M21.9 4.1 18.8 19c-.2 1-.8 1.2-1.7.8l-4.6-3.4-2.2 2.1c-.3.3-.5.5-.9.5l.3-4.5L18 7.1c.4-.3-.1-.5-.5-.2L7.3 13.3l-4.4-1.4c-1-.3-1-1 .2-1.4l17.4-6.7c.8-.3 1.5.2 1.4.3Z"
                    />
                  </svg>
                  Написать в Telegram
                </a>
                <a
                  class="messenger mx"
                  href="https://max.ru/u/f9LHodD0cOIhsDs9QVVTfh050NUFIKBhdLBVdRRqs1pFNzHlQWDeNrgQCvg"
                  target="_blank"
                  rel="noreferrer"
                >
                  <svg
                    width="19"
                    height="19"
                    viewBox="0 0 720 720"
                    fill="currentColor"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M350.4,9.6C141.8,20.5,4.1,184.1,12.8,390.4c3.8,90.3,40.1,168,48.7,253.7,2.2,22.2-4.2,49.6,21.4,59.3,31.5,11.9,79.8-8.1,106.2-26.4,9-6.1,17.6-13.2,24.2-22,27.3,18.1,53.2,35.6,85.7,43.4,143.1,34.3,299.9-44.2,369.6-170.3C799.6,291.2,622.5,-4.6,350.4,9.6h0ZM269.4,504c-11.3,8.8-22.2,20.8-34.7,27.7-18.1,9.7-23.7-.4-30.5-16.4-21.4-50.9-24-137.6-11.5-190.9,16.8-72.5,72.9-136.3,150-143.1,78-6.9,150.4,32.7,183.1,104.2,72.4,159.1-112.9,316.2-256.4,218.6h0Z"
                    />
                  </svg>
                  Написать в MAX
                </a>
                <a
                  class="messenger imo"
                  href="https://s.imoim.net/pk5Cy2"
                  target="_blank"
                  rel="noreferrer"
                >
                  <svg
                    width="19"
                    height="19"
                    viewBox="0 0 500 500"
                    fill="currentColor"
                    xmlns="http://www.w3.org/2000/svg"
                  >
                    <path
                      d="M143.9,190.5c0,9.1-7.2,16.2-16,16.2c-9.1,0-16.2-7.2-16.2-16.2c0-8.9,7.4-16,16.4-16C136.7,174.4,143.9,181.8,143.9,190.5z"
                    />
                    <path
                      d="M113.2,230.6c0-6.8,0.2-8.6,2-11.9c2.1-4.3,7.2-7.2,12.5-7.2c5.1,0,10.2,2.9,12.3,7.2c1.8,3.3,2,4.9,2,11.9v63.5c0,6.8-0.2,8.6-2,11.9c-2.1,4.3-7.2,7.2-12.3,7.2c-5.3,0-10.3-2.9-12.5-7.2c-1.8-3.3-2-4.9-2-11.9V230.6z"
                    />
                    <path
                      d="M156.5,227.7c0-10,5.7-16.7,14.3-16.7c5.7,0,8.8,2,13.9,9.4c8-7.3,15.1-10,25.3-10c7.1,0,14.3,1.8,19.6,4.9c2.9,1.6,4.7,3.3,8,7.7c11.6-9.4,19.2-12.6,30.2-12.6c20,0,34.7,14.1,34.7,33.4V294c0,6.9-0.2,8.6-2,12c-2.2,4.3-7.3,7.3-12.4,7.3c-5.3,0-10.4-2.9-12.6-7.3c-1.8-3.3-2-4.9-2-12v-43.8c0-8.8-5.9-14.9-14.7-14.9c-8.8,0-15.1,6.1-15.1,14.9V294c0,6.9-0.2,8.6-2,12c-2.2,4.3-7.3,7.3-12.4,7.3c-5.3,0-10.4-2.9-12.6-7.3c-1.8-3.3-2-4.9-2-12v-41c0-11.2-5.5-17.7-14.9-17.7c-8.6,0-14.9,6.3-14.9,14.9V294c0,6.9-0.2,8.6-2,12c-2.2,4.3-7.3,7.3-12.4,7.3c-5.3,0-10.4-2.9-12.6-7.3c-1.8-3.3-2-4.9-2-12V227.7z"
                    />
                    <path
                      d="M395.8,226.3c8.9,9.4,13.7,22.5,13.7,36.9c0,30.1-21.8,52.7-50.8,52.7c-14.1,0-28-6-37.3-16c-9.1-9.6-13.7-22.3-13.7-37.5c0-29.3,22.2-52.1,51-52.1C372.6,210.3,386.5,216.3,395.8,226.3z M337.7,262.8c0,14.8,8.7,25.7,20.3,25.7c12,0,21.4-11.2,21.4-25.5c0-14-9.3-25.3-21.4-25.3C346.7,237.8,337.7,248.8,337.7,262.8z"
                    />
                    <path
                      d="M254.8,486.2c-49.4,0-95.2-15.2-133.1-41.1c-17.9,9.4-58.1,11.5-75.6,9.4c-25.5-3-52.2-24.1-26.5-44.7c39.9-31.8,29.2-44.4,29.2-44.4c-19.1-34.1-30-73.5-30-115.4c0-130.4,105.7-236.2,236.1-236.2c130.4,0,236.1,105.7,236.1,236.2S385.2,486.2,254.8,486.2z M254.8,48.4c-112.1,0-203,90.9-203,203.1c0,38.6,10.8,74.7,29.5,105.4c0,0,13.3,34.5-20.8,60.2c21.4,7.2,66.5-6,68.8-6c34.5,27.2,78.1,43.5,125.5,43.5c112.1,0,203-90.9,203-203.1S366.9,48.4,254.8,48.4z"
                    />
                  </svg>
                  Написать в imo
                </a>
              </div>
            </div>

            <!-- ===== ПРАВАЯ КОЛОНКА (Только форма) ===== -->
            <div data-reveal="right">
              <div class="form-card" id="form-card">
                <h3>Вам нужна помощь?</h3>
                <p>
                  Опишите ваш вопрос и оставьте контактные данные. Я свяжусь с
                  Вами для предварительного обсуждения ситуации.
                </p>
                <form id="contact-form" novalidate>
                  <input
                    class="hp-field"
                    type="text"
                    name="website"
                    tabindex="-1"
                    autocomplete="off"
                    aria-hidden="true"
                  />
                  <div class="form-row">
                    <div class="field">
                      <label for="f-name">Имя</label>
                      <input
                        id="f-name"
                        type="text"
                        name="name"
                        placeholder="Ваше имя"
                      />
                    </div>
                    <div class="field">
                      <label for="f-surname">Фамилия</label>
                      <input
                        id="f-surname"
                        type="text"
                        name="surname"
                        placeholder="Ваша фамилия"
                      />
                    </div>
                  </div>
                  <div class="form-row">
                    <div class="field" id="field-phone">
                      <label for="f-phone"
                        >Телефон <span class="req">*</span></label
                      >
                      <input
                        id="f-phone"
                        type="tel"
                        name="phone"
                        placeholder="+7 (___) ___-__-__"
                      />
                      <span class="field-error"
                        >Введите корректный номер телефона</span
                      >
                    </div>
                    <div class="field" id="field-email">
                      <label for="f-email">E-mail</label>
                      <input
                        id="f-email"
                        type="email"
                        name="email"
                        placeholder="you@mail.ru"
                      />
                      <span class="field-error">Проверьте формат e-mail</span>
                    </div>
                  </div>
                  <div class="field">
                    <label for="f-comment">Комментарий</label>
                    <textarea
                      id="f-comment"
                      name="comment"
                      placeholder="Кратко опишите вашу ситуацию…"
                    ></textarea>
                  </div>
                  <label class="consent" id="consent-label">
                    <input type="checkbox" id="consent-check" />
                    <span class="consent-box">
                      <svg
                        width="14"
                        height="14"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2.4"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                      >
                        <path d="m5 12.5 4.5 4.5L19 7.5" />
                      </svg>
                    </span>
                    <span class="consent-text">
                      Нажимая «Отправить заявку», я даю согласие на обработку
                      персональных данных в соответствии с Федеральным законом
                      от 27.07.2006 № 152-ФЗ «О персональных данных» и
                      подтверждаю, что ознакомлен(а) с
                      <button type="button" id="btn-privacy">
                        Политикой в отношении обработки персональных данных
                      </button>
                    </span>
                  </label>
                  <p class="consent-error" id="consent-error">
                    Необходимо согласие на обработку персональных данных
                  </p>
                  <p
                    class="form-send-error"
                    id="form-error"
                    style="display: none"
                    role="alert"
                  >
                    Не удалось отправить заявку — проверьте подключение к
                    интернету. Позвоните по номеру
                    <a href="tel:+79081625159">+7 (908) 162-51-59</a> или
                    напишите в Telegram — либо повторите попытку.
                  </p>
                  <button
                    type="submit"
                    class="btn btn-gold form-submit"
                    id="form-submit"
                  >
                    Отправить заявку
                    <svg
                      width="17"
                      height="17"
                      viewBox="0 0 24 24"
                      fill="none"
                      stroke="currentColor"
                      stroke-width="1.9"
                      stroke-linecap="round"
                      stroke-linejoin="round"
                    >
                      <path d="M21 3 10.5 13.5M21 3l-7 18-3.5-7.5L3 10l18-7Z" />
                    </svg>
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- ===== ПОДВАЛ ===== -->
    <footer class="footer">
      <div class="container">
        <div class="footer-grid">
          <div>
            <a href="#top" class="logo" style="margin-bottom: 20px" data-scroll>
              <span class="logo-mark">
                <img
                  src="./logo.png"
                  alt=""
                  onerror="
                    this.src =
                      'data:image/svg+xml;utf8,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 92 92%22><rect width=%2292%22 height=%2292%22 rx=%2216%22 fill=%22%230b1220%22/><rect x=%227%22 y=%227%22 width=%2278%22 height=%2278%22 rx=%2211%22 fill=%22none%22 stroke=%22%23c9a45c%22 stroke-opacity=%22.45%22 stroke-width=%222%22/><text x=%2246%22 y=%2261%22 font-family=%22Arial%22 font-size=%2246%22 font-weight=%22bold%22 fill=%22%23c9a45c%22 text-anchor=%22middle%22>Л</text></svg>'
                  "
                />
              </span>
              <span class="logo-text"
                ><strong>Юрист Литонов</strong
                ><span>Н. Новгород · Нижегородская область</span></span
              >
            </a>
            <p>
              Квалифицированная юридическая помощь физическим и юридическим
              лицам. Более 500 лет в юриспруденции. Защита прав и законных
              интересов до конца.
            </p>
          </div>
          <div>
            <h4>Разделы</h4>
            <div class="footer-nav">
              <a href="#about" data-scroll>Обо мне</a>
              <a href="#services" data-scroll>Услуги юриста</a>
              <a href="#reviews" data-scroll>Отзывы</a>
              <a href="#faq" data-scroll>Частые вопросы</a>
              <a href="#contacts" data-scroll>Контакты</a>
            </div>
          </div>
          <div>
            <h4>Контакты</h4>
            <div class="footer-contacts">
              <a href="tel:+79081625159"
                ><svg
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.9"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <path
                    d="M5.5 4h3l1.7 4.2-2.1 1.6a12.8 12.8 0 0 0 6.1 6.1l1.6-2.1L20 15.5v3a1.9 1.9 0 0 1-2 1.9C10.4 20 4 13.6 3.6 6a1.9 1.9 0 0 1 1.9-2Z"
                  />
                </svg>
                +7 (908) 162-51-59</a
              >
              <a href="mailto:a.m.litonov@yandex.ru"
                ><svg
                  width="16"
                  height="16"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="1.9"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                >
                  <rect x="3.5" y="5.5" width="17" height="13" rx="2" />
                  <path d="m4.5 7.5 7.5 6 7.5-6" />
                </svg>
                a.m.litonov@yandex.ru</a
              >
            </div>
          </div>
        </div>
        <div class="footer-bottom">
          <span
            >© 2026 Юрист Литонов Александр Михайлович. Все права
            защищены.</span
          >
          <button id="btn-privacy-footer">
            Политика обработки персональных данных
          </button>
        </div>
      </div>
    </footer>

    <!-- Кнопка наверх -->
    <button class="to-top" id="to-top" aria-label="Наверх">
      <svg
        width="21"
        height="21"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2.2"
        stroke-linecap="round"
        stroke-linejoin="round"
      >
        <path d="M12 19V5M6 11l6-6 6 6" />
      </svg>
    </button>

    <!-- Модалка политики -->
    <div
      class="modal-overlay"
      id="privacy-modal"
      role="dialog"
      aria-modal="true"
      aria-label="Политика обработки персональных данных"
    >
      <div class="modal">
        <button class="modal-close" id="modal-close" aria-label="Закрыть">
          <svg
            width="18"
            height="18"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.2"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M6 6l12 12M18 6 6 18" />
          </svg>
        </button>
        <h3>Политика в отношении обработки персональных данных</h3>
        <p>
          Настоящая политика определяет порядок обработки персональных данных
          пользователей сайта юриста Литонова Александра Михайловича в
          соответствии с Федеральным законом от 27.07.2006 № 152-ФЗ «О
          персональных данных».
        </p>
        <p>
          <b style="color: var(--text)">1. Какие данные обрабатываются.</b>
          Через форму обратной связи вы передаёте: имя, фамилию, номер телефона,
          адрес электронной почты и содержание комментария. Данные используются
          исключительно для связи с вами и подготовки консультации.
        </p>
        <p>
          <b style="color: var(--text)">2. Правовое основание.</b> Данные
          обрабатываются с вашего согласия, выражаемого отметкой
          соответствующего поля перед отправкой формы.
        </p>
        <p>
          <b style="color: var(--text)">3. Хранение и защита.</b> Данные не
          передаются третьим лицам, за исключением случаев, предусмотренных
          законодательством РФ, и хранятся с соблюдением необходимых мер защиты.
        </p>
        <p>
          <b style="color: var(--text)">4. Ваши права.</b> Вы можете в любой
          момент отозвать согласие, запросить уточнение или удаление своих
          данных, направив обращение на e-mail a.m.litonov@yandex.ru или по
          телефону +7 (908) 162-51-59.
        </p>
      </div>
    </div>

    <script type="module" src="./src/app.js"></script>
  </body>
</html>
