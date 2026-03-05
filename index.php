<?php
$config = require __DIR__ . '/config.php';
$c = $config;
?><!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($c['site_title']) ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<!-- Header -->
<header class="header" id="header">
    <div class="container header__inner">
        <a href="#" class="logo">
            <span class="logo__icon">
                <svg viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect x="4" y="8" width="32" height="20" rx="3" stroke="#0a1e96" stroke-width="2.5" fill="none"/>
                    <line x1="12" y1="32" x2="12" y2="36" stroke="#0a1e96" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="16" y1="32" x2="16" y2="36" stroke="#0a1e96" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="20" y1="32" x2="20" y2="36" stroke="#0a1e96" stroke-width="2.5" stroke-linecap="round"/>
                    <line x1="24" y1="32" x2="24" y2="36" stroke="#0a1e96" stroke-width="2.5" stroke-linecap="round"/>
                    <rect x="8" y="12" width="24" height="4" rx="1" fill="#0a1e96" opacity="0.15"/>
                </svg>
            </span>
            <?= htmlspecialchars($c['logo_text']) ?>
        </a>
        <nav class="nav" id="nav">
            <?php foreach ($c['nav'] as $item): ?>
                <a href="<?= htmlspecialchars($item['href']) ?>"><?= htmlspecialchars($item['title']) ?></a>
            <?php endforeach; ?>
        </nav>
        <button class="burger" id="burger" aria-label="Меню">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<!-- Contacts bar -->
<div class="contacts-bar">
    <div class="container contacts-bar__inner">
        <?php $cb = $c['contacts_bar']; ?>
        <a href="tel:<?= htmlspecialchars(preg_replace('/[^+0-9]/', '', $cb['phone'])) ?>" class="contacts-bar__item">
            <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.24 1.01l-2.2 2.2z"/></svg>
            <?= htmlspecialchars($cb['phone']) ?>
        </a>
        <span class="contacts-bar__item">
            <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/></svg>
            <?= htmlspecialchars($cb['address']) ?>
        </span>
        <span class="contacts-bar__item">
            <svg viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 2.17.56 4.15 1.58 5.88L2 22l4.33-1.65a9.83 9.83 0 004.71 1.2h.01c5.46 0 9.91-4.45 9.91-9.91A9.87 9.87 0 0012.04 2z"/></svg>
            <?= htmlspecialchars($cb['skype']) ?>
        </span>
        <a href="mailto:<?= htmlspecialchars($cb['email']) ?>" class="contacts-bar__item">
            <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
            <?= htmlspecialchars($cb['email']) ?>
        </a>
        <span class="contacts-bar__item">
            <svg viewBox="0 0 24 24"><path d="M12.04 2C6.58 2 2.13 6.45 2.13 11.91c0 2.17.56 4.15 1.58 5.88L2 22l4.33-1.65a9.83 9.83 0 004.71 1.2h.01c5.46 0 9.91-4.45 9.91-9.91A9.87 9.87 0 0012.04 2z"/></svg>
            <?= htmlspecialchars($cb['viber']) ?>
        </span>
    </div>
</div>

<!-- Hero -->
<?php $heroHasImg = !empty($c['hero']['bg_image']) && file_exists(__DIR__ . '/' . $c['hero']['bg_image']); ?>
<section class="hero<?= $heroHasImg ? '' : ' hero--placeholder' ?>" style="<?= $heroHasImg ? "background-image: url('" . htmlspecialchars($c['hero']['bg_image']) . "')" : '' ?>">
    <div class="container">
        <div class="hero__content">
            <h1 class="hero__heading"><?= htmlspecialchars($c['hero']['heading']) ?></h1>
            <p class="hero__sub"><?= htmlspecialchars($c['hero']['sub'] ?? 'Качественное климатическое оборудование с профессиональным монтажом и гарантией') ?></p>
            <a href="<?= htmlspecialchars($c['hero']['button_href']) ?>" class="btn"><?= htmlspecialchars($c['hero']['button_text']) ?></a>
        </div>
    </div>
</section>

