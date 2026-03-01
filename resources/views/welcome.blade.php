<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Taiwan Tourist Page</title>
    <link rel="stylesheet" href="{{asset('public/bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{asset('public/style.css')}}">
</head>
<body>
{{--    Header --}}
    <header class="hstack p-3 justify-content-between">
        <img src="" width="50" height="50" alt="">
        <nav class="hstack gap-3 justify-content-end flex-wrap">
            <a class="text-white text-decoration-none" href="">Regional Guide</a>
            <a class="text-white text-decoration-none" href="">Experiences</a>
            <a class="text-white text-decoration-none" href="">Practical Information</a>
            <a class="text-white text-decoration-none" href="">Essential Information</a>
            <a class="text-white text-decoration-none" href="">Contact</a>
        </nav>
    </header>

{{-- Hero Section--}}
    <section class="hero">
        <img src="{{asset('public/media/images/cover.jpg')}}"  alt="">
        <div class="content">
            <h1>Discover Taiwan's Regions of Wonder</h1>
            <p>Experience a seamless journey filled with culture here in Taiwan</p>
            <a href="#regional-events" class="btn btn-primary cta-btn mt-4">Explore the Regions</a>
        </div>
    </section>

{{--Regional Guide Section--}}
    <section id="regional-events" class="regional-guide reveal">
        <h1>Regional Guide</h1>
        <a></a>
        <div class="content">
            <img src="{{asset('public/media/images/lyon-map.jpg')}}" alt="map">
            <div class="cards p-3 gap-2">
                <div class="card card-A">
                    <h3>North Region</h3>
                    <p>Stuff</p>
                    <div class="card-attractions">
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                    </div>
                </div>
                <div class="card card-A">
                    <h3>Central Region</h3>
                    <p>Stuff</p>
                    <div class="card-attractions">
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                    </div>
                </div>
                <div class="card card-A">
                    <h3>South Region</h3>
                    <p>Stuff</p>
                    <div class="card-attractions">
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                    </div>
                </div>
                <div class="card card-A">
                    <h3>East Region</h3>
                    <p>Stuff</p>
                    <div class="card-attractions">
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                        <div class="event">
                            <h4>Title</h4>
                            <p>Body</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

{{--Cultural & Culinary Experiences--}}
    <section class="cult-culi reveal">
        <h1>Cultural & Culinary Experiences</h1>
        <div class="tabs">
            <button class="tab cult-tab active btn btn-secondary">Cultural</button>
            <button class="tab cult-tab btn btn-secondary">Culinary</button>
        </div>
        <div class="tabcontent cult-content active">
            This is tab for Cultural
        </div>
        <div class="tabcontent cult-content">
            This is tab for Culinary
        </div>
        <div class="photo-slideshow">
            <img class="slide" src="{{asset('public/media/images/attraction-a.jpg')}}" alt="">
            <img class="slide" src="{{asset('public/media/images/attraction-a.jpg')}}" alt="">
            <img class="slide" src="{{asset('public/media/images/attraction-a.jpg')}}" alt="">
        </div>
    </section>

<script src="{{asset('public/script.js')}}"></script>
</body>
</html>
