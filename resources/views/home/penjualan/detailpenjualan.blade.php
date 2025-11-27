@extends('layouts.master')

@section('content')
<div class="container">
    <h2>Detail Penjualan #{{ $penjualan->id }}</h2>
    <p><strong>Tanggal:</strong> {{ $penjualan->tanggal_penjualan }}</p>
    <p><strong>Pelanggan:</strong> {{ $penjualan->pelanggan->nama ?? '-' }}</p>


    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Produk</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penjualan->detailPenjualan as $detail)
            <tr>
                <td>{{ $detail->produk->nama ?? '-' }}</td>
                <td>{{ $detail->jumlah }}</td>
                <td>{{ number_format($detail->harga, 0, ',', '.') }}</td>
                <td>{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th colspan="3">Diskon (%)</th>
                <th>{{ $penjualan->diskon }}%</th>
            </tr>
            <tr>
                <th colspan="3">Total Harga</th>
                <th>{{ number_format($penjualan->total_harga, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

  <script>
    function printStruk() {
        let printContents = document.getElementById('struk').innerHTML;
        let originalContens = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
        window.location.reload();
    }
  </script>
</div>
@endsection
