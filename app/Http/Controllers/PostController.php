<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Post;
use App\Models\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Post::with('user');

        if ($request->filled('keyword')) {
            $keyword = $request->input('keyword');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('id', $keyword);
            });
        }

        if ($request->filled('user_id')) {
            if($request->input('user_id') === 'me'){
                $query->where('user_id', auth()->id());
            } else {
                $query->where('user_id', $request->input('user_id'));
            }
        }

        if ($request->filled('task_status')) {
            $query->where('task_status', $request->input('task_status'));
        }

        $sort = $request->sort ?? 'id';
        $direction = $request->direction ?? 'asc';
        $query->orderBy($sort, $direction);

        $posts = $query->get();

        $users = \App\Models\User::all();

        return view('task.index', compact('posts', 'users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = \App\Models\User::all();
        return view('task.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'comment' => 'nullable',
            'task_status' => 'required|integer',
            'user_id' => 'required|integer'
        ]);
        
        Post::create([
            'title' => $request->input('title'),
            'user_id' => $request->input('user_id'),
            'comment' => $request->input('comment'),
            'task_status' => $request->input('task_status')
        ]);
        return redirect()->route('posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $post = Post::findOrFail($id);
        return view('task.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $task = Post::findOrFail($id);
        $users = User::all();
        return view('task.edit', compact('task', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required|max:255',
            'comment' => 'nullable',
            'task_status' => 'required|integer',
            'user_id' => 'required|integer'
        ]);

        $post = Post::findOrFail($id);
        $post->update([
            'title' => $request->input('title'),
            'user_id' => $request->input('user_id'),
            'comment' => $request->input('comment'),
            'task_status' => $request->input('task_status')
        ]);
        return redirect()->route('posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect()->route('posts.index');
    }
}
