@extends('layouts.Layout')
@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>Order Now</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="order-form">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="order-content text-center">
                        <h1 class="mt-5">Special Beef Burger</h1>
                        <h5>25% offer Now</h5>
                        <img src="{{ asset('img/18.png') }}" width="600px" alt="">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="order-reserv mt-5">
                        <div class="card reserve-card">
                            <div class="card-header text-center">Order Now</div>
                            <form action="{{ route('order.store') }}" method="post">
                                @csrf
                                <div class="form-group">  
                                    <label for="name">Enter name *</label>                               
                                  <input type="text" value="{{ old('name') }}" name="name" id="name" class="form-control mb-3" placeholder="" aria-describedby="helpId">             
                                  @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                  @enderror                   
                                </div>

                                <div class="row">
                                    <div class="col-lg-6 mb-3">
                                        <div class="form-group">
                                            <label for="email">Enter Email *</label>                                 
                                        <input type="email" value="{{ old('email') }}" name="email" id="email" class="form-control" placeholder="" aria-describedby="helpId">  
                                               @error('email')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror                          
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <div class="form-group">      
                                        <label for="phone">Enter Phone *</label>                           
                                        <input type="text" value="+88{{ old('phone') }}" name="phone" id="phone" class="form-control" placeholder="" aria-describedby="helpId">   
                                         @error('phone')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror                               
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <div class="form-group">     
                                        <label for="date">Selcet date *</label>                            
                                        <input type="date" value="{{ old('date') }}" name="date" id="" class="form-control" placeholder="" aria-describedby="helpId">   
                                         @error('date')
                                            <small class="text-danger">{{ $message }}</small>
                                        @enderror                               
                                        </div>
                                    </div>
                                    <div class="col-lg-6 mb-3">
                                        <label for="item">Select Item *</label>
                                        <select class="form-select" name="select" id="item" aria-label="Default select example">
                                          <option selected>All Items</option>
                                          <option >Chicken Fried Rice</option>
                                          <option >Chicken Pasta</option>
                                          <option >Chicken Pizza</option>
                                          <option >Chicken Grilled</option>
                                          <option >Egg & Cucumber</option>
                                          <option >Chicken Noodles</option>
                                          <option >Beef Burger</option>
                                          <option >Chicken Sandwich</option>
                                          <option >Chicken Shawrma</option>
                                          <option >Beef Stack</option>
                                          {{ old('select') }}
                                        </select>
                                         @error('select')
                                    <small class="text-danger">{{ $message }}</small>
                                  @enderror  
                                    </div>
                                </div>
                                <div class="form-group">  
                                    <label for="number">Enter Quantity *</label>                               
                                    <input type="number" value="{{ old('qty') }}" name="qty" id="number" class="form-control mb-3" placeholder="" aria-describedby="helpId">        
                                     @error('qty')
                                    <small class="text-danger">{{ $message }}</small>
                                  @enderror                          
                                    </div>
                                <div class="form-group">
                                  <label for="address">Address *</label>
                                  <textarea class="form-control mb-4" name="address" id="address" rows="3">{{ old('address') }}</textarea>
                                     @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                  @enderror  
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Order Now <span><i class="fas fa-arrow-right"></i></span></button>
                            </form>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection