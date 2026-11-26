# Laravel Routing — практическая работа

Учебный проект по теме **«Маршрутизация в Laravel»**.

В проекте описано 6 маршрутов: с обязательными и необязательными параметрами,
ограничением `whereNumber()` и именами. Каждый адрес проверен в браузере,
список маршрутов выводится командой `php artisan route:list`.

- **Репозиторий:** https://github.com/maxon206/laravel-routing
- **Отчёт:** [REPORT.docx](REPORT.docx)

## Что сделано

| Пункт задания | Где посмотреть |
|---|---|
| 5–6 маршрутов | `routes/web.php` |
| Параметры из адреса | `/user/{id}`, `/hello/{name?}`, `/posts/{post}/comments/{comment}`, `/posts/{id}` |
| Именованные маршруты | `home`, `user.show`, `hello`, `posts.show` |
| Проверка в браузере | скриншоты в `REPORT.docx` |
| Вывод `route:list` | скриншот в `REPORT.docx` |

## Стек

- PHP 8.3
- Laravel 12.74
- Composer 2.11
- SQLite (база по умолчанию)
- Blade, CSS (без сборки фронтенда)

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

Сайт откроется по адресу **http://127.0.0.1:8000**.

## Маршруты

```php
Route::get('/', ...)->name('home');
Route::get('/about', ...);
Route::get('/user/{id}', ...)->whereNumber('id')->name('user.show');
Route::get('/hello/{name?}', ...)->name('hello');
Route::get('/posts/{post}/comments/{comment}', ...);
Route::get('/posts/{id}', ...)->whereNumber('id')->name('posts.show');
```

Проверка списка маршрутов:

```bash
php artisan route:list --except-vendor
```

## Скриншоты

Все скриншоты находятся в папке [`docs/screenshots`](docs/screenshots) и вставлены
в отчёт `REPORT.docx`.

## Автор

Максим Макаров, 2026.
