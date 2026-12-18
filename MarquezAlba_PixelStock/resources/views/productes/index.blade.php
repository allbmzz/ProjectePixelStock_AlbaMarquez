@extends('layouts.app')

@section('content')
    <h1 class="h3">Productes</h1>

    <table class="table table-striped bg-white">
        <thead>
        <tr>
            <th>sku</th>
            <th>nom</th>
            <th>plataforma</th>
            <th>categoria</th>
            <th class="text-end">preu_venda</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($productes as $prod)
            <tr>
                <td>{{ $prod->sku }}</td>
                <td>{{ $prod->nom }}</td>
                <td>{{ $prod->plataforma->value }}</td>
                <td>{{ $prod->categoria->nom }}</td>
                <td class="text-end">{{ number_format($prod->preu_venda, 2, ',', '.') }} €</td>
            </tr>
        @empty
            <tr>
                <td colspan="4" class="text-muted">No hi ha cap producte.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
@endsection
