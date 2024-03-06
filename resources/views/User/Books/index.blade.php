@extends('User.Layout.master')

@section('content')
    <div class="container-fluid-lg p-0 bg-secondary-subtle">
        <div class="modal fade" id="chooseModal" tabindex="-1" aria-labelledby="chooseModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content text-center">
                    <div class="modal-body pb-1 pt-3 fw-bold">
                        <input type="hidden" value="" name="book" id="book_id">
                        <p class="mt-4">Choose the format that you would like to purchase..</p>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio1" value="1e+1h"
                                checked>
                            <label class="form-check-label" for="inlineRadio1">EBook + Hard Copy</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio2" value="1e">
                            <label class="form-check-label" for="inlineRadio2">Ebook</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="format" id="inlineRadio3" value="1h">
                            <label class="form-check-label" for="inlineRadio3">Hard Copy</label>
                        </div>
                        <div class="modal-footer d-flex justify-content-center">
                            <button id="addCart" type="submit" class="btn btn-warning px-4 py-1 fw-bold">Choose
                                Format</button>
                            <button id="closeChooseModal" type="button" class="btn btn-danger px-4 py-1"
                                data-bs-dismiss="modal">Cancel</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- category section start  -->
        <livewire:shop-filter>
            <!-- category section end  -->
    </div>
@endsection
