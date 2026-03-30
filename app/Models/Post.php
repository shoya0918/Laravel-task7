<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;



class Post extends Model
{
    use HasFactory;

    const STATUS = [
    1 => '未着手',
    2 => '進行中',
    3 => '保留',
    4 => '完了',
];

    protected $fillable = ['title', 'comment', 'task_status', 'user_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getPosts()
    {
        return self::with('user')->get();
    }

    public function storePost($request){
        self::create([
            'title' => $request->input('title'),
            'user_id' => $request->input('user_id'),
            'comment' => $request->input('comment'),
            'task_status' => $request->input('task_status')
        ]);
    }

    public function updatePost($request, $id){
        $post = self::find($id);
        $post->update([
            'title' => $request->input('title'),
            'user_id' => $request->input('user_id'),
            'comment' => $request->input('comment'),
            'task_status' => $request->input('task_status')
        ]);
    
    }

    public function deletePost($id){
        $post = self::find($id);
        $post->delete();


    }
}
