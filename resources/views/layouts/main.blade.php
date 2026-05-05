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
    .container-main {
        max-width: 1400px;
        margin: 0 auto;
    }

    @media (min-width: 400px) {
        .container-main {
            max-width: 400px;
        }
    }

    @media (min-width: 576px) {
        .container-main {
            max-width: 540px;
        }
    }

    @media (min-width: 768px) {
        .container-main {
            max-width: 720px;
        }
    }

    @media (min-width: 992px) {
        .container-main {
            max-width: 960px;
        }
    }

    @media (min-width: 1200px) {
        .container-main {
            max-width: 1140px;
        }
    }

    @media (min-width: 1300px) {
        .container-main {
            max-width: 1400px;
        }
    }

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

    .ad-block {
        display: block;
    }

    @media only screen and (max-width: 900px) {
        .ad-block {
            display: none;
        }
    }

    .description {
        display: flex;
        justify-content: center;
        align-items: center;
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
