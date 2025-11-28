@extends('layouts.Layout')

@section('main')
    <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>About Us</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>About</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ============ About section ============== -->

      <section class="offer-section py-5" >
        <div class="container offer-container">
            <div class="row pb-5">

              <!-- -------- offer content 1 -->

                <div class="col-lg-4">
                  <div class="offer-content offer-con">
                      <div class="row">
                          <div class="col-lg-6">
                            <div class="offer-text">
                                <h5>ON THIS WEEK</h5>
                                <h3>SPICY FRIED CHICKEN</h3>
                                <h6>limits Time Offer</h6>
                                <a class="btn btn-primary" href="{{ route('order') }}">Order Now <span><i class="fas fa-arrow-right"></i></span></a>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="offer-image">
                              <img src="{{ asset('img/offerThumb1_1.png') }}" alt="">
                            </div>
                          </div>
                      </div>
                  </div>
                </div>

              <!-- ----------- offer content 2------- -->

                 <div class="col-lg-4">
                  <div class="offer-content ">
                      <div class="row">
                          <div class="col-lg-6">
                            <div class="offer-text">
                                <h5>ON THIS WEEK</h5>
                                <h3>SPICY FRIED CHICKEN</h3>
                                <h6>limits Time Offer</h6>
                                <a class="btn btn-primary" href="{{ route('order') }}">Order Now <span><i class="fas fa-arrow-right"></i></span></a>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="offer-image">
                              <img src="{{ asset('img/offerThumb1_2.png') }}" alt="">
                            </div>
                          </div>
                      </div>
                  </div>
                </div>

              <!-- ----------- offer content 3------- -->   

                 <div class="col-lg-4">
                  <div class="offer-content">
                      <div class="row">
                          <div class="col-lg-6">
                            <div class="offer-text">
                                <h5>ON THIS WEEK</h5>
                                <h3>SPICY FRIED CHICKEN</h3>
                                <h6>limits Time Offer</h6>
                                <a class="btn btn-primary" href="{{ route('order') }}">Order Now <span><i class="fas fa-arrow-right"></i></span></a>
                            </div>
                          </div>
                          <div class="col-lg-6">
                            <div class="offer-image">
                              <img src="{{ asset('img/offerThumb1_3.png') }}" alt="">
                            </div>
                          </div>
                      </div>
                  </div>
                </div>

            </div>
        </div>
    </section>

      <section class="flavour-section">
        
            <div class="row">


                <div class="col-lg-3">
                  <div class="flavour-image-one">
                      <img src="{{ asset('img/aboutShape1_1.png') }}" alt="">
                      <div class="circle-image"><img src="{{ asset('img/aboutShape1_3.png') }}" alt=""></div>
                  </div>
                </div>
                <div class="col-lg-6">
                  <div class="about-content text-center">
                      <h5>🍝 ABOUT US 🍔</h5>
                      <h1 class="w-75 mx-auto">Variety of flavours from american cuisine</h1>
                      <p class="text-mnuted w-75 mx-auto">It is a long established fact that a reader will be distracted the readable content of a page when looking at layout the point established fact that</p>
                      <a class="btn btn-primary" href="{{ route('book') }}">Reservation <span><i class="fas fa-arrow-right"></i></span></a>
                  </div>
                </div>
                <div class="col-lg-3">
                    <div class="flavour-image-two">
                      <img src="{{ asset('img/aboutShape1_4.png') }}" alt="">
                       <div class="circle-image-two"><img src="{{ asset('img/aboutShape1_6.png') }}" alt=""></div>
                  </div>
                </div>


            </div>
       
    </section>


     <section class="text-animation">
  
  <div class="ticker-wrap">
    <span>CHICKEN PIZZA</span>
    <span>BURGER</span>
    <span>GRILLED CHICKEN</span>
    <span>ITALIANO FRENCH FRIES</span>
    <span>FRESH PASTA</span>
  </div>
 </section>
@endsection