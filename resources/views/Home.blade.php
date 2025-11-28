@extends('layouts.Layout')

@section('main')
   <section  class="hero">
  <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4000">
    <div class="carousel-inner">

      <!-- Slide 1 -->
      <div class="carousel-item active">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-lg-7">
              <h1> SPICY FRIED CHICKEN </h1>
              <p>We create modern, responsive, and user-friendly websites that bring your ideas to life.</p>
               <a class="btn btn-primary" href="{{ route('menu') }}">See Menu <span><i class="fas fa-arrow-right"></i></span></a>
            </div>
            <div class="col-lg-5 text-right">
                <div class="float-image">
                  <img src="{{ asset('img/bannerThumb1_1.png') }}" alt="Slide 1">
                </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Slide 2 -->
      <div class="carousel-item">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-lg-7">
              <h1>CHICAGO DEEP PIZZA KING</h1>
              <p>Our sites are optimized for performance, security, and SEO best practices.</p>
              <a class="btn btn-primary" href="{{ route('menu') }}">See Menu <span><i class="fas fa-arrow-right"></i></span></a>
            </div>
            <div class="col-lg-5 text-center">
                <div class="float-image">
                  <img src="{{ asset('img/bannerThumb1_2.png') }}" alt="Slide 2">
                </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Slide 3 -->
      <div class="carousel-item">
        <div class="container-fluid">
          <div class="row align-items-center">
            <div class="col-lg-7">
              <h1> CHICAGO DEEP BURGER KING  </h1>
              <p>We help businesses build strong online presence and attract more customers.</p>
               <a class="btn btn-primary" href="{{ route('menu') }}">See Menu <span><i class="fas fa-arrow-right"></i></span></a>
            </div>
            <div class="col-lg-5 text-center">
              <div class="float-image">
                <img src="{{ asset('img/bannerThumb1_3.png') }}" alt="Slide 3">
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- -------------------   Slick image section start---------------- -->

     <section  class="slick py-5">
        <div class="container">
            <div class="row py-3">
                <div class="col text-center mb-1 dish-text">
                    <h2> 🍝 Popular Dishes 🍔</h2>
                    <p class="w-50 mx-auto mt3">Discover our most popular dishes, crafted with fresh ingredients and bursting with flavor.</p>
                </div>
            </div>
            <div class="row">
                <div class="col">
                    <div class="slider">

                        <div class="slick-content">
                            <img src="{{ asset('img/dishes1_1.png') }}" alt="1">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Chicken Fried Rice</h4>
                                <p>It's a testament to our.</p>
                                <span>280 <sup>BDT</sup></span>
                        </div>
                    </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/dishes1_2.png') }}" alt="2">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Chinese Pasta</h4>
                                <p>It's a testament to our.</p>
                                <span>220 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/dishes1_3.png') }}" alt="3">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Chicken Pizza</h4>
                                <p>It's a testament to our.</p>
                                <span>300 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/dishes1_4.png') }}" alt="4">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Grilled Chicken</h4>
                                <p>It's a testament to our.</p>
                                <span>150 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/item1_1.png') }}" alt="5">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Chiken Pizza</h4>
                                <p>It's a testament to our.</p>
                                <span>300 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/item1_2.png') }}" alt="6">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Egg & Cucumber</h4>
                                <p>It's a testament to our.</p>
                                <span>470 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/item1_3.png') }}" alt="7">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Chiken Fried Rice</h4>
                                <p>It's a testament to our.</p>
                                <span>360 <sup>BDT</sup></span>
                            </div>
                        </div>

                        <div class="slick-content">
                            <img src="{{ asset('img/item1_4.png') }}" alt="8">
                            <div class="circle-shape"><img src="{{ asset('img/circleShape.png') }}" alt=""></div>
                            <div class="slick-text mt-4">
                                <h4>Grilled Chicken</h4>
                                <p>It's a testament to our.</p>
                                <span>150 <sup>BDT</sup></span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
     </section>
<!-- -------------------   Slick image section end---------------- -->

<!-- ===============  Offer section start =============== -->
    <section class="offer-section py-5">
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
<!-- ===============  Offer section end =============== -->

<!-- ================ flavor section start ================= -->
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
<!-- ================ flavor section end ================= -->

