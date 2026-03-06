<?php

$route = $_GET['route'] ?? 'home';

//данные для страниц (пока статичные заглушки).
$titles = [
    'home' => 'QPICK – аксессуары для iPhone',
    'cart' => 'Корзина – QPICK',
    'service' => 'Условия сервиса – QPICK',
    'contacts' => 'Контакты – QPICK',
];

// Простая функция рендера представлений.
function render(string $view, array $params = []): void {
    extract($params);
    include __DIR__ . '/../views/layout/base.php';
}

switch ($route) {
    case 'home':
    default:
        render('home', ['pageTitle' => $titles['home']]);
        break;
    case 'cart':
        render('cart', ['pageTitle' => $titles['cart']]);
        break;
    case 'service':
        render('service', ['pageTitle' => $titles['service']]);
        break;
    case 'contacts':
        render('contacts', ['pageTitle' => $titles['contacts']]);
        break;
}

