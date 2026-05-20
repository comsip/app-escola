@extends('layouts.app')

@section('title', 'Listagem Alunos')

@section('content')

    <div class="d-flex justify-content-between align-items-center">
        <h1>Alunos</h1>

        <a href="{{ route('alunos.create') }}" class="btn btn-primary">
            Adicionar aluno
        </a>
    </div>

    <table class="table mt-3">

        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Data de Nascimento</th>
                <th>Email</th>
                <th>Ações</th>
            </tr>
        </thead>

        <tbody>

            @foreach ($alunos as $aluno)
                <tr>

                    <td>{{ $aluno->id }}</td>

                    <td>{{ $aluno->nome }}</td>

                    <td>{{ $aluno->data_nascimento }}</td>

                    <td>{{ $aluno->email }}</td>

                    <td>

                        <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-warning btn-sm">

                            Editar

                        </a>

                        <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" style="display:inline-block">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-danger btn-sm"
                                onclick="return confirm('Tem certeza que deseja excluir?')">

                                Excluir

                            </button>

                        </form>

                    </td>

                </tr>
            @endforeach

        </tbody>

    </table>

@endsection
