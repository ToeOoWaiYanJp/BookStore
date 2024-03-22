<div class="row gap-4 gap-md-0">
    <div class="col-md-6 px-3">
        <h4>Billing Details</h4>
        <form class="d-flex flex-column gap-3 p-4 my-3 bg-dark-subtle shadow-sm">
            <div class="row">
                <div class="col-6">
                    <label for="fname" class="form-label">First Name <span class="text-danger">*</span></label>
                    <input wire:model.live='firstName' type="text" id="fname" class="form-control"
                        placeholder="First name..">
                    @error('firstName')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="lname" class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input wire:model.live='lastName' type="text" id="lname" class="form-control"
                        placeholder="Last name..">
                    @error('lastName')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div>
                <label for="country" class="form-label">Country <span class="text-danger">*</span></label>
                <input wire:model.live='country' type="text" id="country" class="form-control"
                    placeholder="Country name..">
                @error('country')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="address" class="form-label">Township<span class="text-danger">*</span></label>
                <input wire:model.live='township' type="text" id="address" class="form-control"
                    placeholder="Township..">
                @error('township')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="address" class="form-label">Address Line <span class="text-danger">*</span></label>
                <input wire:model.live='address' type="text" id="address" class="form-control"
                    placeholder="Address Line..">
                @error('address')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div>
                <label for="number" class="form-label">Zip Code<span class="text-danger">*</span></label>
                <input wire:model.live='zipCode' type="number" id="address" class="form-control"
                    placeholder="Zipcode">
                @error('zipCode')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <div class="row">
                <div class="col-6">
                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input wire:model.live='email' type="email" id="email" class="form-control"
                        placeholder="******@gmail.com" @auth
