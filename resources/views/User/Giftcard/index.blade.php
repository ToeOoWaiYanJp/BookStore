@extends('User.Layout.master')

@section('content')
    <div class="min-vh-100 container-fluid-lg p-0">
        <div class="text-center px-0 px-md-5 pt-5 mx-0 mx-md-5">
            <h3>Gift Card</h3>
            <p class="px-5">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam repellendus neque, iure quam
                laudantium natus? Iusto, quis autem! Reiciendis accusamus harum nihil ab magnam facilis autem tenetur esse
                odit corrupti!</p>
        </div>
        <div class="container-fluid">
            <div class="row justify-content-center p-3 p-lg-5">
                <div class="col-md-3 col-lg-2 p-0 py-5 d-none d-md-block">
                    <div
                        class="bg-warning bg-opacity-50 text-light p-2 p-md-4 h-100 d-flex flex-column gap-4 justify-content-center align-items-center rounded-start">
                        <img src="{{ asset('img/giftCard.jpg') }}" alt="" class="img-fluid shadow-sm">
                        <p class="text-dark">Esse officiis molestiae voluptates rem deserunt dignissimos error vel facere
                            enim suscipit!</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4 bg-warning bg-opacity-75 p-4 rounded-3">
                    <div>
                        <form action="{{ route('user.giftcard.store') }}" method="POST" class="d-flex flex-column gap-3">
                            @csrf
                            <div>
                                <label for="sender">From:</label>
                                <input type="text" readonly value="{{auth()->user()->email}}" class="form-control" name="from" placeholder="Enter sender's email"
                                    id="sender">
                                @error('from')
                                    <span class="text-danger d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <label for="receiver">To:</label>
                                <input type="text" class="form-control" name="to"
                                    placeholder="Enter receiver's email" id="receiver">
                                @error('to')
                                    <span class="text-danger d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <p class="fw-bold text-dark text-opacity-75">Choose an amount:</p>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="price" id="inlineRadio1"
                                        value="25">
                                    <label class="form-check-label" for="inlineRadio1">25$</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="price" id="inlineRadio2"
                                        value="50">
                                    <label class="form-check-label" for="inlineRadio2">50$</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="price" id="inlineRadio3"
                                        value="75">
                                    <label class="form-check-label" for="inlineRadio3">75$</label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="price" id="inlineRadio4"
                                        value="100">
                                    <label class="form-check-label" for="inlineRadio4">100$</label>
                                </div>
                                @error('price')
                                    <span class="text-danger d-block">{{ $message }}</span>
                                @enderror
                            </div>
                            <textarea name="description" id="" cols="30" rows="5" class="form-control"
                                placeholder="Include a message.."></textarea>
                            @error('description')
                                <span class="text-danger d-block">{{ $message }}</span>
                            @enderror
                            <input type="submit" value="Add To Cart" class="btn btn-success my-2">
                        </form>
                    </div>
                </div>
                <div class="col-md-3 col-lg-2 p-0 py-5 d-none d-md-block">
                    <div
                        class="bg-warning bg-opacity-50 text-light p-2 p-md-4 h-100 d-flex flex-column gap-4 justify-content-center align-items-center rounded-end">
                        <img src="{{ asset('img/giftCard.jpg') }}" alt="" class="img-fluid shadow-sm">
                        <p class="text-dark">Esse officiis molestiae voluptates rem deserunt dignissimos error vel facere
                            enim suscipit!</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
