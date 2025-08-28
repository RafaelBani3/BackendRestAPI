<?php

namespace App\Http\Controllers;

use App\Events\PostBookmarked;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BookmarkController extends Controller
{
    // Untuk Bookmart and Un-bookmark
    public function toggle(Request $request, $postId){
        
        $user = $request->user();
        $post = Post::findOrFail($postId);

        // Cek apakah artikel/post yang dibookmark sudah pernah/udah dibookmark atau belum
        if($user->bookmarks()->where('post_id', $post->id)->exists()){

            // Jika sudah pernah bookmark maka otomatis detach/un bookmark
            $user->bookmarks()->detach($post->id);

            // Hapus Cache
            Cache::forget("user_{$user->id}_bookmarks");

            return response()->json(['message' => 'Bookmark removed']);

        }
        // Jika Belum pernah bookmark maka bookmarked
        $user->bookmarks()->attach($post->id);
        Cache::forget("user_{$user->id}_bookmarks");

        return response()->json(['message' => 'Post bookmarked']);
    }

    // ambil semua data bookmarks user(cached)
    public function getAllData(Request $request)
    {
        $user = $request->user();

        $bookmarks = Cache::remember("user_{$user->id}_bookmarks", 60, function () use ($user) {
            return $user->bookmarks()->with('author', 'category')->paginate(10);
        });

        return response()->json($bookmarks);
    }
}
