@extends('layouts.main')

@section('content')
    <main class="blog-post mt-5">
        <div class="container">

            <section class="blog-post-featured-img" data-aos="fade-up" data-aos-delay="300">
                <div class="w-100 d-flex justify-content-center">
                    <img src="{{asset($post->main_image)}}" alt="featured image" class="img-fluid ">
                </div>
            </section>
            {{--вставить рекламу--}}

            {{--/--}}
            <h1 class="edica-page-title pt-1">{{$post->title}}</h1>
            <section class="post-content">

                <div class="row">
                    <div class="col-lg-9 mx-auto">
                        {!! $post->content !!}
                    </div>
                </div>
            </section>
            {{--вставить рекламу--}}

            {{--/--}}
            <div class="row">
                <div class="col-lg-9 mx-auto">
                    @if($relatedPosts->count() > 0)
                        <section class="related-posts">
                            <h2 class="section-title mb-4" data-aos="fade-up">Схожие посты</h2>
                            <div class="row">
                                @foreach($relatedPosts as $relatedPost)
                                    <div class="col-md-4" data-aos="fade-right" data-aos-delay="100">
                                        <img src="{{asset($relatedPost->main_image)}}" alt="related post"
                                             class="post-thumbnail">
                                        <p class="post-category">{{$relatedPost->category->title}}</p>
                                        <a href="{{route('post.show', $relatedPost->id)}}"><h5
                                                class="post-title">{{$relatedPost->title}}</h5></a>
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endif

                </div>
            </div>
        </div>
    </main>
@endsection
