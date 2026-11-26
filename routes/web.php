<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Маршруты учебного проекта «Маршрутизация в Laravel»
|--------------------------------------------------------------------------
|
| В файле описано 6 маршрутов: 4 из них принимают параметры из адреса,
| 4 имеют имя (home, user.show, hello, posts.show).
|
*/

// Общий шаблон страницы: заголовок, текст, параметры из адреса, имя маршрута.
$page = function (string $title, string $text, array $params = [], ?string $name = null) {
    return view('page', compact('title', 'text', 'params', 'name'));
};

// 1. Главная страница — именованный маршрут home.
Route::get('/', function () {
    return view('home');
})->name('home');

// 2. Статическая страница «О нас».
Route::get('/about', function () use ($page) {
    return $page('О нас', 'Страница о нашем проекте');
});

// 3. Обязательный параметр с ограничением: только цифры.
Route::get('/user/{id}', function (string $id) use ($page) {
    return $page(
        'Страница пользователя',
        'Страница пользователя №' . $id,
        ['id' => $id, 'тип' => 'обязательный параметр'],
        'user.show'
    );
})->whereNumber('id')->name('user.show');

// 4. Необязательный параметр и имя hello.
Route::get('/hello/{name?}', function (string $name = 'гость') use ($page) {
    return $page(
        'Приветствие',
        'Привет, ' . $name . '!',
        ['name' => $name, 'тип' => 'необязательный параметр'],
        'hello'
    );
})->name('hello');

// 5. Два параметра в одном адресе.
Route::get('/posts/{post}/comments/{comment}', function (string $post, string $comment) use ($page) {
    return $page(
        'Комментарий к статье',
        "Статья №{$post}, комментарий №{$comment}",
        ['post' => $post, 'comment' => $comment]
    );
});

// 6. Именованный маршрут с параметром и ограничением.
Route::get('/posts/{id}', function (string $id) use ($page) {
    return $page(
        'Просмотр статьи',
        'Просмотр статьи №' . $id,
        ['id' => $id, 'тип' => 'обязательный параметр'],
        'posts.show'
    );
})->whereNumber('id')->name('posts.show');
