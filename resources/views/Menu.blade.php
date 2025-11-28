@extends('layouts.Layout')

@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>Food Menu</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>Food Menu</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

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
        <div class="row">
            <div class="col-lg-5"></div>
            <div class="col-lg-2"> <a class="btn btn-primary" href="{{ route('order') }}">Order Now <span><i class="fas fa-arrow-right"></i></span></a></div>
            <div class="col-lg-5"></div>
        </div>
    </div>
 </section>
@endsection