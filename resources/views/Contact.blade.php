@extends('layouts.Layout')

@section('main')
     <section class="exclusive">
        <div class="container">
            <div class="row">
                <div class="col">
                    <div class="ex-content">
                        <h1>Reservation A Table</h1>
                        <a href="{{ route('home') }}">Home /</a>
                        <span>Reserve</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="contact-info py-5">
        <div class="container">
            <div class="row">

                <div class="col-lg-3">
                    <div class="contact-content">
                        <div class="card text-center contact-card">
                            <div class="card-image"><img src="{{ asset('img/location.png') }}" alt=""></div>
                            <div class="card-body">
                                <h4>Our Address</h4>
                                <p>4517 Washington Ave. Manchester, Kentucky 39495</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="contact-content">
                        <div class="card text-center contact-card">
                            <div class="card-image"><img src="{{ asset('img/gmail.png') }}" alt=""></div>
                            <div class="card-body">
                                <h4>fresheat@gmail.com</h4>
                                <p>Email us anytime for any kind ofquety.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="contact-content">
                        <div class="card text-center contact-card">
                            <div class="card-image"><img src="{{ asset('img/phone.png') }}" alt=""></div>
                            <div class="card-body">
                                <h4>Hot: +208-666-01112</h4>
                                <p>24/7/365 priority Live Chat and ticketing support.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3">
                    <div class="contact-content">
                        <div class="card text-center contact-card">
                            <div class="card-image"><img src="{{ asset('img/clock.png') }}" alt=""></div>
                            <div class="card-body">
                                <h4>Opening Hour</h4>
                                <p>Sunday-Fri: 9 AM – 6 PM Saturday: 9 AM – 4 PM</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <section class="contact py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-3"></div>
                <div class="col-lg-6">
                    <div class="contact-form reserve-card">
                        <form action="{{ route('reserve') }}" method="post">
                            <h2>Book A Table</h2>
                            @csrf
                            <div class="row mb-3">
                                <div class="col-lg-6">
                                    <div class="form-group">
                                      <label for="name">Name <span class="text-danger">*</span></label>
                                      <input value="{{ old('name') }}" type="text" name="name" id="name" class="form-control mb-3" placeholder="" aria-describedby="helpId">
                                      @error('name')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                      <label for="phone">phone <span class="text-danger">*</span></label>
                                      <input value="{{ old('phone') }}" type="text" name="phone" id="phone" class="form-control mb-3" placeholder="" aria-describedby="helpId">
                                       @error('phone')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <label for="guest">How many guest <span class="text-danger">*</span></label>
                                    <select name="guest" id="guest" class="form-select" aria-label="Default select example">
                                      <option selected>Number Of guest</option>
                                      <option value="1">1</option>
                                      <option value="2">2</option>
                                      <option value="3">3</option>                                      
                                      <option value="4">4</option>                                      
                                      <option value="5">5</option>                                      
                                      <option value="6">6</option>                                      
                                      <option value="7">7</option>                                      
                                      <option value="8">8</option>                                      
                                      <option value="9">9</option>                                      
                                      <option value="10">10</option>
                                      {{ old('guest') }}                                      
                                    </select>
                                     @error('guest')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror
                                </div>
                                <div class="col-lg-6">
                                    <div class="form-group">
                                      <label for="date">Date <span class="text-danger">*</span></label>
                                      <input value="{{ old('date') }}" type="date" name="date" id="date" class="form-control" placeholder="" aria-describedby="helpId">
                                       @error('date')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror
                                    </div>
                                </div>
                            </div>

                                <label for="time">Time <span class="text-danger">*</span></label>
                                    <select name="time" id="time" class="form-select mb-3" aria-label="Default select example">
                                      <option selected>Select Time</option>
                                      <option value="1">11:00 Am</option>
                                      <option value="2">12:00 Pm</option>
                                      <option value="3">04:00 Pm</option>                                      
                                      <option value="4">05:00 Pm</option>                                      
                                      <option value="5">06:00 Pm</option>                                      
                                      <option value="6">07:00 Pm</option>                                      
                                      <option value="7">08:00 Pm</option>                                      
                                      <option value="8">09:00 Pm</option>                                      
                                      <option value="9">10:00 Pm</option>     
                                      {{ old('time') }}                                                                     
                                    </select>
                                     @error('time')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror

                                <div class="form-group">
                                <label for="detail">Details <span class="text-danger">*</span></label>
                                <textarea class="form-control mb-4" name="detail" id="detail" rows="3">{{ old('detail') }}</textarea>
                                 @error('detail')
                                          <small class="text-danger">{{ $message }}</small>
                                      @enderror
                                </div>
                            <button class="btn btn-primary w-100" type="submit">Book Table <span><i class="fas fa-arrow-right"></i></span></button>
                        </form>
                    </div>
                </div>                
                <div class="col-lg-3"></div>
            </div>
        </div>
    </section>
@endsection