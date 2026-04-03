@extends('layouts.app')

@section('content')

@section('title', 'タスク編集')

<div class="container">

    <div style="margin-bottom:20px;">
        <a href="{{ route('posts.index') }}" class="back-button">
            戻る
        </a>
    </div>

    <form method="POST" action="{{ route('posts.update', $task->id) }}">
        @csrf
        @method('PUT')

        <div class="form-group">

            <div>
                <label>タスク名</label><br>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" class="input">>
            </div>

            <div>
                <label>担当者</label><br>
                <select name="user_id" class="input">
                    
                    <option value="{{ auth()->id() }}"
                        {{ old('user_id', $task->user_id) == auth()->id() ? 'selected' : '' }}>
                        自分
                    </option>

                    @foreach ($users as $user)
                        <option value="{{ $user->id }}"
                            {{ old('user_id', $task->user_id) == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach

                </select>
            </div>

            <div>
                <label>ステータス</label><br>
                <select name="task_status" class="input">
                    @foreach 
                        (config('task.status') as $key => $status)
                        <option value="{{ $key }}"
                            {{ old('task_status', $task->task_status) == $key ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>備考</label><br>
                <textarea name="comment" class="textarea">{{ old('comment', $task->comment) }}</textarea>
            </div>

            <div class="button-area">
                <button type="submit" class="submit-button">
                    更新
                </button>
            </div>

        </div>

    </form>

</div>

@endsection
