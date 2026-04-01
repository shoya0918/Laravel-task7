@extends('layouts.app')

@section('content')

@section('title', 'ユーザー情報変更')

<div style="max-width:700px; margin:0 auto; padding-top:40px;">

    <div style="margin-bottom:20px;">
        <a href="{{ route('posts.index') }}"
           style="background:#f5c400; padding:10px 20px; border-radius:20px; text-decoration:none;">
            戻る
        </a>
    </div>

    <form method="POST" action="{{ route('user.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div style="display:flex; align-items:center; gap:30px; margin-bottom:30px;">

            <div>
                <p>プロフィール画像</p>
            </div>

            <div>
                @if ($user->profile_img)
                    <img src="{{ asset('storage/' . $user->profile_img) }}" width="100">
                @else
                    <img src="{{ asset('default.png') }}" width="100">
                @endif
            </div>

            <div>
                <input type="file" name="profile_img">
            </div>

        </div>

        <div style="margin-bottom:20px;">
            <label>ユーザー名 *</label><br>
            <input type="text" name="name"
                   value="{{ old('name', $user->name) }}"
                   style="width:100%; padding:10px;">
                   @error('name')
                   <div style="color:red;" margin-top:5px;>
                    {{ $message }}
                   </div>
                   @enderror
        </div>

        <div style="margin-bottom:20px;">
            <label>メールアドレス *</label><br>
            <input type="email" name="email"
                   value="{{ old('email', $user->email) }}"
                   style="width:100%; padding:10px;">
                   @error('email')
                   <div style="color:red;" margin-top:5px;>
                    {{ $message }}
                   </div>
                   @enderror
        </div>

        <div style="text-align:right;">
            <button style="background:blue; color:white; padding:10px 30px; border-radius:20px;">
                登録
            </button>
        </div>

    </form>

</div>
@endsection