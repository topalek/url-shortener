# URL Shortener + QR Service

Сервис коротких ссылок с генерацией QR-кода.

## Стек

- PHP 8.4
- Yii2 (Basic)
- MariaDB
- jQuery
- Bootstrap
- Docker / Docker Compose

Проект не использует API сторонних сервисов.

---

## Возможности

- Валидация URL (http / https)
- Проверка доступности ресурса
- Генерация короткой ссылки
- Генерация QR-кода
- Редирект по короткой ссылке
- Логирование IP переходов
- Счётчик переходов
- Ajax без перезагрузки страницы

---

## Требования

- Docker
- Docker Compose

Проверка установки:

```bash
docker --version
docker compose version
```

# URL Shortener

Тестовое задание для демонстрации навыков backend-разработки на Yii2 с использованием Docker.

## Разворачивание проекта

### 1. Клонировать репозиторий
```bash
git clone https://gitflic.ru/project/topalek/url-shortener
cd url-shortener
```

### 2. Запустить контейнеры
```bash
docker compose up -d --build
```

### 3. Установить зависимости
```bash
docker compose exec app composer install
```

### 4. Выполнить миграции
```bash
docker compose exec app php yii migrate
```

> Подтвердить выполнение миграций в консоли.

### 5. Открыть проект

Перейти в браузере: [http://localhost:8080](http://localhost:8080)

---

## Подключение к базе данных

| Параметр | Значение |
|----------|----------|
| Host | localhost |
| Port | 3307 |
| Database | shortener |
| User | shortener |
| Password | shortener |

---

## Полезные команды

Остановить контейнеры:
```bash
docker compose down
```

Удалить контейнеры и volume базы данных:
```bash
docker compose down -v
```

Войти в контейнер приложения:
```bash
docker compose exec app bash
```

Проверить расширения PHP:
```bash
docker compose exec app php -m
```

---

## Принцип работы

**Создание короткой ссылки:**
1. Пользователь вводит URL.
2. Ajax отправляет запрос в контроллер.
3. Выполняется валидация URL, проверка доступности, сохранение в БД, генерация `short_code` и QR-кода.

**Переход по короткой ссылке:**
1. Логируется IP пользователя.
2. Увеличивается счётчик переходов.
3. Выполняется редирект на исходный URL.