disabled @endauth>
                    @error('email')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="col-6">
                    <label for="phone" class="form-label">Phone <span class="text-danger">*</span></label>
                    <input wire:model.live='phone' type="phone" id="phone" class="form-control"
                        placeholder="Phone number..">
                    @error('phone')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            <div class="mt-3">
                @if (session()->has('success'))
                    <p class="mb-1 text-success">{{ session()->get('success') }}</p>
                @endif
                <button wire:click.prevent='saveBillingDetails()' type="submit"
                    class="btn btn-primary rounded-3">Save</button>
                <button wire:click.prevent='resetBillingDetails()' class="btn btn-danger rounded-3">Reset</button>
            </div>
        </form>
        @if ($deliveryNeeded)
            <div class="bg-dark-subtle shadow-sm rounded-3 p-4 my-2">
                <h5 class="mb-3">Delivery Options</h5>
                <div class="d-flex flex-column gap-3">
                    <a href="javascript:void(0)" wire:click="changeDeliveryOption(1,'Standard USPS', 3.99)"
                        class="d-flex align-items-center gap-2 border p-3 rounded-3 text-dark text-decoration-none {{ $deliveryOption === 1 ? 'border-danger' : 'border-dark-subtle' }}">
                        <div class="{{ $deliveryOption === 1 ? 'deli-opt-active' : 'deli-opt' }}"></div>
                        Standard USPS (4-10 Days) $3.99
                    </a>
                    <a href="javascript:void(0)" wire:click="changeDeliveryOption(2,'Priority USPS', 7.99)"
                        class="d-flex align-items-center gap-2 border p-3 rounded-3 text-dark text-decoration-none {{ $deliveryOption === 2 ? 'border-danger' : 'border-dark-subtle' }}">
                        <div class="{{ $deliveryOption === 2 ? 'deli-opt-active' : 'deli-opt' }}"></div>
                        Priority USPS (3-5 Days) $7.99
                    </a>
                    <a href="javascript:void(0)" wire:click="changeDeliveryOption(3,'UPS SurePost', 12.99)"
                        class="d-flex align-items-center gap-2 border p-3 rounded-3 text-dark text-decoration-none {{ $deliveryOption === 3 ? 'border-danger' : 'border-dark-subtle' }}">
                        <div class="{{ $deliveryOption === 3 ? 'deli-opt-active' : 'deli-opt' }}"></div>
                        UPS SurePost (3-8 Days) $12.99
                    </a>
                    <a href="javascript:void(0)" wire:click="changeDeliveryOption(4,'UPS Ground', 14.99)"
                        class="d-flex align-items-center gap-2 border p-3 rounded-3 text-dark text-decoration-none {{ $deliveryOption === 4 ? 'border-danger' : 'border-dark-subtle' }}">
                        <div class="{{ $deliveryOption === 4 ? 'deli-opt-active' : 'deli-opt' }}"></div>
                        UPS Ground (3-8 Days) $14.99
                    </a>
                </div>
            </div>
        @endif
    </div>
    <div class="col-md-6 px-3">
        <h4>Order Details</h4>
        <div class="d-flex flex-column gap-3 p-4 my-3 bg-dark-subtle shadow-sm">
            <div class="row border-bottom border-dark pb-2 text-center">
                <div class="col-4 fw-bold">Book Title</div>
                <div class="col-4 fw-bold">Quantity</div>
                <div class="col-4 fw-bold">Total</div>
            </div>
            @if (!empty($cart))
                @foreach ($cart as $key => $item)
                    <div class="row pb-2">
                        <div class="col-4 fw-bold"><small>{{ $item['name'] }}
                                {{ !empty($item['format']) ? '(' . $item['format'] . ')' : '' }}</small></div>
                        <div class="col-4 text-center">{{ $item['quantity'] }}</div>
                        <div class="col-4 text-center">${{ $item['price'] * $item['quantity'] }}</div>
                    </div>
                @endforeach
            @endif
            @if (!empty($coupon))
                <div class="row pb-2">
                    <div class="col-4 fw-bold">Coupon/Gift Card</div>
                    <div class="col-4 text-center"></div>
                    @if (!empty($coupon['percent_off']))
                        <div class="col-4 text-center">-{{ $coupon['percent_off'] }}%</div>
                    @else
                        <div class="col-4 text-center">-{{ $coupon['amount_off'] / 100 }}$</div>
                    @endif
                </div>
            @endif
            <div class="row pb-2">
                <div class="col-4 fs-5 fw-bold">Total</div>
                <div class="col-4 offset-4 text-center fs-5 fw-bold">${{ $total }}</div>
            </div>
        </div>

        @if ($payment !== '2')
            <div class="border bg-white bg-opacity-50 border-secondary-subtle rounded-3 p-4 my-2">
                <h5>Gift Card Code or Coupon Code</h5>
                <form class="d-flex gap-3 my-3">
                    <input wire:model='discountCode' type="text" placeholder="Enter code here.."
                        class="form-control">
                    <button wire:click.prevent='applyDiscountCode()'
                        class="btn btn-outline-dark rounded-pill">Apply</button>
                </form>
                @if (session()->has('apply_success'))
                    <p class="mb-0 text-success">{{ session()->get('apply_success') }}</p>
                @endif
                @if (session()->has('apply_error'))
                    <p class="mb-0 text-danger">{{ session()->get('apply_error') }}</p>
                @endif
            </div>
        @endif

        <form class="d-flex flex-column gap-4 mt-4">
            <select wire:model.live='payment' name="" id="payment" class="form-select">
                <option id="select" value="0" {{ $payment === '0' ? '' : 'disabled' }}>Select payment method
                </option>
                <option value="1">Card</option>
                @if ($deliveryNeeded)
                    <option value="2">Cash on Delivery</option>
                @endif
            </select>
            <div>
                <button id="place" wire:click.prevent="checkout()" class="btn btn-warning me-2 triggerLoading"
                    {{ $payment === 0 ? 'disabled' : '' }}>Place my Order</button>
                <a href="{{ route('user.book.index') }}" class="btn btn-outline-success">Return to Shopping</a>
            </div>
        </form>
    </div>
</div>
