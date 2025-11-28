@extends('layouts.Layout')

@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>Blog</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>Blog</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="blog-section py-5">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="dishes-head text-center">
                   <h5>🍝LATEST NEWS🍔</h5>
                    <h1 class="">Our Latest Foods News</h1>
              </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-12">
                <div class="blog">

                <div class="blog-content">
                    <div class="card text-left blog-card">
                        <div class="blog-img"><img src="{{ asset('img/blogThumb1_1.jpg') }}" alt="1"></div>
                      <div class="card-body">
                        <h4>Benefits of health and safety measures</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>

                 <div class="blog-content">
                    <div class="card text-left blog-card">
                        <div class="blog-img"><img src="{{ asset('img/blogThumb1_2.jpg') }}" alt="1"></div>
                      <div class="card-body">
                        <h4>Fast Food Frenzy a Taste of Convenience</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>

                 <div class="blog-content">
                    <div class="card text-left blog-card">
                       <div class="blog-img"><img src="{{ asset('img/blogThumb1_3.jpg') }}" alt="1"></div>
                      <div class="card-body">
                        <h4>Quick Cravings Unraveling Fast Food Delights</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>

                 <div class="blog-content">
                    <div class="card text-left blog-card">
                       <div class="blog-img"><img src="{{ asset('img/blogThumb1_1.jpg') }}" alt="1"></div>
                      <div class="card-body">
                        <h4>Benefits of health and safety measures</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>

                 <div class="blog-content">
                    <div class="card text-left blog-card">
                        <div class="blog-img"><img src="{{ asset('img/blogThumb1_2.jpg') }}" alt="1"></div>
                      <div class="card-body">
                       <h4>Fast Food Frenzy a Taste of Convenience</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>

                 <div class="blog-content">
                    <div class="card text-left blog-card">
                        <div class="blog-img"><img src="{{ asset('img/blogThumb1_3.jpg') }}" alt="1"></div>
                      <div class="card-body">
                        <h4>Quick Cravings Unraveling Fast Food Delights</h4>
                        <a href="#">Read more</a>
                      </div>
                    </div>
                </div>
               
                </div>
            </div>
        </div>
    </div>
</section>
@endsection