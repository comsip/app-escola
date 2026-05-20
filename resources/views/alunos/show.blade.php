@extends('layouts.app')

@section('title', 'Detalhes do Aluno')

@section('content')

    <h1>Detalhes do Aluno</h1>

    <div class="card">

        <div class="card-body">

            <p>
                <strong>ID:</strong>
                {{ $aluno->id }}
            </p>

            <p>
                <strong>Nome:</strong>
                {{ $aluno->nome }}
            </p>

            <p>
                <strong>Data de Nascimento:</strong>
                {{ $aluno->data_nascimento }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $aluno->email }}
            </p>

        </div>

    </div>

    <a href="{{ route('alunos.index') }}" class="btn btn-secondary mt-3">

        Voltar

    </a>

@endsection
