<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\Request;

class PostController extends Controller
{
    protected $postService;

    public function __construct(PostService $postService){
        $this->postService = $postService;
    }

    public function index(Request $request){
        $perPage = $request->get('per_page',10);
        $post    = $this->postService->getAll($perPage);

        return PostResource::collection($post);
    }

    public function show($id){
        $post = $this->postService->getById($id);

        return new PostResource($post);
    }

    public function store(PostRequest $request){
        $data = array_merge(
            $request->validated(),
            ['cover' => $request->file('cover')]
        );

        $post = $this->postService->createPost($data);
        $post->load(['category', 'user']);

        return response()->json([
            'success' => true,
            'message' => 'Post created successfully',
            'data'    => new PostResource($post),
        ], 201);

    }

    public function update(PostRequest $request,Post $post){
        
        $data = array_merge(
            $request->validated(),
            ['cover' => $request->file('cover')]        
        );

        $post = $this->postService->updatePost($post, $data);

        return response()->json([
            'success'       => true,
            'message'       => 'Post Updated Successfully',
            'data'          => new PostResource($post),
        ]);
    }

    public function destroy(Post $post){
        $this->postService->deletePost($post);

        return response()->json([
            'success' => true,
            'message' => 'Category deleted successfully',
        ]);
    }
}
