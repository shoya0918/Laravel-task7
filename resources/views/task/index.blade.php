@extends('layouts.app')

@section('title', 'タスク一覧')

@section('content')



<form method="GET" action="{{ route('posts.index') }}">
<div class="flex-box">

    @if (auth()->user()->profile_img)
        <img src="{{ asset('storage/' . auth()->user()->profile_img) }}" width="100">
    @else
        <img src="{{ asset('default.png') }}" width="100">
    @endif

    <div>
    <p>ログイン中ユーザー：{{ auth()->user()->name }}</p>
    </div>
</div>

    <input type="text" name="keyword"
           value="{{ request('keyword') }}"
           placeholder="フリーワード検索">


    <select name="user_id">
        <option value="">担当者</option>
        <option value="me" {{ request('user_id') == 'me' ? 'selected' : '' }}>自分</option>

        @foreach ($users as $u)
            <option value="{{ $u->id }}"
                {{ request('user_id') == $u->id ? 'selected' : '' }}>
                {{ $u->name }}
            </option>
        @endforeach
    </select>


    <select name="task_status">
        <option value="">ステータス</option>
        @foreach (config('task.status') as $key => $value)
            <option value="{{ $key }}"
                {{ request('task_status') == $key ? 'selected' : '' }}>
                {{ $value }}
            </option>
        @endforeach
    </select>

    <button type="submit">絞り込み</button>

</form>

<table class="table">
    <tr>
        <th>
            <a href="{{ route('posts.index', array_merge(request()->all(), [
                'sort' => 'id',
                'direction' => (request('sort') === 'id' && request('direction') === 'asc') ? 'desc' : 'asc'
            ])) }}">
                ID
            </a>
        </th>

        <th>
            <a href="{{ route('posts.index', array_merge(request()->all(), [
                'sort' => 'title',
                'direction' => (request('sort') === 'title' && request('direction') === 'asc') ? 'desc' : 'asc'
            ])) }}">
                タスク名
            </a>
        </th>

        <th>担当者</th>

        <th>
            <a href="{{ route('posts.index', array_merge(request()->all(), [
                'sort' => 'task_status',
                'direction' => (request('sort') === 'task_status' && request('direction') === 'asc') ? 'desc' : 'asc'
            ])) }}">
                ステータス
            </a>
        </th>

        <th></th>
        <th></th>
    </tr>

    @foreach ($posts as $post)
    <tr>
        <td>{{ $post->id }}</td>
        <td>{{ $post->title }}</td>
        <td>{{ $post->user?->name }}</td>
        <td>{{ config('task.status')[$post->task_status] }}</td>

        <td>
            <a href="{{ route('posts.edit', $post->id) }}">編集</a>
        </td>
            <td>

                <button onclick="openModal({{ $post->id }})">削除</button>
            </td>
    </tr>
    @endforeach
</table>

<div id="modal" class="modal">
    <p>削除します。よろしいですか？</p>

    <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">OK</button>
        <button type="button" onclick="closeModal()">キャンセル</button>
    </form>
</div>
@vite('resources/js/task.js')
@endsection
