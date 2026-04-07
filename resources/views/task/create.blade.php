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
            <option value="{{ auth()->id() }}"
                {{ old('user_id') == auth()->id() ? 'selected' : '' }}>
                自分
            </option>

            @foreach ($users as $user)
                <option value="{{ $user->id}}"
                    {{ old('user_id') == $user->id ? 'selected' : '' }}>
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
           @foreach (config('task.status') as $key => $status)
                <option value="{{ $key }}"
                    {{ old('task_status') == $key ? 'selected' : '' }}>
                    {{ $status }}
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
        <label>備考</label>
        <textarea name="comment">{{ old('comment') }}</textarea>
    </div>

    <button type="submit">登録</button>
</form>
@endsection