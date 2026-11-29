# AI log — лабораторная работа 9

**Фокус:** JavaScript, DOM, preview изображений, fetch/JSON, загрузка и Flysystem. `sandbox/js-basics` демонстрирует выбор JPEG/PNG/WebP до 5 MB, освобождение object URL и получение JSON. `MediaStorage` проверяет MIME на сервере, размер, dimensions, создаёт случайный storage key и SHA-256; физическое хранилище находится в `var/storage/media`.

**Проверка:** `lint:yaml config`, PHPUnit; проверить подмену расширения, MIME, файл >5 MB, dimensions >6000, пустой файл, path traversal и доступ к удалению. Миниатюра до 400×400 создаётся в отдельном storage key; удаление требует manager role и CSRF. Перед демонстрацией проверить эти сценарии на реальных изображениях и MySQL.
