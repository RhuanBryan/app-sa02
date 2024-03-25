@extends('layouts.app')

@section('content')

<div class="card p-2">
    <div class="card-hearder">
        <div class="card-title">Inclusão de Disciplina</div>
    </div>

    <div class="card-body">

    </div>
</div>

<div class="container">

    <form class="card" action="{{route('store')}}" method="PUT">

        @crlf
        @method('PUT')

        <div class="card-header">
            <div class="card-title">
                Editando Disciplina
            </div>
        </div>

        <div class="card-body">
            <a href="{{ route() }}"></a>
            <div class="form-group">
                <label for="id" class="label-form">ID</label>
                <input type="number" name="id" id="id" class="form-control" value="p" readonly>
            </div>

            <div class="form-group">
                <label for="disciplina" class="label-form">DISCIPLINA</label>
                <input type="text" name="disciplina" id="disciplina" class="form-control" value="{{ $disciplina -> disciplina }}">
            </div>

        </div>

        <div class="card-footer">

            <div class="btn-group">
                <button type="submit" class="btn btn-primary"> Atualizar </button>
                <button type="reset" class="btn btn-danger"> Limpar </button>
            </div>

        </div>

    </form>
</div>

@endsection