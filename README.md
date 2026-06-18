# News Portal (Новостной портал)

Полнофункциональный веб-сервис новостного портала с системой пользователей, социальными взаимодействиями и мессенджером.

## Описание проекта

Проект представляет собой платформу, где пользователи могут читать новости, оставлять реакции и комментарии, а также общаться друг с другом в личных сообщениях. Реализована полноценная система профилей с возможностью загрузки аватаров. Администраторы могут управлять контентом через админ-панель.

## Технологический стек

- **Backend:** Laravel 13, PHP 8.4
- **Database:** PostgreSQL 17
- **Frontend:** HTML5, Bootstrap 5, Vanilla JavaScript
- **Иконки:** Font Awesome 6

## Функционал

### 1. Пользовательская система
- **Авторизация и Регистрация:** Защищенная система входа с хешированием паролей
- **Профиль пользователя:**
  - Редактирование информации «О себе», города и даты рождения
  - Загрузка аватара
  - Отображение статуса "Online/Offline" (таймаут 5 минут)
- **Роли:** Admin и User

### 2. Новости
- **Лента новостей:** Вывод статей с пагинацией
- **Сортировка и Поиск:** Фильтрация по заголовку, категориям, тегам
- **Создание постов:** Авторизованные пользователи могут создавать статьи с картинками
- **Просмотр:** Детальная страница новости с автором, датой и количеством просмотров

### 3. Социальные функции
- **Реакции (Лайки/Дизлайки):**
  - Возможность оценивать новости
  - Возможность оценивать комментарии
  - Защита от накрутки (один голос на сущность)
- **Комментарии:**
  - Текстовые комментарии
  - Прикрепление изображений к комментариям
  - Поддержка отправки по Ctrl+Enter
  - Emoji-picker (меню выбора смайликов)
  - Вложенные ответы на комментарии

### 4. Мессенджер (Чат)
- **Личные сообщения:** Приватные диалоги между пользователями
- **Real-time обновление:** Опрос сервера каждые 3 секунд
- **Статусы сообщений:** Отметка о прочтении (is_read)
- **Счетчик непрочитанных:** Бейджи с количеством новых сообщений

### 5. Админ-панель
- **Дашборд:** Статистика по статьям, комментариям, пользователям
- **Управление статьями:** CRUD операции
- **Управление категориями:** Создание, редактирование, удаление
- **Управление тегами:** Создание, редактирование, удаление

## Установка и запуск

### Предварительные требования
- PHP 8.4+
- PostgreSQL 17+
- Composer

### Шаги установки

1. **Клонируйте проект:**
   ```bash
   git clone https://github.com/AlexMaster168/news-portal-laravel.git
   cd news-portal-laravel
   ```

2. **Установите зависимости:**
   ```bash
   composer install
   ```

3. **Настройте .env:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Настройте подключение к PostgreSQL в .env:**
   ```
   DB_CONNECTION=pgsql
   DB_HOST=127.0.0.1
   DB_PORT=5432
   DB_DATABASE=news_portal
   DB_USERNAME=postgres
   DB_PASSWORD=your_password
   ```

5. **Создайте базу данных:**
   ```bash
   psql -U postgres -c "CREATE DATABASE news_portal;"
   ```

6. **Запустите миграции и сидеры:**
   ```bash
   php artisan migrate --seed
   ```

7. **Создайте symbolic link для storage:**
   ```bash
   php artisan storage:link
   ```

8. **Запустите сервер:**
   ```bash
   php artisan serve
   ```

9. **Откройте в браузере:** http://localhost:8000

### Тестовые аккаунты
- **Admin:** admin@example.com / password
- **User:** john@example.com / password

## Структура проекта

```
news-portal/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/           # Админ контроллеры
│   │   │   ├── Auth/            # Авторизация
│   │   │   ├── ArticleController.php
│   │   │   ├── CategoryController.php
│   │   │   ├── CommentController.php
│   │   │   ├── CommentReactionController.php
│   │   │   ├── HomeController.php
│   │   │   ├── MessageController.php
│   │   │   ├── ProfileController.php
│   │   │   ├── ReactionController.php
│   │   │   └── UserArticleController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php
│   └── Models/
│       ├── Article.php
│       ├── Category.php
│       ├── Comment.php
│       ├── CommentReaction.php
│       ├── Message.php
│       ├── Reaction.php
│       ├── Tag.php
│       └── User.php
├── database/
│   ├── migrations/              # Миграции базы данных
│   └── seeders/                 # Сидеры для тестовых данных
├── resources/
│   └── views/
│       ├── admin/               # Шаблоны админки
│       ├── articles/            # Шаблоны статей
│       ├── auth/                # Шаблоны авторизации
│       ├── categories/          # Шаблоны категорий
│       ├── layouts/             # Основные шаблоны
│       ├── messages/            # Шаблоны мессенджера
│       ├── profile/             # Шаблоны профиля
│       └── user-articles/       # Шаблоны пользовательских статей
├── routes/
│   └── web.php                  # Маршруты
└── docs/
    └── screenshots/             # Скриншоты приложения
```

## Структура базы данных (ER Diagram)

![ER Diagram](docs/er-diagram.png)

> Исходный файл: [docs/er-diagram.excalidraw](docs/er-diagram.excalidraw) (открывается в [excalidraw.com](https://excalidraw.com))

### Описание сущностей:

1. **Users** - Пользователи системы
   - PK id, name, email, password, avatar, bio, location, birth_date, is_admin, last_seen_at

2. **Articles** - Статьи/Новости
   - PK id, FK user_id, FK category_id, title, slug, excerpt, content, image, is_featured, is_published, published_at, views

3. **Categories** - Категории статей
   - PK id, name, slug, description

4. **Tags** - Теги для статей
   - PK id, name, slug

5. **Article_Tag** - Связь many-to-many между статьями и тегами
   - FK article_id, FK tag_id

6. **Comments** - Комментарии к статьям
   - PK id, FK user_id, FK article_id, FK parent_id, body, image

7. **Reactions** - Реакции на статьи (лайки/дизлайки)
   - PK id, FK user_id, FK article_id, is_like

8. **Comment_Reactions** - Реакции на комментарии
   - PK id, FK user_id, FK comment_id, is_like

9. **Messages** - Личные сообщения
   - PK id, FK sender_id, FK receiver_id, body, is_read

## Скриншоты приложения

### Главная страница (авторизован)
![Home Logged In](docs/screenshots/home-loggedin.png)

### Просмотр статьи (с реакциями и комментариями)
![Article Detail](docs/screenshots/article-detail.png)

### Профиль пользователя
![Profile](docs/screenshots/profile.png)

### Мои статьи
![My Articles](docs/screenshots/my-articles.png)

### Создание статьи (с загрузкой картинки)
![Create Article](docs/screenshots/create-article.png)

### Мессенджер
![Messages](docs/screenshots/messages.png)

### Админ-панель
![Admin Dashboard](docs/screenshots/admin-dashboard.png)

### Управление категориями
![Admin Categories](docs/screenshots/admin-categories.png)

### Управление тегами
![Admin Tags](docs/screenshots/admin-tags.png)

## Лицензия

MIT License