@extends('layouts.app')

@section('title', 'Payment - Viatours')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
        <h1 class="text-3xl font-bold text-gray-900 dark:text-white mb-6">Complete Payment</h1>

        <!-- Booking Summary -->
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-6 mb-8">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Booking Details</h2>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Booking ID</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->booking_id }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Tour</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tour->title }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Date</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->tourDate->start_date->format('M d, Y') }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Travelers</p>
                    <p class="font-semibold text-gray-900 dark:text-white">{{ $booking->number_of_travelers }}</p>
                </div>
            </div>

            <div class="border-t dark:border-gray-600 mt-4 pt-4">
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 dark:text-gray-400">Subtotal</span>
                    <span class="text-gray-900 dark:text-white">${{ number_format($booking->total_amount, 2) }}</span>
                </div>
                @if($booking->discount_amount > 0)
                    <div class="flex justify-between mb-2">
                        <span class="text-gray-600 dark:text-gray-400">Discount</span>
                        <span class="text-avocado-green">-${{ number_format($booking->discount_amount, 2) }}</span>
                    </div>
                @endif
                <div class="flex justify-between mb-2">
                    <span class="text-gray-600 dark:text-gray-400">Tax</span>
                    <span class="text-gray-900 dark:text-white">${{ number_format($booking->tax_amount, 2) }}</span>
                </div>
                <div class="flex justify-between text-xl font-bold border-t dark:border-gray-600 pt-2">
                    <span class="text-gray-900 dark:text-white">Total Amount</span>
                    <span class="text-sherpa-blue dark:text-summer-blue">${{ number_format($booking->final_amount, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Payment Methods -->
        <div class="mb-8">
            <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Select Payment Method</h2>
            <div class="space-y-3">
                <label class="flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-sherpa-blue transition">
                    <input type="radio" name="payment_method" value="razorpay" checked class="mr-3">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 dark:text-white">Razorpay</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Pay with credit/debit card, UPI, net banking</p>
                    </div>
                </label>
                <label class="flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-sherpa-blue transition">
                    <input type="radio" name="payment_method" value="stripe" class="mr-3">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 dark:text-white">Stripe</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Secure payment with Stripe</p>
                    </div>
                </label>
                <label class="flex items-center p-4 border-2 border-gray-300 dark:border-gray-600 rounded-lg cursor-pointer hover:border-sherpa-blue transition">
                    <input type="radio" name="payment_method" value="paypal" class="mr-3">
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900 dark:text-white">PayPal</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">Pay with your PayPal account</p>
                    </div>
                </label>
            </div>
        </div>

        <!-- Payment Button -->
        <button onclick="processPayment()" class="w-full bg-dark-salmon hover:bg-dark-salmon-600 text-white py-4 rounded-lg text-lg font-semibold transition">
            Pay ${{ number_format($booking->final_amount, 2) }}
        </button>

        <p class="text-center text-sm text-gray-600 dark:text-gray-400 mt-4">
            Your payment information is secure and encrypted
        </p>
    </div>
</div>

<script>
function processPayment() {
    const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
    
    // Simulate payment processing (In production, integrate with actual payment gateway)
    const paymentId = 'PAY' + Date.now();
    
    fetch("{{ route('bookings.process-payment', $booking->id) }}", {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            payment_method: paymentMethod,
            payment_id: paymentId
        })
    })
    .then(response => response.json())
    .then(data => {
        window.location.href = "{{ route('bookings.confirmation', $booking->id) }}";
    })
    .catch(error => {
        alert('Payment failed. Please try again.');
    });
}
</script>
@endsection
