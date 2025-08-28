<x-mail::message>
# New Post Created 🎉

Halo, ada post baru yang dibuat:

**Judul:** {{ $post->title_post }}  
**Kategori:** {{ $post->category->category_name ?? '-' }}  
**Dibuat oleh:** {{ $post->user->name ?? 'Unknown' }}  

<x-mail::panel>
{{ $post->content_post }}
</x-mail::panel>

<x-mail::button :url="url('/posts/' . $post->id)">
Lihat Post
</x-mail::button>

Terima kasih,<br>
{{ config('app.name') }}
</x-mail::message>
