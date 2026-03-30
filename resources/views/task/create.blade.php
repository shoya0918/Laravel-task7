@extends('layouts.app')

@section('content')

@section('title', 'タスク新規登録')

<form action="{{ route('posts.store') }}" method="POST">
    @csrf

    <div>
        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label>タスク名</label>
        <input type="text" name="title" value="{{ old('title') }}">
    </div>
    <div>
        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label>担当者</label>
        <select name="user_id">
            <option value="">選択してください</option>
            @foreach ($users as $user)
                <option value="{{ $user->id}}">
                    {{ $user->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div>
        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label>ステータス</label>
        <select name="task_status">
            <option value="">選択してください</option>
            <option value="1">未着手</option>
            <option value="2">進行中</option>
            <option value="3">完了</option>
        </select>
    </div>


    <div>
        @if ($errors->any())
            <div>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <label>備考</label>
        <textarea name="comment">{{ old('comment') }}</textarea>
    </div>

    <button type="submit">登録</button>
</form>
@endsection