<!-- ============ Dishes section start =============== -->
    <section class="dishes-section py-5">
        <div class="container">
          <div class="row py-5">
              <div class="dishes-head text-center">
                   <h5>🍝 POPULOUR DISHES 🍔</h5>
                    <h1 class="">Best selling Dishes</h1>
              </div>
          </div>
            <div class="row">
              
            <!-- ---------- dishes  1 ------------- -->

                <div class="col-lg-3">
                    <div class="dishes-content">
                        <div class="card text-center">
                            <div class="card-image">
                              <img src="{{ asset('img/dishes1_1.png') }}" alt="">
                            </div>
                            <div class="card-body">
                                <a href="{{ route('menu') }}"><h4>Chicken Fried Rice</h4></a>
                                <p>The registration fee</p>
                                <span>BDT 250.99</span>
                            </div>
                        </div>
                    </div>
                </div>
  <!-- ---------- dishes  2 ------------- -->
                 <div class="col-lg-3">
                    <div class="dishes-content">
                        <div class="card text-center">
                            <div class="card-image">
                              <img src="{{ asset('img/dishes1_2.png') }}" alt="">
                            </div>
                            <div class="card-body">
                                <a href="{{ route('menu') }}"><h4>Chinese Pasta</h4></a>
                                <p>The registration fee</p>
                                <span>BDT 260.99</span>
                            </div>
                        </div>
                    </div>
                </div>
  <!-- ---------- dishes  3 ------------- -->
                 <div class="col-lg-3">
                    <div class="dishes-content">
                        <div class="card text-center">
                            <div class="card-image">
                              <img src="{{ asset('img/dishes1_3.png') }}" alt="">
                            </div>
                            <div class="card-body">
                               <a href="{{ route('menu') }}"><h4>Chicken Pizza</h4></a>
                                <p>The registration fee</p>
                                <span>BDT 150.99</span>
                            </div>
                        </div>
                    </div>
                </div>
  <!-- ---------- dishes  4 ------------- -->
                 <div class="col-lg-3">
                    <div class="dishes-content">
                        <div class="card text-center">
                            <div class="card-image">
                              <img src="{{ asset('img/dishes1_5.png') }}" alt="">
                            </div>
                            <div class="card-body">
                                <a href="{{ route('menu') }}"><h4>Grilled Chicken</h4></a>
                                <p>The registration fee</p>
                                <span>BDT 320.99</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="view-item-btn text-center mt-5">
                     <a class="btn btn-primary" href="{{ route('backend.item') }}">View All Item <span><i class="fas fa-arrow-right"></i></span></a>
                </div>

            </div>
        </div>
    </section>
<!-- ============ Dishes section end =============== -->

<!-- ============= Pizza section start =============== -->
 <section class="pizza-section">
    <div class="container">
        <div class="row">

            <div class="col-lg-5">
              <div class="pizza-content">
                  <h5>WELCOME FRESHEAT</h5>
                  <h1>TODAY SPACIAL FOOD</h1>
                  <h4>limits Time Offer</h4>
                  <a class="btn btn-primary" href="{{ route('order') }}">Order Now <span><i class="fas fa-arrow-right"></i></span></a>
              </div>
            </div>
            <div class="col-lg-5">
                <div class="pizza-image">
                    <img src="{{ asset('img/ctaThumb1_1.png') }}" width="650px" alt="">
                </div>
            </div>

        </div>
    </div>
 </section>
<!-- ============= Pizza section end =============== -->

