<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    </head>
    <body class="container mt-5" style="max-width: 800px">

        <h4>Balances</h4>
        <table class="table">
            <tr>
                <td>Cash:</td>
                <td>{{ $cash }}</td>
            </tr>
            <tr>
                <td>Portfolio:</td>
                <td>{{ $portfolioValue }}</td>
            </tr>
        </table>

        <h4>Positions</h4>
        <table class="table table-sm table-bordered">
            <thead>
            <tr>
                <th>Type</th>
                <th>Date</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Value</th>
            </tr>
            </thead>
            @foreach($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->type }}</td>
                    <td>{{ $transaction->date }}</td>
                    <td>{{ $transaction->price }}</td>
                    <td>{{ $transaction->quantity }}</td>
                    <td>{{ $transaction->value }}</td>
                </tr>
            @endforeach
        </table>
    </body>
</html>
