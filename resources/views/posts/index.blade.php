
@extends ('layouts.main')

@section('header-title')
Все посты сайта 
@endsection  

@section('content')
<div class="main-container">
    <div class="main-block">
        <h1>Все посты сайта </h1>
        <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Dignissimos accusantium esse corrupti voluptate sunt labore libero excepturi voluptatem ad repellat commodi distinctio, accusamus recusandae autem eligendi, eius ipsum unde animi?</p>
   @include('includes.aside')
    </div>
   
 <div class="posts">
    @foreach($posts as $el)
        <h2>{{ $el->title }}</h2>
        <p>{{ $el->anons }}</p>
        <p><a href="{{ route('posts.one', $el->id) }}">Детальнее</p>
    @endforeach
    </div>
</div>

@endsection  
