@extends('layouts.app')

@section('title', 'Book ' . $tour->title . ' - Viatours')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-6">
        <a href="{{ route('tours.show', $tour->slug) }}" class="text-sherpa-blue dark:text-summer-blue hover:underline">
            ← Back to Tour
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Booking Form -->
        <div class="lg:col-span-2">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Complete Your Booking</h1>

                <form method="POST" action="{{ route('bookings.store') }}" id="booking-form">
                    @csrf
                    <input type="hidden" name="tour_id" value="{{ $tour->id }}">
                    <input type="hidden" name="tour_date_id" value="{{ $tourDate->id ?? '' }}">

                    <!-- Tour Date Selection -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Select Date</label>
                        <select name="tour_date_id" id="tour_date" required class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            @foreach($tour->dates->where('is_available', true) as $date)
                                @if($date->getRemainingSlots() > 0)
                                    <option value="{{ $date->id }}" {{ $tourDate && $tourDate->id == $date->id ? 'selected' : '' }}>
                                        {{ $date->start_date->format('M d, Y') }} - {{ $date->end_date->format('M d, Y') }}
                                        ({{ $date->getRemainingSlots() }} slots available)
                                    </option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <!-- Number of Travelers -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Number of Travelers</label>
                        <input type="number" name="number_of_travelers" id="travelers" min="1" max="{{ $tour->max_people }}" value="1" required
                            class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>

                    <!-- Traveler Details -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Traveler Information</h3>
                        <div id="traveler-details" class="space-y-4">
                            <div class="traveler-info border dark:border-gray-700 rounded-lg p-4">
                                <h4 class="font-semibold text-gray-900 dark:text-white mb-3">Traveler 1</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <input type="text" name="traveler_details[0][name]" placeholder="Full Name" required
                                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <input type="number" name="traveler_details[0][age]" placeholder="Age" required
                                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <input type="email" name="traveler_details[0][email]" placeholder="Email" required
                                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                    <input type="tel" name="traveler_details[0][phone]" placeholder="Phone" required
                                        class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Special Requests -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Special Requests (Optional)</label>
                        <textarea name="special_requests" rows="3" class="w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                            placeholder="Any special requirements or requests..."></textarea>
                    </div>

                    <!-- Coupon Code -->
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-gray-700 dark:text-gray-300 mb-2">Coupon Code</label>
                        <div class="flex gap-2">
                            <input type="text" id="coupon_code" name="coupon_code" placeholder="Enter coupon code"
                                class="flex-1 rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                            <button type="button" onclick="applyCoupon()" class="bg-avocado-green hover:bg-avocado-green-600 text-white px-6 py-2 rounded-lg transition">
                                Apply
                            </button>
                        </div>
                        <p id="coupon-message" class="mt-2 text-sm"></p>
                    </div>

                    <button type="submit" class="w-full bg-dark-salmon hover:bg-dark-salmon-600 text-white py-3 rounded-lg font-semibold transition">
                        Proceed to Payment
                    </button>
                </form>
            </div>
        </div>

        <!-- Booking Summary -->
        <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 sticky top-20">
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Booking Summary</h3>
                
                <div class="space-y-4 mb-6">
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Tour</p>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $tour->title }}</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Duration</p>
                        <p class="font-semibold text-gray-900 dark:text-white">{{ $tour->duration_days }} Days</p>
                    </div>
                    <div>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Price per person</p>
                        <p class="font-semibold text-gray-900 dark:text-white">${{ number_format($tour->price_per_person, 2) }}</p>
                    </div>
                </div>

                <div class="border-t dark:border-gray-700 pt-4 space-y-2">
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                        <span id="subtotal" class="font-semibold text-gray-900 dark:text-white">${{ number_format($tour->price_per_person, 2) }}</span>
                    </div>
                    <div class="flex justify-between" id="discount-row" style="display: none;">
                        <span class="text-gray-600 dark:text-gray-400">Discount</span>
                        <span id="discount" class="font-semibold text-avocado-green">-$0.00</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-600 dark:text-gray-400">Tax (18%)</span>
                        <span id="tax" class="font-semibold text-gray-900 dark:text-white">$0.00</span>
                    </div>
                    <div class="flex justify-between text-lg font-bold border-t dark:border-gray-700 pt-2">
                        <span class="text-gray-900 dark:text-white">Total</span>
                        <span id="total" class="text-sherpa-blue dark:text-summer-blue">${{ number_format($tour->price_per_person * 1.18, 2) }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
const pricePerPerson = {{ $tour->price_per_person }};
let discountAmount = 0;

document.getElementById('travelers').addEventListener('input', updatePricing);

function updatePricing() {
    const travelers = parseInt(document.getElementById('travelers').value) || 1;
    const subtotal = pricePerPerson * travelers;
    const taxAmount = (subtotal - discountAmount) * 0.18;
    const total = subtotal - discountAmount + taxAmount;

    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '$' + taxAmount.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);

    updateTravelerForms(travelers);
}

function updateTravelerForms(count) {
    const container = document.getElementById('traveler-details');
    const currentCount = container.querySelectorAll('.traveler-info').length;

    if (count > currentCount) {
        for (let i = currentCount; i < count; i++) {
            const html = `
                <div class="traveler-info border dark:border-gray-700 rounded-lg p-4">
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-3">Traveler ${i + 1}</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input type="text" name="traveler_details[${i}][name]" placeholder="Full Name" required class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <input type="number" name="traveler_details[${i}][age]" placeholder="Age" required class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <input type="email" name="traveler_details[${i}][email]" placeholder="Email" required class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                        <input type="tel" name="traveler_details[${i}][phone]" placeholder="Phone" required class="rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
        }
    } else if (count < currentCount) {
        const forms = container.querySelectorAll('.traveler-info');
        for (let i = count; i < currentCount; i++) {
            forms[i].remove();
        }
    }
}

function applyCoupon() {
    const code = document.getElementById('coupon_code').value;
    const travelers = parseInt(document.getElementById('travelers').value) || 1;
    const amount = pricePerPerson * travelers;

    fetch("{{ route('bookings.apply-coupon') }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            coupon_code: code,
            tour_id: {{ $tour->id }},
            amount: amount
        })
    })
    .then(response => response.json())
    .then(data => {
        const messageEl = document.getElementById('coupon-message');
        if (data.success) {
            discountAmount = data.discount;
            document.getElementById('discount').textContent = '-$' + discountAmount.toFixed(2);
            document.getElementById('discount-row').style.display = 'flex';
            messageEl.textContent = data.message;
            messageEl.className = 'mt-2 text-sm text-avocado-green';
            updatePricing();
        } else {
            messageEl.textContent = data.message;
            messageEl.className = 'mt-2 text-sm text-red-600';
        }
    });
}
</script>
@endsection
