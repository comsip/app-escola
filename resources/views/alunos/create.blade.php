@extends('layouts.app')

@section('title', 'Cadastrar Aluno')

@section('content')

    <h1>Cadastrar Aluno</h1>

    <form action="{{ route('alunos.store') }}" method="POST">

        @csrf

        <div class="form-group">
            <label>Nome</label>

            <input type="text" name="nome" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Data de Nascimento</label>

            <input type="date" name="data_nascimento" class="form-control">
        </div>

        <div class="form-group">
            <label>Email</label>

            <input type="email" name="email" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">
            Salvar
        </button>

        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">

            Voltar

        </a>

    </form>

@endsection
