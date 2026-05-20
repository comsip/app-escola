@extends('layouts.app')

@section('title', 'Editar Aluno')

@section('content')

    <h1>Editar Aluno</h1>

    <form action="{{ route('alunos.update', $aluno->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="form-group">

            <label>Nome</label>

            <input type="text" name="nome" class="form-control" value="{{ $aluno->nome }}" required>

        </div>

        <div class="form-group">

            <label>Data de Nascimento</label>

            <input type="date" name="data_nascimento" class="form-control" value="{{ $aluno->data_nascimento }}">

        </div>

        <div class="form-group">

            <label>Email</label>

            <input type="email" name="email" class="form-control" value="{{ $aluno->email }}">

        </div>

        <button type="submit" class="btn btn-primary">
            Atualizar
        </button>

        <a href="{{ route('alunos.index') }}" class="btn btn-secondary">

            Voltar

        </a>

    </form>

@endsection