<!-- About -->
<section class="section" id="about">
    <div class="container">
        <div class="about__grid">
            <div class="reveal">
                <div class="section__label"><?= htmlspecialchars($c['about']['label']) ?></div>
                <h2 class="section__heading"><?= htmlspecialchars($c['about']['heading']) ?></h2>
                <p class="about__text"><?= htmlspecialchars($c['about']['text']) ?></p>
            </div>
            <div class="about__image reveal reveal-delay-2">
                <?php if (!empty($c['about']['image']) && file_exists(__DIR__ . '/' . $c['about']['image'])): ?>
                <img src="<?= htmlspecialchars($c['about']['image']) ?>" alt="О компании" loading="lazy">
                <?php else: ?>
                <div class="about__image--placeholder">
                    <svg width="64" height="64" viewBox="0 0 40 40" fill="none"><rect x="4" y="8" width="32" height="20" rx="3" stroke="#fff" stroke-width="2" fill="none"/><line x1="12" y1="32" x2="12" y2="36" stroke="#fff" stroke-width="2" stroke-linecap="round"/><line x1="16" y1="32" x2="16" y2="36" stroke="#fff" stroke-width="2" stroke-linecap="round"/><line x1="20" y1="32" x2="20" y2="36" stroke="#fff" stroke-width="2" stroke-linecap="round"/><line x1="24" y1="32" x2="24" y2="36" stroke="#fff" stroke-width="2" stroke-linecap="round"/></svg>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- Services -->
