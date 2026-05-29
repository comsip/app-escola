@extends('layouts.app')

@section('title', 'Detalhes do Aluno')

@section('content')
    <div class="card p-4">

        <h4 class="mb-3">Detalhes do Aluno</h4>

        <div class="mb-3">
            <label class="form-label fw-bold">Nome:</label>
            <p>{{ $aluno->nome }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email:</label>
            <p>{{ $aluno->email }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Telefone:</label>
            <p>{{ $aluno->telefone }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Data de Nascimento:</label>

            <p>
                {{ \Carbon\Carbon::parse($aluno->data_nascimento)->format('d/m/Y') }}
            </p>
        </div>

        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">
            Voltar
        </a>

        <a href="{{ route('alunos.edit', $aluno->id) }}" class="btn btn-primary">
            Editar
        </a>

    </div>
@endsection
