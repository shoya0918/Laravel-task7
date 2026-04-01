@extends('layouts.app')

@section('content')

@section('title', 'タスク編集')

<div style="max-width:600px; margin:0 auto; padding-top:50px;">

    <div style="margin-bottom:20px;">
        <a href="{{ route('posts.index') }}"
           style="background:#f5c400; padding:10px 20px; border-radius:20px; text-decoration:none;">
            戻る
        </a>
    </div>

    <form method="POST" action="{{ route('posts.update', $task->id) }}">
        @csrf
        @method('PUT')

        <div style="display:flex; flex-direction:column; gap:20px;">

            <div>
                <label>タスク名</label><br>
                <input type="text" name="title" value="{{ old('title', $task->title) }}" style="width:80%;">
            </div>

            <div>
                <label>担当者</label><br>
                <select name="user_id" style="width:80%;">
                    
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
                <select name="task_status" style="width:80%;">
                    @foreach 
                        (config('task.status') as $status)
                        <option value="{{ $status }}"
                            {{ old('task_status', $task->task_status) == $status ? 'selected' : '' }}>
                            {{ $status }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>備考</label><br>
                <textarea name="comment" style="width:80%; height:120px;">{{ old('comment', $task->comment) }}</textarea>
            </div>

            <div style="text-align:right;">
                <button style="background:blue; color:white; padding:10px 30px; border-radius:20px;">
                    更新
                </button>
            </div>

        </div>

    </form>

</div>

@endsection