<!-- ============= Menu section start ============= -->
 <section class="menu-section py-5">
    <div class="container menu-container">
        <div class="row menu-row pt-5">
          <div class="col">
              <div class="dishes-head text-center">
                   <h5>🍝FOOD MENU🍔</h5>
                    <h1 class="">Fresheat Foods Menu</h1>
              </div>
          </div>
        </div>
        <div class="row py-5">
          <div class="col-lg-12">
              <div class="menu-tab">

                  <ul class="nav mb-3 menu-item" id="pills-tab" role="tablist">
                    <li class="nav-item">
                      <a class="nav-link active all-item" id="pills-home-tab" data-toggle="pill" href="#pills-allitem" role="tab" aria-controls="pills-home" aria-selected="true">All Item 🥗</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="pills-profile-tab" data-toggle="pill" href="#pills-biriyani" role="tab" aria-controls="pills-profile" aria-selected="false">Biriyani 🍲</a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-chicken" role="tab" aria-controls="pills-contact" aria-selected="false">Chicken 🍗 </a>
                    </li>
                     <li class="nav-item">
                      <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-pasta" role="tab" aria-controls="pills-contact" aria-selected="false">Pasta 🍝 </a>
                    </li>
                    <li class="nav-item">
                      <a class="nav-link" id="pills-contact-tab" data-toggle="pill" href="#pills-fastfood" role="tab" aria-controls="pills-contact" aria-selected="false">Fast Food 🍔 </a>
                    </li>
                  </ul>
                  <div class="tab-content" id="pills-tabContent">
                    <div class="tab-pane fade show active" id="pills-allitem" role="tabpanel" aria-labelledby="pills-home-tab">
                      
                        <div class="menu-content">
                            <div class="row">
                                <div class="col-lg-6 mt-5">
                                    <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_1.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chinese Pasta</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 150.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_2.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Fried Rice</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 250.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_3.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Pizza</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 299.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_4.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Noodles</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 129.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_5.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Grilled Chicken</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 149.99</h5></div></div>

                                    </div>
                                </div>
                                <div class="col-lg-6 mt-5">
                                   <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_6.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Egg and Cucumber</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 229.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_7.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Whit Rice</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 199.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_8.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Special Barger</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 249.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_9.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Vegetables Burger</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 199.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_10.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Brief Chicken</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 349.99</h5></div></div>

                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="pills-biriyani" role="tabpanel" aria-labelledby="pills-profile-tab">
                        <div class="menu-content">
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-6 mt-5">
                                     <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_2.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Fried Rice</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 250.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_6.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Egg & Cucumber</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 229.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_7.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken White Rice</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 199.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_9.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Biriyani</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 219.99</h5></div></div>

                                       
                                    </div>
                                </div>
                                <div class="col-lg-3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-chicken" role="tabpanel" aria-labelledby="pills-contact-tab">

                        <div class="menu-content">
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-6 mt-5">
                                     <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_1.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chiceken Pasta</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 150.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_2.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Fried Rice</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 250.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_3.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Pizza</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 299.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_4.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Noodles</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 129.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_5.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Grilled Chicken</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 149.99</h5></div></div>

                                    </div>
                                </div>
                                <div class="col-lg-3"></div>
                            </div>
                        </div>

                    </div>
                    <div class="tab-pane fade" id="pills-pasta" role="tabpanel" aria-labelledby="pills-contact-tab">
                      
                        <div class="menu-content">
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-6 mt-5">
                                     <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_1.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chiceken Pasta</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 150.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_4.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Noodles</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 129.99</h5></div></div>

                                         

                                    </div>
                                </div>
                                <div class="col-lg-3"></div>
                            </div>
                        </div>
                    </div>
                    <div class="tab-pane fade" id="pills-fastfood" role="tabpanel" aria-labelledby="pills-contact-tab">
                        
                        <div class="menu-content">
                            <div class="row">
                                <div class="col-lg-3"></div>
                                <div class="col-lg-6 mt-5">
                                     <div class="row">

                                        <div class="col-lg-9">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_1.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chinese Pasta</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 150.99</h5></div></div>

                                         <div class="col-lg-9 mt-3">
                                            <div class="menu-info d-flex">
                                                <div class="menu-image"><img src="{{ asset('img/menuThumb1_3.png') }}" alt=""></div>
                                                <div class="menu-text ml-4 mt-2">
                                                    <h4>Chicken Pizza</h4>
                                                    <p>It's a testament to our</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3"><div class="menu-price mt-4"><h5>BDT 299.99</h5></div></div>

                                         
                                    </div>
                                </div>
                                <div class="col-lg-3"></div>
                            </div>
                        </div>
                    </div>
                  </div>

              </div>
          </div>
        </div>
    </div>
 </section>
<!-- ============= Menu section end ============= -->

<!-- ========== marqou text animation start=========== -->
 <section class="text-animation">
  
  <div class="ticker-wrap">
    <span>CHICKEN PIZZA</span>
    <span>BURGER</span>
    <span>GRILLED CHICKEN</span>
    <span>ITALIANO FRENCH FRIES</span>
    <span>FRESH PASTA</span>
  </div>
 </section>
