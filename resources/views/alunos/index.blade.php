@extends('layouts.app')

@section('title', 'Lista de Alunos')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Lista de Alunos</h4>

            <a href="{{ route('alunos.create') }}" class="btn btn-success">
                + Novo Aluno
            </a>
        </div>

        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>Nome</th>
                    <th>Email</th>
                    <th>Telefone</th>
                    <th>Data de Nascimento</th>
                    <th>Ações</th>
                </tr>
            </thead>

            <tbody>
                @forelse($alunos as $aluno)
                    <tr>
                        <td>{{ $aluno->nome }}</td>
                        <td>{{ $aluno->email }}</td>
                        <td>{{ $aluno->telefone }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') }}
                        </td>

                        <td>
                            <a href="{{ route('alunos.show', $aluno->id) }}" class="btn btn-info btn-sm">
                                Ver
                            </a>

                            <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('alunos.destroy', $aluno->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Tem certeza que deseja excluir este aluno?');">

                                @csrf
                                @method('DELETE')

                                <button class="btn btn-danger btn-sm">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">
                            Nenhum aluno cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
