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
            <h1 class="edica-page-title pt-1" style="font-size: 35px">{{$post->title}}</h1>

            <div class="row">
                <div class="col-lg-9 mx-auto">
                    <div class="wrapper-href">
                        <div class="link_wrapper-more">
                            <a class="href-a" href="{{route('post.show', $post->id)}}">Подробнее...</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
@endsection
