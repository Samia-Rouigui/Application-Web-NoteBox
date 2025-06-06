@extends('layouts.app')

@section('title', 'NoteBox - Détails de la tâche')

@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de la tâche</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
           
            color: #333;
            display: flex;
            flex-direction: column;
            padding: 0;
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
           
            padding: 5px 15px;
            height: 100px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        header img {
            height: 120px;
            width: auto;
        }

        header button {
            background-color: #867a73;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.2s;
        }

        header button:hover {
            background-color: #735240;
        }

        .container {
            flex: 1;
            padding: 30px 20px;
        }

        h1 {
            text-align: center;
            font-size: 28px;
            margin-bottom: 30px;
            font-weight: 600;
            color: #735240;
        }

        .task-name-input {
            display: flex;
            justify-content: center;
            margin-bottom: 30px;
        }

        input[type="text"] {
            width: 100%;
            max-width: 400px;
            padding: 12px 15px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 16px;
            transition: 0.3s;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 6px #007bff33;
        }

        .task-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-top: 1px solid #ccc;
            padding: 15px 10px;
            background-color: #fff;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .task-option:hover {
            background-color: #f0f0f0;
        }

        .task-option:last-child {
            border-bottom: 1px solid #ccc;
        }

        .icon-label {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .icon {
            font-size: 20px;
        }

        .label {
            font-weight: 500;
        }

        .value {
            color: #007bff;
            font-weight: 500;
        }

        .value::after {
            content: " >";
            color: #999;
        }

        .save-button {
            display: flex;
            justify-content: center;
            margin-top: 30px;
        }

        .save-button button {
            padding: 12px 30px;
            background-color: #867a73;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            cursor: pointer;
            font-weight: bold;
        }

        .save-button button:hover {
            background-color: #735240;
        }

        .success-message {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #c3e6cb;
            text-align: center;
        }

        .error-message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 15px;
            border: 1px solid #f5c6cb;
            text-align: center;
        }

    /* Ajouter après les autres styles */
    .cancel-button {
        display: flex;
        justify-content: center;
        margin-top: 30px;
        
    }
    
    .btn-cancel {
        padding: 12px 46px;
        background-color: #867a73;
        color:rgb(255, 255, 255);
        border: 1px solid #dee2e6;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        text-decoration: none;
        font-weight: bold;
    }
    
    .btn-cancel:hover {
        Background-color: #735240;
        color: #495057;
    }
    
    .mt-3 {
        margin-top: 1rem;
    }

    .task-info {
        background-color: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
        margin-bottom: 20px;
        text-align: center;
    }

    .task-info h2 {
        color: #735240;
        margin-bottom: 10px;
    }

    .task-info .task-meta {
        color: #6c757d;
        font-size: 14px;
    }
</style>
</head>
<body>
<header>
    <a class="navbar-brand" href="{{ route('index') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</header>

<div class="container">
    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="error-message">
            {{ session('error') }}
        </div>
    @endif

    <div class="task-info">
        <h2>{{ $task->icon }} {{ $task->title }}</h2>
        <div class="task-meta">
            @if($task->due_date)
                Échéance: {{ $task->due_date->format('d/m/Y') }}
            @endif
            @if($task->due_time)
                à {{ $task->due_time }}
            @endif
        </div>
    </div>

    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="task-name-input">
            <input type="text" name="title" value="{{ $task->title ?? 'Nouvelle tâche' }}" placeholder="Nom de la tâche">
        </div>

        <div class="task-option" onclick="window.location.href='{{ route('page1', ['id' => $task->id]) }}'">
            <div class="icon-label">
                <div class="icon">📅</div>
                <div class="label">Jusqu'à</div>
            </div>
            <div class="value">{{ $task->due_date ? $task->due_date->format('d/m/Y') : 'Aujourd\'hui' }}</div>
        </div>

        <div class="task-option" onclick="window.location.href='{{ route('page2', ['id' => $task->id]) }}'">
            <div class="icon-label">
                <div class="icon">🔁</div>
                <div class="label">Répéter</div>
            </div>
            <div class="value">{{ $task->repeat_type ? ucfirst($task->repeat_type) : 'Pas de répétition' }}</div>
        </div>

        <div class="task-option" onclick="window.location.href='{{ route('page3', ['id' => $task->id]) }}'">
            <div class="icon-label">
                <div class="icon">⏰</div>
                <div class="label">Temps</div>
            </div>
            <div class="value">{{ $task->due_time ?? '09:00' }}</div>
        </div>

        <div class="task-option" onclick="window.location.href='{{ route('page4', ['id' => $task->id]) }}'">
            <div class="icon-label">
                <div class="icon">🔔</div>
                <div class="label">Rappel</div>
            </div>
            <div class="value">{{ $task->reminder_type ? ucfirst($task->reminder_type) : 'Aucun rappel' }}</div>
        </div>

        <div class="save-button">
            <button type="submit">Sauvegarder</button>
        </div>

        <div class="cancel-button mt-3">
            <a href="{{ route('index') }}" class="btn-cancel">Retour à la liste</a>
        </div>
    </form>
</div>
</body>
</html>
@endsection
