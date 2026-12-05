@extends("layouts.app")

@section("title", "History")

@section("content")
<div>
    <!-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi -->
    <h1>Transaction History</h1>

    @if ($transactions->isEmpty())
        <div class="card empty">You have no transactions yet.</div>
    @else
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transactions as $transaction)
                    <tr>
                        <td>{{ $transaction->id }}</td>
                        <td>{{ $transaction->created_at->format("d M Y H:i") }}</td>
                        <td>Rp {{ number_format($transaction->total_price, 0, ",", ".") }}</td>
                        <td><a class="btn btn-secondary" href="{{ route("transactions.show", $transaction) }}">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="pagination-wrap">{{ $transactions->links() }}</div>
    @endif
</div>
@endsection
