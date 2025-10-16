@extends('layout')

@section('content')
<h1>Stock Logs</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Product Name</th>

        <th>Quantity</th>
    </tr>
    @foreach($stockLogs as $log)
    <tr>
        <td>{{ $log->id }}</td>
        <td>{{ $log->product->name }}</td>

        <td>{{ $log->quantity }}</td>
    </tr>
    @endforeach
</table>
@endsection
