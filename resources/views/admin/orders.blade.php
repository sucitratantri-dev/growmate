
@extends('admin.layout')

@section('content')
    <div class="admin-heading">
        <h1>Kelola Pesanan</h1>
    </div>

    <div class="admin-card table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nomor</th>
                    <th>Pelanggan</th>
                    <th>Total</th>
                    <th>Pembayaran</th>
                    <th>Status</th>
                    <th>Ubah status</th>
                </tr>
            </thead>

            <tbody>
                @foreach($orders as $o)
                    <tr>
                        <td>{{ $o->order_number }}</td>
                        <td>{{ $o->user?->name }}</td>
                        <td>Rp {{ number_format($o->total, 0, ',', '.') }}</td>
                        <td>{{ $o->payment_status }}</td>
                        <td>{{ $o->status }}</td>

                        <td>
                            <form
                                method="post"
                                action="{{ route('admin.orders.status', $o) }}"
                            >
                                @csrf
                                @method('PATCH')

                                <select name="status">
                                    <option value="processing">Processing</option>
                                    <option value="shipped">Shipped</option>
                                    <option value="completed">Completed</option>
                                    <option value="cancelled">Cancelled</option>
                                </select>

                                <input
                                    name="tracking_number"
                                    placeholder="No. resi"
                                >

                                <button class="btn btn-small">
                                    Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $orders->links() }}
    </div>
@endsection
