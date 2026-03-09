@extends('layout')
@section('body')
    <div class="container p-3">
      @if (session('success'))
          <div class="alert alert-success">
              {{ session('success') }}
          </div>
      @endif
    <form method="POST">
      @csrf
      <label>nome:</label>
      <input type="text" class="form-control" name="nome">
      <input type="text" class="form-control" name="sobrenome">
      <input type="submit" value="enviar">
    </form>
    </div>
@endsection