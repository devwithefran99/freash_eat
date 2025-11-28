@extends('layouts.Layout')
@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>View All Items</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>Items</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bkall-items py-5">
        <div class="container">
            <div class="row py-5">
                <div class="col">
                    <div class="dishes-head text-center">
                   <h5>🍝 POPULOUR DISHES 🍔</h5>
                    <h1 class="">Best selling Dishes</h1>
              </div>
                </div>
            </div>
            <div class="row">
                  <!-- Food Item 1 -->
                <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(1)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_1.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Fried Rice</h5>
                            <p>Price: <strong class="text-black">250.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.single') }}">See Details</a>
                        </div>
                    </div>
                </div>

                <!-- Food Item 2 -->
                 <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(2)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_2.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Pasta</h5>
                            <p>Price: <strong class="text-black">150.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.pasta') }}">See Details</a>                            
                        </div>
                    </div>
                </div>

                 <!-- Food Item 3 -->
                 <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(3)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_3.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Pizza</h5>
                            <p>Price: <strong class="text-black">299.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.pizza') }}">See Details</a>                       
                        </div>
                    </div>
                </div>
                <!-- Food Item 4 -->
                 <div class="col-lg-3">
                    <div class="card text-center mb-4" onclick="openSingle(4)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_4.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Noodles</h5>
                            <p>Price: <strong class="text-black">129.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.noodles') }}">See Details</a>
                        </div>
                    </div>
                </div>

                 <!-- Food Item 4 -->
                 <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(5)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_4.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Noodles</h5>
                            <p>Price: <strong class="text-black">129.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.noodles') }}">See Details</a>
                        </div>
                    </div>
                </div>

                  <!-- Food Item 3 -->
                 <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(6)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_3.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Pizza</h5>
                            <p>Price: <strong class="text-black">299.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.pizza') }}">See Details</a>                       
                        </div>
                    </div>
                </div>

                 <!-- Food Item 2 -->
                 <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(7)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_2.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Pasta</h5>
                            <p>Price: <strong class="text-black">150.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.pasta') }}">See Details</a>                            
                        </div>
                    </div>
                </div>

                  <!-- Food Item 1 -->
                <div class="col-lg-3">
                    <div class="card text-center" onclick="openSingle(8)">
                        <div class="card-image">
                            <img src="{{ asset('img/dishes1_1.png') }}">
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">Chicken Fried Rice</h5>
                            <p>Price: <strong class="text-black">250.99 BDT</strong></p>
                            <a class="btn btn-primary" href="{{ route('backend.single') }}">See Details</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection