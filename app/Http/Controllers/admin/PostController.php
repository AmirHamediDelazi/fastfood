<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PostRequest;
use App\Models\Post;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::all();
        confirmDelete('حذف پست!', 'آیا از حذف پست زیر اطمینان دارید؟');
        return view('admin.posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        $imageName = time() . $request->file('image')->getClientOriginalName();
        $request->image->move(public_path(env('UPLOAD_IMAGE_PATH')), $imageName);

        Post::create([
            'title' => $request->title,
            'writer' => $request->writer,
            'body' => $request->body,
            'image' => $imageName,
        ]);

        alert()->success('عملیات موفق', 'ثبت پست با موفقیت انجام شد');

        return redirect()->route('admin.posts.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return view('admin.posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        return view('admin.posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, Post $post)
    {
        $input = $request->all();
        if ($request->has('image'))
        {
            unlink(public_path(env('UPLOAD_IMAGE_PATH') . $post->image));
            $imageName = time() . $request->image->getClientOriginalName();
            $request->image->move(public_path(env('UPLOAD_IMAGE_PATH')), $imageName);
            $input['image'] = $imageName;
        }

        $post->fill($input)->save();

        alert()->success('عمیلات موفق', 'ویرایش پست با موفقیت انجام شد');

        return redirect()->route('admin.posts.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        unlink(public_path(env('UPLOAD_IMAGE_PATH') . $post->image));
        $post->delete();

        alert()->success('عملیات موفق', 'حذف پست با موفقیت انجام شد');
        return redirect()->back();
    }
}
