@extends('layouts.app')

@section('title', 'NoteBox - Mes Tâches')

@section('content')

  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    html, body {
      height: 100%;
      width: 100%;
   
    }

    body {
      display: flex;
      flex-direction: column;
      padding: 0;
    }

    .container {
      flex: 1;
      display: flex;
      flex-direction: column;
      padding: 20px;
      width: 100%;
      height: 100vh;
      background-color: #fff;
    }

    h1 {
      font-size: 28px;
      text-align: center;
      margin-bottom: 15px;
      color: #735240;
    }

    .task-list {
      flex-grow: 1;
      overflow-y: auto;
      display: flex;
      flex-direction: column;
      gap: 15px;
    }

    .task-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px;
      border-radius: 8px;
      cursor: pointer;
      transition: transform 0.2s;
    }

    .task-item:hover {
      transform: scale(1.02);
    }

    .task-content {
      display: flex;
      align-items: center;
      flex-grow: 1;
    }

    .task-icon {
      width: 36px;
      height: 36px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }

    .task-icon.empty {
      display: none;
    }

    .task-text {
      margin-left: 15px;
      flex-grow: 1;
      font-size: 16px;
    }

    .task-text.no-icon {
      margin-left: 0;
    }

    .task-actions {
      display: flex;
      gap: 10px;
      z-index: 10;
    }

    .task-actions i {
      font-size: 18px;
      cursor: pointer;
      background-color: rgba(255, 255, 255, 0.8);
      padding: 8px;
      border-radius: 50%;
      transition: background-color 0.2s;
    }

    .task-actions i:hover {
      background-color: rgba(255, 255, 255, 1);
      transform: scale(1.1);
    }

    .blue    { background-color: #e3f2fd; }
    .green   { background-color: #e8f5e9; }
    .purple  { background-color: #f3e5f5; }
    .orange  { background-color: #fff3e0; }
    .yellow  { background-color: #fffde7; }
    .pink    { background-color: #fce4ec; }
    .gray    { background-color: #f5f5f5; }

    .task-list::-webkit-scrollbar {
      width: 6px;
    }

    .task-list::-webkit-scrollbar-thumb {
      background-color: #ccc;
      border-radius: 10px;
    }

    .add-button {
      margin-bottom: 20px;
      text-align: center;
    }

    .add-button button {
      padding: 10px 20px;
      background-color: #867a73;
      color: white;
      border: none;
      border-radius: 8px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.2s;
    }

    .add-button button:hover {
      background-color: #735240;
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
    
    .success-message {
      background-color: #d4edda;
      color: #155724;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      border: 1px solid #c3e6cb;
    }

    .error-message {
      background-color: #f8d7da;
      color: #721c24;
      padding: 10px;
      border-radius: 5px;
      margin-bottom: 15px;
      border: 1px solid #f5c6cb;
    }

    /* Ajouter après les autres styles */
    .text-center {
        text-align: center;
    }
    
    .p-4 {
        padding: 1.5rem;
    }
    
    .ms-2 {
        margin-left: 0.5rem;
    }
    
    .text-muted {
        color: #6c757d;
        font-size: 14px;
    }

    .no-tasks {
        text-align: center;
        padding: 40px 20px;
        color: #6c757d;
        font-size: 18px;
    }

    .no-tasks i {
        font-size: 48px;
        margin-bottom: 20px;
        display: block;
    }
  </style>


<header>
    <a class="navbar-brand" href="{{ route('home') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </a>
    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
  </header>
  <div class="container">
    <h1>Mes Tâches:</h1>
    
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

    <div class="add-button">
      <a href="{{ route('choix1') }}">
        <button>Ajouter une tâche</button>
      </a>
    </div>

    <div class="task-list" id="taskList">
        @if($tasks->count() > 0)
            @foreach($tasks as $task)
                <div class="task-item" style="background-color: {{ $task->color }}">
                    <div class="task-content" onclick="ouvrirDetails({{ $task->id }})">
                        @if($task->icon && $task->icon !== '')
                            <div class="task-icon" style="background-color: {{ $task->color }}">{{ $task->icon }}</div>
                            <div class="task-text">
                        @else
                            <div class="task-text no-icon">
                        @endif
                            {{ $task->title }}
                            @if($task->due_date)
                                <small class="ms-2 text-muted">{{ \Carbon\Carbon::parse($task->due_date)->format('d/m/Y') }}</small>
                            @endif
                            @if($task->due_time)
                                <small class="ms-2 text-muted">{{ $task->due_time }}</small>
                            @endif
                        </div>
                    </div>
                    <div class="task-actions">
                        <i class="edit-icon" onclick="editTask({{ $task->id }})" title="Modifier la tâche">✏️</i>
                        <i class="delete-icon" onclick="deleteTask({{ $task->id }})" title="Supprimer la tâche">🗑️</i>
                    </div>
                </div>
            @endforeach
        @else
            <div class="no-tasks">
                <i>📝</i>
                <p>Aucune tâche pour le moment.</p>
                <p>Cliquez sur "Ajouter une tâche" pour commencer !</p>
            </div>
        @endif
    </div>
  </div>

  <script>
    function editTask(taskId) {
        // Rediriger vers la page de détails pour modifier la tâche
        window.location.href = `/tasks/${taskId}`;
    }

    function deleteTask(taskId) {
        if (confirm('Êtes-vous sûr de vouloir supprimer cette tâche ?')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = `/tasks/${taskId}`;
            
            const csrfToken = document.createElement('input');
            csrfToken.type = 'hidden';
            csrfToken.name = '_token';
            csrfToken.value = '{{ csrf_token() }}';
            
            const methodField = document.createElement('input');
            methodField.type = 'hidden';
            methodField.name = '_method';
            methodField.value = 'DELETE';
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            document.body.appendChild(form);
            form.submit();
        }
    }

    function ouvrirDetails(taskId) {
        window.location.href = `/tasks/${taskId}`;
    }

    // Empêcher la propagation des clics sur les boutons d'action
    document.addEventListener('DOMContentLoaded', function() {
        const actionButtons = document.querySelectorAll('.task-actions i');
        actionButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
            });
        });
    });
  </script>

@endsection
