@extends('layouts.app')

@section('title', 'Lista de Funcionarios')

@section('content')
    <div class="card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="mb-0">Lista de Funcionarios</h4>

            <a href="{{ route('funcionarios.create') }}" class="btn btn-success">
                + Novo Funcionario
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
                @forelse($funcionarios as $funcionario)
                    <tr>
                        <td>{{ $funcionario->nome }}</td>
                        <td>{{ $funcionario->email }}</td>
                        <td>{{ $funcionario->telefone }}</td>

                        <td>
                            {{ \Carbon\Carbon::parse($funcionario->data_nascimento)->format('d/m/Y') }}
                        </td>

                        <td>
                            <a href="{{ route('funcionarios.show', $funcionario->id) }}" class="btn btn-info btn-sm">
                                Ver
                            </a>

                            <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('funcionarios.destroy', $funcionario->id) }}" method="POST"
                                class="d-inline"
                                onsubmit="return confirm('Tem certeza que deseja excluir este funcionario?');">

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
                            Nenhum funcionario cadastrado.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
