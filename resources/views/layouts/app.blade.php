<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>タスク管理</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>


    <header style="background:#6aaeb5; padding:20px; display:flex; justify-content:space-between;">

        <h1 style="color:white;">
            @yield('title')
        </h1>

        <div>
            <a href="{{ route('posts.index') }}">タスク一覧</a>
            <a href="{{ route('posts.create') }}">タスク新規登録</a>
            <a href="{{ route('user.edit') }}">ユーザー情報変更</a>

            <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit">ログアウト</button>
            </form>
        </div>

    </header>


    <main>
        @yield('content')
    </main>

</body>
</html>