<!-- ========== marqou text animation end=========== -->

<!-- ========== Discount sectionn start ========== -->
    <section class="discount">
        <div class="container discount-container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="dis-image">
                        <img src="{{ asset('img/timerThumb1_1.png') }}" width="550px" alt="">
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="countdown-section">
                        <div class="countdown-content text-center">
                            <h2>🔥 Mega Discount Offer!</h2>
                            <p>Hurry up! Offer ends in:</p>

                            <div class="countdown-box">
                                <div class="time">
                                    <span id="days">00</span>
                                    <small>Days</small>
                                </div>
                                <div class="time">
                                    <span id="hours">00</span>
                                    <small>Hours</small>
                                </div>
                                <div class="time">
                                    <span id="minutes">00</span>
                                    <small>Minutes</small>
                                </div>
                                <div class="time">
                                    <span id="seconds">00</span>
                                    <small>Seconds</small>
                                </div>
                            </div>
                        </div>
                        <div class="countdown-btn text-center">
                            <a class="btn btn-primary" href="{{ route('menu') }}">See Menu <span><i class="fas fa-arrow-right"></i></span></a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
<!-- ========== Discount sectionn end ========== -->

<!-- ============== chef section start ============= -->
 <section class="chef-section">
    <div class="container">
        <div class="row">
            <div class="col">
                <div class="dishes-head text-center">
                   <h5>🍝OUR CHEFE🍔</h5>
                    <h1 class="">Meet Our Expert Chefe</h1>
              </div>
            </div>
        </div>
        <div class="row py-5">
            <div class="col-lg-4">
                <div class="chef-content">
                    <div class="card text-left">
                      <img class="card-img-top" src="{{ asset('img/chefeThumb1_1.png') }}" alt="">
                      <div class="card-body">
                        <h4 class="card-title">Ralph Edwards</h4>
                        <p class="card-text">Chef Lead</p>
                      </div>
                    </div>
                </div>
            </div>

             <div class="col-lg-4">
                <div class="chef-content">
                    <div class="card text-left">
                      <img class="card-img-top" src="{{ asset('img/chefeThumb1_2.png') }}" alt="">
                      <div class="card-body">
                        <h4 class="card-title">Leslie Alexander</h4>
                        <p class="card-text">Chef Lead</p>
                      </div>
                    </div>
                </div>
            </div>

             <div class="col-lg-4">
                <div class="chef-content">
                    <div class="card text-left">
                      <img class="card-img-top" src="{{ asset('img/chefeThumb1_3.png') }}" alt="">
                      <div class="card-body">
                        <h4 class="card-title">Ronald Richards</h4>
                        <p class="card-text">Chef Assistant</p>
                      </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
 </section>
<!-- ============== chef section end ============= -->

<!-- ========== blog section start ============== -->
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
<!-- ========== blog section end ============== -->

<!-- =========== gallery section start ============ -->
<section class="gallery-section py-5">
    <div class="gallery">
    <div><img src="{{ asset('img/galleryThumb1_1.jpg') }}" alt="1"></div>
    <div><img src="{{ asset('img/galleryThumb1_2.jpg') }}" alt="2"></div>
    <div><img src="{{ asset('img/galleryThumb1_3.jpg') }}" alt="3"></div>
    <div><img src="{{ asset('img/galleryThumb1_4.jpg') }}" alt="4"></div>
    <div><img src="{{ asset('img/galleryThumb1_5.jpg') }}" alt="5"></div>
    <div><img src="{{ asset('img/galleryThumb1_1.jpg') }}" alt="6"></div>
    <div><img src="{{ asset('img/galleryThumb1_2.jpg') }}" alt="7"></div>
    <div><img src="{{ asset('img/galleryThumb1_3.jpg') }}" alt="8"></div>
    <div><img src="{{ asset('img/galleryThumb1_4.jpg') }}" alt="9"></div>
    <div><img src="{{ asset('img/galleryThumb1_5.jpg') }}" alt="10"></div>

</div>
</section>
<!-- =========== gallery section end ============ -->


@endsection

