@extends('layouts.app')

@section('title', 'Detalhes do Funcionario')

@section('content')
    <div class="card p-4">

        <h4 class="mb-3">Detalhes do Funcionario</h4>

        <div class="mb-3">
            <label class="form-label fw-bold">Nome:</label>
            <p>{{ $funcionario->nome }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Email:</label>
            <p>{{ $funcionario->email }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Telefone:</label>
            <p>{{ $funcionario->telefone }}</p>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Data de Nascimento:</label>

            <p>
                {{ \Carbon\Carbon::parse($funcionario->data_nascimento)->format('d/m/Y') }}
            </p>
        </div>

        <a href="{{ route('funcionarios.index') }}" class="btn btn-secondary">
            Voltar
        </a>

        <a href="{{ route('funcionarios.edit', $funcionario->id) }}" class="btn btn-primary">
            Editar
        </a>

    </div>
@endsection
