@extends('layouts.app')

@section('title', 'Маршрутизация в Laravel')

@section('content')
    <div class="wrap hero">
        <div class="badge"><span class="dot"></span> Практическая работа · Laravel 12</div>
        <h1>Маршруты учебного проекта</h1>
        <p class="lead">
            Шесть маршрутов в <code>routes/web.php</code>: с обязательными и необязательными
            параметрами, ограничением <code>whereNumber()</code> и именами. Каждый адрес можно
            открыть и увидеть, как Laravel передаёт значения из адреса в обработчик.
        </p>
        <div class="actions">
            <a class="btn btn-primary" href="/user/7">Открыть /user/7</a>
            <a class="btn btn-ghost" href="/hello/Анна">Открыть /hello/Анна</a>
            <a class="btn btn-ghost" href="/posts/3/comments/12">Два параметра</a>
        </div>
    </div>

    <section class="wrap">
        <h2 class="section-title">Все маршруты проекта</h2>
        <p class="section-sub">Та же таблица, что выводит команда <code>php artisan route:list</code>.</p>
        <div class="panel">
            <table>
                <thead>
                <tr>
                    <th>Метод</th>
                    <th>Адрес</th>
                    <th>Имя</th>
                    <th>Ответ</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>GET</td>
                    <td><a href="/">/</a></td>
                    <td><code>home</code></td>
                    <td>Главная страница</td>
                </tr>
                <tr>
                    <td>GET</td>
                    <td><a href="/about">/about</a></td>
                    <td>—</td>
                    <td>Страница о нашем проекте</td>
                </tr>
                <tr>
                    <td>GET</td>
                    <td><a href="/user/7">/user/{id}</a></td>
                    <td><code>user.show</code></td>
                    <td>Страница пользователя №7</td>
                </tr>
                <tr>
                    <td>GET</td>
                    <td><a href="/hello/Анна">/hello/{name?}</a></td>
                    <td><code>hello</code></td>
                    <td>Привет, Анна!</td>
                </tr>
                <tr>
                    <td>GET</td>
                    <td><a href="/posts/3/comments/12">/posts/{post}/comments/{comment}</a></td>
                    <td>—</td>
                    <td>Статья №3, комментарий №12</td>
                </tr>
                <tr>
                    <td>GET</td>
                    <td><a href="/posts/5">/posts/{id}</a></td>
                    <td><code>posts.show</code></td>
                    <td>Просмотр статьи №5</td>
                </tr>
                </tbody>
            </table>
        </div>
    </section>

    <section class="wrap">
        <h2 class="section-title">Проверка через Artisan</h2>
        <p class="section-sub">Команда показывает метод, адрес, имя и обработчик каждого маршрута.</p>
        <div class="snippet">php artisan route:list --except-vendor

GET|HEAD  /                                home › routes/web.php:21
GET|HEAD  about                            routes/web.php:26
GET|HEAD  hello/{name?}                    hello › routes/web.php:41
GET|HEAD  posts/{post}/comments/{comment}  routes/web.php:51
GET|HEAD  posts/{id}                       posts.show › routes/web.php:60
GET|HEAD  user/{id}                        user.show › routes/web.php:31</div>
        <p class="note">
            Если адрес не подходит под ограничение <code>whereNumber('id')</code>,
            например <code>/user/abc</code>, Laravel вернёт ошибку <b>404</b>.
        </p>
    </section>
@endsection
