@extends('layouts.app')

@section('content')

<table class="table table-hover table-striped">
    <thead>
        <tr>
            <th>ID</th>
            <th>Disciplina</th>
            <th>Criado em</th>
            <th>Atualizado em</th>
            <th>Açoes</th>
        </tr>
    </thead>
    <tbody>
        @foreach($disciplinas as $disciplina)
        <tr>
            <td>{{ $disciplina -> id}}</td>
            <td>{{ $disciplina -> disciplina}}</td>
            <td>{{ $disciplina -> created_at}}</td>
            <td>{{ $disciplina -> updated_at}}</td>
            <td>
                <a href="{{ route('editar', [ {{-- 'disciplina' => App\Models\Disciplina::find($disciplina -> id) --}} 'id' => $disciplina -> id])}}" class="btn btn-info btn-sm">Editar</a>
                <a href="" class="btn btn-danger btn-sm">Excluir</a>
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <th colspan="5">
                #Número de registro: {{ App\Models\Disciplina::count();}}
            </th>
        </tr>
    </tfoot>
</table>

@foreach($disciplinas as $disciplina)

{{-- <li>{{ $disciplina -> disciplina }}</li> --}}

@endforeach

@endsection