<div>
    <h1>Posts</h1>
    <ul>
        @foreach ($posts as $post)
          <li><a href="{{ route('post.edit', $post->id) }}">{{ $post->title }}</a></li>
        @endforeach
    </ul>
</div>
