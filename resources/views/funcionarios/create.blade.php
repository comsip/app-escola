@extends('layouts.app')

@section('title', 'Novo Funcionario')

@section('content')
    <div class="card p-4">

        <h4 class="mb-3">Cadastrar Novo Funcionario</h4>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Ops!</strong> Verifique os erros abaixo:

                <ul>
                    @foreach ($errors->all() as $erro)
                        <li>{{ $erro }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('funcionarios.store') }}" method="POST">

            @csrf

            <div class="mb-3">
                <label for="nome" class="form-label">
                    Nome completo
                </label>

                <input type="text" name="nome" id="nome" value="{{ old('nome') }}"
                    class="form-control @error('nome') is-invalid @enderror" required>

                @error('nome')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">
                    E-mail
                </label>

                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror" required>

                @error('email')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="telefone" class="form-label">
                    Telefone
                </label>

                <input type="text" name="telefone" id="telefone" value="{{ old('telefone') }}"
                    class="form-control @error('telefone') is-invalid @enderror" required>

                @error('telefone')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="data_nascimento" class="form-label">
                    Data de Nascimento
                </label>

                <input type="date" name="data_nascimento" id="data_nascimento" value="{{ old('data_nascimento') }}"
                    class="form-control @error('data_nascimento') is-invalid @enderror" required>

                @error('data_nascimento')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">
                Salvar
            </button>

            <a href="{{ route('funcionarios.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

        </form>
    </div>
@endsection