<section class="section section--gray" id="services">
    <div class="container">
        <div class="reveal">
            <div class="section__label"><?= htmlspecialchars($c['services']['label']) ?></div>
            <h2 class="section__heading"><?= htmlspecialchars($c['services']['heading']) ?></h2>
        </div>
        <div class="services__grid">
            <?php foreach ($c['services']['items'] as $i => $service): ?>
            <div class="service-card reveal reveal-delay-<?= $i + 1 ?>">
                <div class="service-card__icon">
                    <?php if ($service['icon'] === 'snowflake'): ?>
                    <svg viewBox="0 0 24 24"><path d="M20.79 13.95l-1.39-.85 1.19-.69a.5.5 0 00-.5-.87l-1.69.98L13 9.28V7l1.35-1.35a.5.5 0 00-.7-.7L12 6.59l-1.65-1.64a.5.5 0 00-.7.7L11 7v2.28L5.6 12.52l-1.69-.98a.5.5 0 00-.5.87l1.19.69-1.39.85a.5.5 0 00.5.87l1.89-1.16L11 17.44V20l-1.65 1.65a.5.5 0 00.7.7L11 21.41V20l1.65 1.65a.5.5 0 00.35.15.5.5 0 00.35-.85L13 20v-2.56l5.4-3.78 1.89 1.16a.5.5 0 00.5-.87zM12 15.28L7.4 12 12 8.72 16.6 12 12 15.28z"/></svg>
                    <?php elseif ($service['icon'] === 'tools'): ?>
                    <svg viewBox="0 0 24 24"><path d="M22.7 19l-9.1-9.1c.9-2.3.4-5-1.5-6.9-2-2-5-2.4-7.4-1.3L9 6 6 9 1.6 4.7C.4 7.1.9 10.1 2.9 12.1c1.9 1.9 4.6 2.4 6.9 1.5l9.1 9.1c.4.4 1 .4 1.4 0l2.3-2.3c.5-.4.5-1.1.1-1.4z"/></svg>
                    <?php elseif ($service['icon'] === 'wrench'): ?>
                    <svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 000 1.4l1.6 1.6a1 1 0 001.4 0l3.77-3.77a6 6 0 01-7.94 7.94l-6.91 6.91a2.12 2.12 0 01-3-3l6.91-6.91a6 6 0 017.94-7.94l-3.76 3.76z"/></svg>
                    <?php endif; ?>
                </div>
                <h3 class="service-card__title"><?= htmlspecialchars($service['title']) ?></h3>
                <p class="service-card__text"><?= htmlspecialchars($service['text']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Advantages -->
<section class="advantages">
    <div class="container">
        <div class="reveal">
            <div class="section__label"><?= htmlspecialchars($c['advantages']['label']) ?></div>
            <h2 class="section__heading"><?= htmlspecialchars($c['advantages']['heading']) ?></h2>
        </div>
        <div class="advantages__grid">
            <?php foreach ($c['advantages']['items'] as $i => $adv): ?>
            <div class="advantage reveal reveal-delay-<?= $i + 1 ?>">
                <div class="advantage__number" data-count="<?= htmlspecialchars($adv['number']) ?>"><?= htmlspecialchars($adv['number']) ?></div>
                <div class="advantage__text"><?= htmlspecialchars($adv['text']) ?></div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Contacts -->
<section class="section section--gray" id="contacts">
    <div class="container">
        <div class="contact__grid">
            <div class="contact__info reveal">
                <div class="section__label"><?= htmlspecialchars($c['contact_form']['label']) ?></div>
                <h2 class="section__heading"><?= htmlspecialchars($c['contact_form']['heading']) ?></h2>
                <p class="contact__text"><?= htmlspecialchars($c['contact_form']['text']) ?></p>
                <div class="contact__details">
                    <div class="contact__detail">
                        <svg viewBox="0 0 24 24"><path d="M6.62 10.79a15.05 15.05 0 006.59 6.59l2.2-2.2a1 1 0 011.01-.24c1.12.37 2.33.57 3.58.57a1 1 0 011 1V20a1 1 0 01-1 1A17 17 0 013 4a1 1 0 011-1h3.5a1 1 0 011 1c0 1.25.2 2.46.57 3.58a1 1 0 01-.24 1.01l-2.2 2.2z"/></svg>
                        <?= htmlspecialchars($c['contacts_bar']['phone']) ?>
                    </div>
                    <div class="contact__detail">
                        <svg viewBox="0 0 24 24"><path d="M20 4H4c-1.1 0-2 .9-2 2v12c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/></svg>
                        <?= htmlspecialchars($c['contacts_bar']['email']) ?>
                    </div>
                    <div class="contact__detail">
                        <svg viewBox="0 0 24 24"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5A2.5 2.5 0 1112 6.5a2.5 2.5 0 010 5z"/></svg>
                        <?= htmlspecialchars($c['contacts_bar']['address']) ?>
                    </div>
                </div>
            </div>
            <form class="form reveal reveal-delay-2" action="submit.php" method="post">
                <?php if (($_GET['status'] ?? '') === 'ok'): ?>
                <div class="form__alert form__alert--ok">Заявка отправлена! Мы скоро свяжемся с вами.</div>
                <?php elseif (($_GET['status'] ?? '') === 'error'): ?>
                <div class="form__alert form__alert--error">Заполните обязательные поля.</div>
                <?php endif; ?>
                <input class="form__input" type="text" name="name" placeholder="Ваше имя" required>
                <input class="form__input" type="tel" name="phone" placeholder="Телефон" required>
                <input class="form__input" type="email" name="email" placeholder="E-mail">
                <textarea class="form__input form__textarea" name="message" placeholder="Сообщение"></textarea>
                <button type="submit" class="btn btn--filled"><?= htmlspecialchars($c['contact_form']['button_text']) ?></button>
            </form>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="footer">
    <div class="container">
        <p class="footer__text"><?= htmlspecialchars($c['footer']['text']) ?></p>
        <p><?= htmlspecialchars($c['footer']['copyright']) ?></p>
    </div>
</footer>

<script>
// Burger toggle with X animation
const burger = document.getElementById('burger');
const nav = document.getElementById('nav');

burger.addEventListener('click', function () {
    this.classList.toggle('burger--active');
    nav.classList.toggle('nav--open');
});

document.querySelectorAll('.nav a').forEach(function (link) {
    link.addEventListener('click', function () {
        burger.classList.remove('burger--active');
        nav.classList.remove('nav--open');
    });
});

// Header shadow on scroll
const header = document.getElementById('header');
window.addEventListener('scroll', function () {
    header.classList.toggle('header--scrolled', window.scrollY > 10);
}, { passive: true });

// Reveal on scroll (IntersectionObserver)
const reveals = document.querySelectorAll('.reveal');
const observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

reveals.forEach(function (el) { observer.observe(el); });

// Counter animation for advantage numbers
const countEls = document.querySelectorAll('.advantage__number[data-count]');
const countObserver = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
        if (!entry.isIntersecting) return;
        const el = entry.target;
        const raw = el.dataset.count;
        const match = raw.match(/^(\d+)/);
        if (!match) return;
        const target = parseInt(match[1], 10);
        const suffix = raw.slice(match[1].length);
        let current = 0;
        const step = Math.max(1, Math.ceil(target / 40));
        const interval = setInterval(function () {
            current += step;
            if (current >= target) {
                current = target;
                clearInterval(interval);
            }
            el.textContent = current + suffix;
        }, 30);
        countObserver.unobserve(el);
    });
}, { threshold: 0.5 });

countEls.forEach(function (el) { countObserver.observe(el); });
</script>

</body>
</html>
