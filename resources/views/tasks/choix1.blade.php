@extends('layouts.app')

@section('title', 'NoteBox - Ajouter une tâche')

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
      border-radius: 0;
      box-shadow: none;
    }

    h1 {
      font-size: 28px;
      text-align: center;
      margin-bottom: 15px;
      color: #1976d2;
    }

    .add-task-bar {
      background-color: #e3f2fd;
      border-radius: 10px;
      padding: 20px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
    }

    .add-task-bar input {
      width: 80%;
      padding: 10px;
      border: 1px solid #ccc;
      border-radius: 8px;
      font-size: 16px;
      margin-bottom: 10px;
    }

    .add-task-bar button {
      padding: 10px 20px;
      border: none;
      background-color: #867a73;
      color: white;
      border-radius: 8px;
      cursor: pointer;
      font-size: 16px;
    }

    .add-task-bar button:hover {
      background-color: #735240;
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
      cursor: pointer;
      transition: transform 0.2s;
    }

    .task-item:hover {
      transform: scale(1.02);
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

    .task-text {
      margin-left: 15px;
      padding: 10px 14px;
      border-radius: 8px;
      flex-grow: 1;
      font-size: 16px;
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
    header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      background-color: #ffffff;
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
  </style>

<header>
    <a class="navbar-brand" href="{{ route('index') }}">
      <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </a>
    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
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

    <div class="container">
    <div class="add-task-bar">
      <form action="{{ route('tasks.store') }}" method="POST">
        @csrf
        <input type="text" id="newTask" name="title" placeholder="Ajouter une nouvelle tâche..." required />
        <button type="submit">Ajouter</button>
      </form>
    </div>
   

    <div class="task-list" id="taskList">
      <div class="task-item" onclick="ajouterTache('Répondre aux emails')"><div class="task-icon purple">📧</div><div class="task-text purple">Répondre aux emails</div></div>
      <div class="task-item" onclick="ajouterTache('Gérer mon budget')"><div class="task-icon yellow">💰</div><div class="task-text yellow">Gérer mon budget</div></div>
      <div class="task-item" onclick="ajouterTache('Se couper les ongles')"><div class="task-icon blue">✂️</div><div class="task-text blue">Se couper les ongles</div></div>
      <div class="task-item" onclick="ajouterTache('Prendre le petit-déjeuner')"><div class="task-icon pink">☕</div><div class="task-text pink">Prendre le petit-déjeuner</div></div>
      <div class="task-item" onclick="ajouterTache('Boire de l\'eau')"><div class="task-icon blue">💧</div><div class="task-text blue">Boire de l'eau</div></div>
      <div class="task-item" onclick="ajouterTache('Suivi humeur')"><div class="task-icon green">😊</div><div class="task-text green">Suivi humeur</div></div>
      <div class="task-item" onclick="ajouterTache('Réflexion')"><div class="task-icon purple">🧠</div><div class="task-text purple">Réflexion</div></div>
      <div class="task-item" onclick="ajouterTache('Faire le lit')"><div class="task-icon orange">🛌</div><div class="task-text orange">Faire le lit</div></div>
      <div class="task-item" onclick="ajouterTache('Prendre des médicaments')"><div class="task-icon green">💊</div><div class="task-text green">Prendre des médicaments</div></div>
      <div class="task-item" onclick="ajouterTache('Professionnels')"><div class="task-icon orange">💼</div><div class="task-text orange">Professionnels</div></div>
      <div class="task-item" onclick="ajouterTache('Prendre une douche')"><div class="task-icon purple">🚿</div><div class="task-text purple">Prendre une douche</div></div>
      <div class="task-item" onclick="ajouterTache('Soin de la peau')"><div class="task-icon blue">🧴</div><div class="task-text blue">Soin de la peau</div></div>
      <div class="task-item" onclick="ajouterTache('Faire une pause')"><div class="task-icon pink">⏸️</div><div class="task-text pink">Faire une pause</div></div>
      <div class="task-item" onclick="ajouterTache('Préparer le dîner')"><div class="task-icon yellow">🍽️</div><div class="task-text yellow">Préparer le dîner</div></div>
      <div class="task-item" onclick="ajouterTache('Préparer un repas sain')"><div class="task-icon gray">🥗</div><div class="task-text gray">Préparer un repas sain</div></div>
      <div class="task-item" onclick="ajouterTache('Noter ses pensées')"><div class="task-icon pink">📝</div><div class="task-text pink">Noter ses pensées</div></div>
    </div>
  </div>

  <script>
    function ajouterTache(titre) {
      // Créer un formulaire pour soumettre la tâche
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '{{ route('tasks.store') }}';
      
      const csrfToken = document.createElement('input');
      csrfToken.type = 'hidden';
      csrfToken.name = '_token';
      csrfToken.value = '{{ csrf_token() }}';
      
      const titleField = document.createElement('input');
      titleField.type = 'hidden';
      titleField.name = 'title';
      titleField.value = titre;
      
      form.appendChild(csrfToken);
      form.appendChild(titleField);
      document.body.appendChild(form);
      form.submit();
    }
  </script>
@endsection
