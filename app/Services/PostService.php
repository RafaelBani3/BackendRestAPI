<?php

namespace App\Services;

use App\Events\PostCreated;
use App\Models\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class PostService
{
    private function invalidatePostListCache()
    {
        $keys = Cache::get('posts_index_keys', []);

        foreach ($keys as $key) {
            Cache::forget($key);
        }

        Cache::forget('posts_index_keys');
    }

    public function getAll(int $perPage = 10){
        $page = (int) request('page', 1);
        $key  = "posts.index.page.$page.perPage.$perPage";

        $keys = Cache::get('posts_index_keys', []);
        if (!in_array($key, $keys)) {
            $keys[] = $key;
            Cache::put('posts_index_keys', $keys, 3600); 
        }

        // Cahce selama 1 Menit
        return Cache::remember($key, 60, function() use ($perPage){
            return Post::with(['user', 'category'])
                ->where('user_id', auth()->id())
                ->latest()
                ->paginate($perPage);
        });
    }

    public function getById($id){
        return post::with(['user', 'category'])->findOrFail($id);
    }

    public function createPost(array $data){
        
        $data['user_id'] = auth()->id();
        
        $post = DB::transaction(function () use ($data){
            $post = Post::create([
                'title_post'     => $data['title_post'] ?? null,
                'content_post'    => $data['content_post'] ?? null,
                'category_id'     => $data['category_id'] ?? null,
                'user_id'         => Auth::id() ?? null,

            ]);

            // Handle Upload Cover Img
            if(!empty($data['cover'])){
                $post->addMedia($data['cover'])->toMediaCollection('cover');
            }

            return $post;
        });

        // Jalankan Event
        event(new PostCreated($post));

        // Invalidasi Cache List
        $this->invalidatePostListCache();

        return $post;
    }

    public function UpdatePost(Post $post, array $data){
        
        $data['user_id'] = auth()->id();

        DB::transaction(function () use($post, $data) {
            $post->update([
                'title_post'    => $data['title_post'] ?? $post->title_post,
                'content_post'  => $data['content_post'] ?? $post->content_post,
                'category_id'   => $data['category_id'] ?? $post->category_id,
            ]);

            if (!empty($data['cover'])) {
                $post->clearMediaCollection('cover');
                $post->addMedia($data['cover'])->toMediaCollection('cover');
            }
        });

        $this->invalidatePostListCache();

        return $post->load(['user', 'category']);
    }

    public function deletePost(Post $post){
        $deleted = DB::transaction(fn () => (bool) $post->delete());

        if($deleted){
            $this->invalidatePostListCache();
        }

        return $deleted;
    }
}
?>