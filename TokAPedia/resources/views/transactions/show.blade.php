@extends("layouts.app")

@section("title", "Receipt")

@section("content")
<div>
    <!-- Happiness is not something readymade. It comes from your own actions. - Dalai Lama -->
    <h1>Receipt</h1>

    <div class="card">
        <p>Transaction ID: <strong>{{ $transaction->id }}</strong></p>
        <p>Date: {{ $transaction->created_at->format("d M Y H:i") }}</p>
        <p>Shipping Address: {{ $transaction->shipping_address }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($transaction->details as $detail)
                <tr>
                    <td>{{ $detail->product_name }}</td>
                    <td>Rp {{ number_format($detail->price, 0, ",", ".") }}</td>
                    <td>{{ $detail->quantity }}</td>
                    <td>Rp {{ number_format($detail->price * $detail->quantity, 0, ",", ".") }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p class="price">Total: Rp {{ number_format($transaction->total_price, 0, ",", ".") }}</p>
    <a class="btn btn-secondary" href="{{ route("transactions.index") }}">Back to History</a>
</div>
@endsection
