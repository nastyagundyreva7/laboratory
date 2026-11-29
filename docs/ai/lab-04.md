# AI log — лабораторная работа 4

**Фокус:** HTML, CSS, Twig, Symfony Forms и Validator. Учебная разметка и адаптивные стили находятся в `sandbox/frontend`; Twig использует общий `base.html.twig`, наследование, меню, карточки и таблицы. Форма управления студентами использует `StudentType`, CSRF и серверную валидацию Entity. Фильтр списка ограничивает сортировку whitelist полей.

**Проверка:** `php bin/console lint:twig templates`, `lint:yaml config`, `debug:validator`, PHPUnit. Проверить ширины 1280/768/360 px, label/for, keyboard focus, XSS-строки и CSRF. Полный набор негативных functional tests ещё требует запуска/доработки.
