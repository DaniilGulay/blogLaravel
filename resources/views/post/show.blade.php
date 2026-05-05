@extends('layouts.main')

@section('content')

    <main class="blog-post mt-5">
        <div class="container-main">
            <div class="d-flex">
                <div>
                    <section class="blog-post-featured-img" data-aos="fade-up" data-aos-delay="300">
                        <div class="w-100 d-flex justify-content-center">
                            <img src="{{asset($post->main_image)}}" alt="featured image" class="img-fluid ">
                        </div>
                    </section>
                    <h1 class="edica-page-title pt-1">{{$post->title}}</h1>
                    {{--вставить рекламу--}}

                    <div>
                        <div class="row d-flex justify-content-center">
                            <div class="col-lg-10 mx-auto">
                                <script type="application/javascript">
                                    (function () {
                                        let conf = {
                                                "cy": "false",
                                                "l": "false",
                                                "cl": 1,
                                                "ct": 1,
                                                "v": 0,
                                                "token": "eyJhbGciOiJIUzI1NiIsInR5cGUiOiJKV1QifQ==.eyJwciI6MCwiYWsiOiJrQ29lR3c4UTRqN2I0Y0tBNEF3SHZGYTBrc1ZkNmxQZSIsIndpZCI6MjR9.YTgxMjlhYzkyMWY3YjA3NzFiYzU0ZTk5NmEyNDJmZWQ2OWMwNGVlNTUxMTJjZTJlOWJkYmU5ODQxZDY2NTk4Mg==",
                                                "css": " .table-bordered > tbody > tr > th { min-width: 230px; } .lmsc-44z1xf {  display: grid;  grid-template-columns: repeat(3, 1fr);  font-family: sans-serif;  font-size: 18px;  line-height: 1.15;  background-color: inherit; } .lmsc-44z1xf a { display: grid;  grid-template-columns: 30% 1fr;  padding: 5px;  margin: 8px;  background: #fff;  color: #000;  text-decoration: none;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-44z1xf a:hover { color: #8a2be2; } .lmsc-44z1xf figure { position: relative; align-self: start; } .lmsc-44z1xf figure:after { content: \"\";  display: block;  padding-bottom: 100%; } .lmsc-44z1xf img { margin: 5px; padding: 5px 0 5px 0; width: 90%;  height: 90%;  border-radius: 5px;  object-fit: cover;  transition: transform .2s; } .lmsc-44z1xf img:hover { transform: scale(1.1); } .lmsc-44z1xf h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: 1rem; } .lmsc-44z1xf p { padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-44z1xf div.image {  display: flex;  justify-content: center;  align-items: center; }  .lmsc-44z1xf.vert a { display: grid;  grid-template-columns: 100%;  grid-template-rows: repeat(2, 50%);  padding: 0; height: 20vw;  border-radius: 5px;  overflow: hidden;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-44z1xf.vert figure { align-self: normal; overflow: hidden; } .lmsc-44z1xf.vert figure:after { display: none; } .lmsc-44z1xf.vert img { border-radius: 16px; } .lmsc-44z1xf-cgwzf.vert h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-44z1xf-cgwzf.vert div.image {  display: flex;  justify-content: center; } .lmsc-44z1xf.vert p { padding: 8px; }"
                                            },
                                            curEl = document.currentScript,
                                            url = 'https://news.losmetas.com/api/mixer?cy=' + conf.cy + '&l=' + conf.l + '&cl=' + conf.cl + '&ct=' + conf.ct + '&v=' + conf.v + '&token=' + conf.token

                                        fetch(url).then(r => r.json()).then(data => {
                                            let innerHTML = '<style>' + conf.css + '</style>';
                                            if (data.teasers && data.teasers instanceof Array) {
                                                data.teasers.forEach(t => {
                                                    innerHTML +=
                                                        `<a href='${t.link}' target='_blank'>
                                                             <div class='image'>
                                                                   <img src='${t.image}' />
                                                             </div>
                                                                <div class='description'>
                                                                    <h6 style="font-size: 25px;" >${t.title}</h6>
                                                                    <p>${t.body}</p>
                                                                </div>
                                                        </a>`;
                                                });
                                            }
                                            let el = Object.assign(document.createElement('div'), {
                                                innerHTML,
                                                className: 'lmsc-44z1xf'
                                            });
                                            el.style.gridTemplateColumns = 'repeat(' + conf.cl + ', 1fr)';
                                            curEl.insertAdjacentElement('afterEnd', el);
                                        })
                                    })()</script>
                            </div>
                        </div>

                        {{--/--}}
                        <section class="post-content">
                            <div class="row">
                                <div class="col-lg-10 mx-auto" style="font-size: 18px; text-align: justify;">
                                    {!! $post->content !!}
                                </div>
                            </div>
                        </section>
                        {{--вставить рекламу--}}
                        <div class="row d-flex justify-content-center">
                            <div class="col-lg-10 mx-auto">
                                <script type="application/javascript">
                                    (function () {
                                        let conf = {
                                                "cy": "false",
                                                "l": "false",
                                                "cl": 1,
                                                "ct": 10,
                                                "v": 0,
                                                "token": "eyJhbGciOiJIUzI1NiIsInR5cGUiOiJKV1QifQ==.eyJwciI6MCwiYWsiOiJrQ29lR3c4UTRqN2I0Y0tBNEF3SHZGYTBrc1ZkNmxQZSIsIndpZCI6Mjh9.M2I0ZjM4ZTBjN2FkZTQ0NWExOGEzZDdkZDExYWZiYTBjZGExNzQwYTZhMjc1NWUxZGQzNTMzOGNkMGJlZTNlNA==",
                                                "css": " .table-bordered > tbody > tr > th { min-width: 230px; } .lmsc-sgja6 {  display: grid;  grid-template-columns: repeat(3, 1fr);  font-family: sans-serif;  font-size: 16px;  line-height: 1.15;  background-color: inherit; } .lmsc-sgja6 a { display: grid;  grid-template-columns: 30% 1fr;  padding: 5px;  margin: 8px;  background: #fff;  color: #000;  text-decoration: none;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6 a:hover { color: #8a2be2; } .lmsc-sgja6 figure { position: relative; align-self: start; } .lmsc-sgja6 figure:after { content: \"\";  display: block;  padding-bottom: 100%; } .lmsc-sgja6 img { margin: 5px; padding: 5px 0 5px 0; width: 90%;  height: 90%;  border-radius: 5px;  object-fit: cover;  transition: transform .2s; } .lmsc-sgja6 img:hover { transform: scale(1.1); } .lmsc-sgja6 h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: 1rem; } .lmsc-sgja6 p { padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6 div.image {  display: flex;  justify-content: center;  align-items: center; }  .lmsc-sgja6.vert a { display: grid;  grid-template-columns: 100%;  grid-template-rows: repeat(2, 50%);  padding: 0; height: 20vw;  border-radius: 5px;  overflow: hidden;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6.vert figure { align-self: normal; overflow: hidden; } .lmsc-sgja6.vert figure:after { display: none; } .lmsc-sgja6.vert img { border-radius: 16px; } .lmsc-sgja6-cgwzf.vert h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6-cgwzf.vert div.image {  display: flex;  justify-content: center; } .lmsc-sgja6.vert p { padding: 8px; }"
                                            },
                                            curEl = document.currentScript,
                                            url = 'https://news.losmetas.com/api/mixer?cy=' + conf.cy + '&l=' + conf.l + '&cl=' + conf.cl + '&ct=' + conf.ct + '&v=' + conf.v + '&token=' + conf.token

                                        fetch(url).then(r => r.json()).then(data => {
                                            let innerHTML = '<style>' + conf.css + '</style>';
                                            if (data.teasers && data.teasers instanceof Array) {
                                                data.teasers.forEach(t => {
                                                    innerHTML +=
                                                        `<a href='${t.link}' target='_blank'>
                                                            <div class='image'>
                                                                <img src='${t.image}' />
                                                             </div>
                                                                <div class='description'>
                                                                    <h6 style="font-size: 25px;" >${t.title}</h6>
                                                                    <p>${t.body}</p>
                                                                </div>
                                                        </a>`;
                                                });
                                            }
                                            let el = Object.assign(document.createElement('div'), {
                                                innerHTML,
                                                className: 'lmsc-sgja6'
                                            });
                                            el.style.gridTemplateColumns = 'repeat(' + conf.cl + ', 1fr)';
                                            curEl.insertAdjacentElement('afterEnd', el);
                                        })
                                    })()</script>
                            </div>
                        </div>
                        {{--/--}}
                    </div>
                </div>
                <div class="ad-block">
                    {{--вставить рекламу--}}
                    <script type="application/javascript">
                        (function () {
                            let conf = {
                                    "cy": "false",
                                    "l": "false",
                                    "cl": 1,
                                    "ct": 10,
                                    "v": 0,
                                    "token": "eyJhbGciOiJIUzI1NiIsInR5cGUiOiJKV1QifQ==.eyJwciI6MCwiYWsiOiJrQ29lR3c4UTRqN2I0Y0tBNEF3SHZGYTBrc1ZkNmxQZSIsIndpZCI6Mjh9.M2I0ZjM4ZTBjN2FkZTQ0NWExOGEzZDdkZDExYWZiYTBjZGExNzQwYTZhMjc1NWUxZGQzNTMzOGNkMGJlZTNlNA==",
                                    "css": " .table-bordered > tbody > tr > th { min-width: 230px; } .lmsc-sgja6 {  display: grid;  grid-template-columns: repeat(3, 1fr);  font-family: sans-serif;  font-size: 16px;  line-height: 1.15;  background-color: inherit; } .lmsc-sgja6 a { display: grid;  grid-template-columns: 30% 1fr;  padding: 5px;  margin: 8px;  background: #fff;  color: #000;  text-decoration: none;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6 a:hover { color: #8a2be2; } .lmsc-sgja6 figure { position: relative; align-self: start; } .lmsc-sgja6 figure:after { content: \"\";  display: block;  padding-bottom: 100%; } .lmsc-sgja6 img { margin: 5px; padding: 5px 0 5px 0; width: 90%;  height: 90%;  border-radius: 5px;  object-fit: cover;  transition: transform .2s; } .lmsc-sgja6 img:hover { transform: scale(1.1); } .lmsc-sgja6 h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: 1rem; } .lmsc-sgja6 p { padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6 div.image {  display: flex;  justify-content: center;  align-items: center; }  .lmsc-sgja6.vert a { display: grid;  grid-template-columns: 100%;  grid-template-rows: repeat(2, 50%);  padding: 0; height: 20vw;  border-radius: 5px;  overflow: hidden;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6.vert figure { align-self: normal; overflow: hidden; } .lmsc-sgja6.vert figure:after { display: none; } .lmsc-sgja6.vert img { border-radius: 16px; } .lmsc-sgja6-cgwzf.vert h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6-cgwzf.vert div.image {  display: flex;  justify-content: center; } .lmsc-sgja6.vert p { padding: 8px; }"
                                },
                                curEl = document.currentScript,
                                url = 'https://news.losmetas.com/api/mixer?cy=' + conf.cy + '&l=' + conf.l + '&cl=' + conf.cl + '&ct=' + conf.ct + '&v=' + conf.v + '&token=' + conf.token

                            fetch(url).then(r => r.json()).then(data => {
                                let innerHTML = '<style>' + conf.css + '</style>';
                                if (data.teasers && data.teasers instanceof Array) {
                                    data.teasers.forEach(t => {
                                        innerHTML +=
                                            `<a href='${t.link}' target='_blank'>
                 <div class='image'>
                 <img src='${t.image}' />
                   </div>
                           <div class='description'>
                            <h6>${t.title}</h6>
                            <p>${t.body}</p>
                        </div>
                    </a>`;
                                    });
                                }
                                let el = Object.assign(document.createElement('div'), {
                                    innerHTML,
                                    className: 'lmsc-sgja6'
                                });
                                el.style.gridTemplateColumns = 'repeat(' + conf.cl + ', 1fr)';
                                curEl.insertAdjacentElement('afterEnd', el);
                            })
                        })()</script>
                    <script type="application/javascript">
                        (function () {
                            let conf = {
                                    "cy": "false",
                                    "l": "false",
                                    "cl": 1,
                                    "ct": 10,
                                    "v": 0,
                                    "token": "eyJhbGciOiJIUzI1NiIsInR5cGUiOiJKV1QifQ==.eyJwciI6MCwiYWsiOiJrQ29lR3c4UTRqN2I0Y0tBNEF3SHZGYTBrc1ZkNmxQZSIsIndpZCI6Mjh9.M2I0ZjM4ZTBjN2FkZTQ0NWExOGEzZDdkZDExYWZiYTBjZGExNzQwYTZhMjc1NWUxZGQzNTMzOGNkMGJlZTNlNA==",
                                    "css": " .table-bordered > tbody > tr > th { min-width: 230px; } .lmsc-sgja6 {  display: grid;  grid-template-columns: repeat(3, 1fr);  font-family: sans-serif;  font-size: 16px;  line-height: 1.15;  background-color: inherit; } .lmsc-sgja6 a { display: grid;  grid-template-columns: 30% 1fr;  padding: 5px;  margin: 8px;  background: #fff;  color: #000;  text-decoration: none;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6 a:hover { color: #8a2be2; } .lmsc-sgja6 figure { position: relative; align-self: start; } .lmsc-sgja6 figure:after { content: \"\";  display: block;  padding-bottom: 100%; } .lmsc-sgja6 img { margin: 5px; padding: 5px 0 5px 0; width: 90%;  height: 90%;  border-radius: 5px;  object-fit: cover;  transition: transform .2s; } .lmsc-sgja6 img:hover { transform: scale(1.1); } .lmsc-sgja6 h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: 1rem; } .lmsc-sgja6 p { padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6 div.image {  display: flex;  justify-content: center;  align-items: center; }  .lmsc-sgja6.vert a { display: grid;  grid-template-columns: 100%;  grid-template-rows: repeat(2, 50%);  padding: 0; height: 20vw;  border-radius: 5px;  overflow: hidden;  border: solid;  border-width: 1px;  border-color: lightgray;  box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-sgja6.vert figure { align-self: normal; overflow: hidden; } .lmsc-sgja6.vert figure:after { display: none; } .lmsc-sgja6.vert img { border-radius: 16px; } .lmsc-sgja6-cgwzf.vert h6 {  padding: 0 8px 0 8px;  margin: 0;  font-size: .875rem; } .lmsc-sgja6-cgwzf.vert div.image {  display: flex;  justify-content: center; } .lmsc-sgja6.vert p { padding: 8px; }"
                                },
                                curEl = document.currentScript,
                                url = 'https://news.losmetas.com/api/mixer?cy=' + conf.cy + '&l=' + conf.l + '&cl=' + conf.cl + '&ct=' + conf.ct + '&v=' + conf.v + '&token=' + conf.token

                            fetch(url).then(r => r.json()).then(data => {
                                let innerHTML = '<style>' + conf.css + '</style>';
                                if (data.teasers && data.teasers instanceof Array) {
                                    data.teasers.forEach(t => {
                                        innerHTML +=
                                            `<a href='${t.link}' target='_blank'>
                 <div class='image'>
                 <img src='${t.image}' />
                   </div>
                           <div class='description'>
                            <h6>${t.title}</h6>
                            <p>${t.body}</p>
                        </div>
                    </a>`;
                                    });
                                }
                                let el = Object.assign(document.createElement('div'), {
                                    innerHTML,
                                    className: 'lmsc-sgja6'
                                });
                                el.style.gridTemplateColumns = 'repeat(' + conf.cl + ', 1fr)';
                                curEl.insertAdjacentElement('afterEnd', el);
                            })
                        })()</script>
                </div>
            </div>

            <div class="row">
                <div class="col-lg-9 mx-auto">
                    @if($relatedPosts->count() > 0)
                        <section class="related-posts">
                            <h2 class="section-title mb-4" data-aos="fade-up">Схожие посты</h2>
                            <div class="row">
                                @foreach($relatedPosts as $relatedPost)
                                    <div class="col-md-4" data-aos="fade-right" data-aos-delay="100">
                                        <a href="{{route('post.show', $relatedPost->id)}}">
                                            <img src="{{asset($relatedPost->main_image)}}" alt="related post"
                                                 class="post-thumbnail">
                                            <p class="post-category">{{$relatedPost->category->title}}</p>
                                            <h5 class="post-title">{{$relatedPost->title}}</h5>
                                        </a>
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
