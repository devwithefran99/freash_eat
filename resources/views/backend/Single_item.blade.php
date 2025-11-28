@extends('layouts.Layout')
@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>Food Details</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>Food</span>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="single-items py-5">
        <div class="container single-container">
            <div class="row">

                <div class="col-lg-6">
                    <div class="single-content-image">
                        <img src="{{ asset('img/dishes1_1.png') }}" alt="">
                        <div class="single-shape">
                            <img src="{{ asset('img/circleShape.png') }}" alt="">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="single-text">
                       <div class="card single-card">
                             <div class="text d-flex justify-content-between">
                                <div class="text-one"><h2>Chicken Fried Rice</h2></div>
                                <div class="text-two"> <h3>250.99 BDT</h3></div>
                             </div>
                        <p>Aliquam hendrerit a augue insuscipit. Etiam aliquam massa quis des mauris commodo venenatis ligula commodo leez sed blandit convallis dignissim onec vel pellentesque neque.convallis dignissim onec vel pellentesque neque</p>
                        <a class="btn btn-primary" href="{{ route('order') }}">Order Now</a>
                       </div>
                    </div>
                </div>


            </div>
            <div class="row mt-5">
                <div class="product-des">
                    <h2>product Description</h2>
                    <p>product DescriptionNeque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Lorem Ipsum is simply dummy text of the printing and typesetting industry.When an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Neque porro est qui dolorem ipsum quia quaed inventor veritatis et quasi architecto beatae vitae dicta sunt explicabo. Aelltes port lacus quis enim var sed efficitur turpis gilla sed sit amet finibus eros. Lorem Ipsum is simply dummy text of the printing and typesetting industry.</p>
                </div>
            </div>
        </div>
    </section>
@endsection