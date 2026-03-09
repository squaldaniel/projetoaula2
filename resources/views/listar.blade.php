@extends('layout')
@section('body')

<div class="container p-3">
    <table class="table table-striped border">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">Nome</th>
                <th scope="col">Sobrenome</th>
            </tr>
        </thead>
  <tbody>
    @foreach ($usuarios as $usuario)
        <tr class="table-active">
            <td><a href="/edit/{{ $usuario['id'] }}" >{{ $usuario['id'] }}</a></td>
            <td>{{ $usuario['nome'] }}</td>
            <td>{{ $usuario['sobrenome'] }}</td>
        </tr>
    @endforeach
  </tbody>
</table>
</div>
@endsection