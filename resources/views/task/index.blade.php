@extends('layouts.app')

@section('title', 'タスク一覧')

@section('content')



<form method="GET" action="{{ route('posts.index') }}">
<div style="display:flex; align-items:center; gap:20px;">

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
        @foreach (\App\Models\Post::STATUS as $key => $value)
            <option value="{{ $key }}"
                {{ request('task_status') == $key ? 'selected' : '' }}>
                {{ $value }}
            </option>
        @endforeach
    </select>

    <button type="submit">絞り込み</button>

</form>

<table border="1" style="width:100%; margin-top:20px;">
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
        <td>{{ \App\Models\Post::STATUS[$post->task_status] }}</td>

        <td>
            <a href="{{ route('posts.edit', $post->id) }}">編集</a>
        </td>
            <td>

                <botton onclick="openModal({{ $post->id }})">削除</botton>
            </td>
    </tr>
    @endforeach
</table>

<div id="modal" style="display:none; position:fixed; top:40%; left:40%; background:white; padding:20px; border:1px solid #000;">
    <p>削除します。よろしいですか？</p>

    <form id="deleteForm" method="POST">
        @csrf
        @method('DELETE')

        <button type="submit">OK</button>
        <button type="button" onclick="closeModal()">キャンセル</button>
    </form>
</div>

<script>
function openModal(id) {
    document.getElementById('modal').style.display = 'block';
    document.getElementById('deleteForm').action = '/posts/' + id;
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}
</script>
@endsection
