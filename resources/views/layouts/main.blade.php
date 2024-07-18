<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edica :: Home</title>
    <link rel="stylesheet" href="{{asset('assets/vendors/flag-icon-css/css/flag-icon.min.css')}}">
    <link rel="stylesheet" href=" {{asset('assets/vendors/font-awesome/css/all.min.css')}}">
    <link rel="stylesheet" href=" {{asset('assets/vendors/aos/aos.css')}} ">
    <link rel="stylesheet" href=" {{asset('assets/css/style.css')}} ">
    <script src=" {{asset('assets/vendors/jquery/jquery.min.js')}} "></script>
    <script src=" {{asset('assets/js/loader.js')}} "></script>
</head>
<style>


    .link_wrapper-more {
        position: relative;
    }

    .href-a {
        display: block;
        width: 250px;
        height: 50px;
        line-height: 50px;
        font-weight: bold;
        text-decoration: none;
        background: #333;
        text-align: center;
        color: #fff;
        text-transform: uppercase;
        letter-spacing: 1px;
        border: 3px solid #333;
        transition: all .35s;
    }

    .href-a:hover {
        width: 200px;
        border: 3px solid #2ecc71;
        background: transparent;
        color: #2ecc71;
    }

    .href-a:hover + .icon {
        border: 3px solid #2ecc71;
        right: -25%;
    }
</style>
<body>
<div class="edica-loader"></div>
<header class="edica-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">

            <button class="navbar-toggler d-lg-none" type="button" data-toggle="collapse" data-target="#edicaMainNav"
                    aria-controls="collapsibleNavId" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse " id="edicaMainNav">
                <ul class="navbar-nav mx-auto mt-2 mt-lg-0 d-flex justify-content-between">
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('main.index')}}">Блог</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{route('category.index')}}">Категории</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

@yield('content')


<footer class="mt-5 edica-footer">
    <div class="container">
        <div class="footer-bottom-content">
            <nav class="nav footer-bottom-nav">
                <a href="#!">Privacy & Policy</a>
                <a href="#!">Terms</a>
                <a href="#!">Site Map</a>
            </nav>
            <p class="mb-0">© Edica. 2020 <a href="https://www.bootstrapdash.com" target="_blank"
                                             rel="noopener noreferrer" class="text-reset">bootstrapdash</a> . All rights
                reserved.</p>
        </div>
    </div>
</footer>
<script type="application/javascript">
    (function () {
        let conf = {
                "cy": "RU",
                "l": "ru",
                "token": "eyJhbGciOiJIUzI1NiIsInR5cGUiOiJKV1QifQ==.eyJwciI6MiwiYWsiOiJmVEZpSmdzSnZXVzBNS2hMRHlhSmJsRkVURGdxZlY3biIsIndpZCI6Mjd9.YTAyNWQxNTMwM2RjODg0MWZhODA4Yjc2YjQyODZlYzFlNGUzMTBlMWMxMDQwYjJhMjQ0N2MxYjE0MDJkYTgyNA==",
                "css": " .lmsc-yj115 { display: inline-block; background-color: inherit; } .lmsc-yj115 a { display: inline-block; border-radius: 5px; margin: 8px; background: #fff; color: #000; border: solid; border-width: 1px; border-color: lightgray; box-shadow: 1px 2px 1px 0px lightgray; } .lmsc-yj115 img { margin: 5px; border-radius: 5px; object-fit: cover; } .lmsc-yj115 video { margin: 5px; border-radius: 5px; object-fit: cover; }"
            },
            curEl = document.currentScript,
            url = 'https://lmpush.com/api/mixer?cy=' + conf.cy + '&l=' + conf.l + '&token=' + conf.token
        fetch(url).then(r => r.json()).then(data => {
            let innerHTML = '<style>' + conf.css + '</style>';
            if (data.teasers && data.teasers instanceof Array) {
                data.teasers.forEach(t => {
                    if (t.type === 'image') {
                        innerHTML +=
                            `<a href='${t.link}' target='_blank'>
                                <img src='${t.image}' />
                    </a>`;
                    } else {
                        innerHTML +=
                            `<a href='${t.link}' target='_blank'>
                                <video src='${t.image}' autoplay muted loop/>
                    </a>`;
                    }
                });
            }
            let el = Object.assign(document.createElement('div'), {innerHTML, className: 'lmsc-yj115 vert'});
            el.style.gridTemplateColumns = 'repeat(' + conf.cl + ', 1fr)';
            curEl.insertAdjacentElement('afterEnd', el);
        })
    })()</script>
<script src="{{asset('assets/vendors/popper.js/popper.min.js')}} "></script>
<script src="{{asset('assets/vendors/bootstrap/dist/js/bootstrap.min.js')}} "></script>
<script src="{{asset('assets/vendors/aos/aos.js')}} "></script>
<script src="{{asset('assets/js/main.js')}} "></script>
<script>
    AOS.init({
        duration: 1000
    });
</script>
</body>

</html>
