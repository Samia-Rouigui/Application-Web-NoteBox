@extends('layouts.app')

@section('title', 'NoteBox - Répétition')

@section('content')
<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
    }
    
    body {
        background-color: #f5f5f5;
        min-height: 100vh;
        padding-top: 140px;
    }
    
    .repeat-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 10px 20px;
        width: 100%;
        position: fixed;
        top: 0;
        left: 0;
        
        z-index: 1000;
        box-shadow: none; /* Supprimé l'ombre */
        height: 140px;
    }

    .repeat-header img {
        height: 100px;
        width: auto;
    }

    .repeat-header button {
        background-color: #867a73;
        color: white;
        border: none;
        padding: 8px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.2s;
    }

    .repeat-header button:hover {
        background-color: #735240;
    }
    
    .repeat-container {
        display: flex;
        justify-content: center;
        align-items: flex-start;
        min-height: calc(100vh - 140px);
        
        margin: -100px 20px 20px 20px;
    }
    
    .repeat-modal {
        width: 100%;
        max-width: 700px;
        background-color: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    
    .repeat-modal-header {
        display: flex;
        align-items: center;
        padding: 16px 24px;
        position: relative;
        border-bottom: 1px solid #f0f0f0;
    }
    
    .repeat-modal-title {
        flex-grow: 1;
        text-align: center;
        font-size: 22px;
        font-weight: 600;
        margin: 0;
    }
    
    .repeat-option-list {
        list-style: none;
        margin: 0;
        padding: 0;
    }
    
    .repeat-option-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 20px 24px;
        border-bottom: 1px solid #f0f0f0;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .repeat-option-item:hover {
        background-color: #f9f9f9;
    }
    
    .repeat-option-item:last-child {
        border-bottom: none;
    }
    
    .repeat-option-label {
        font-size: 20px;
        font-weight: 500;
    }
    
    .repeat-option-sublabel {
        color: #999;
        margin-left: 8px;
        font-size: 16px;
    }
    
    .repeat-radio-circle {
        width: 24px;
        height: 24px;
        border-radius: 50%;
        border: 2px solid #ddd;
        display: flex;
        justify-content: center;
        align-items: center;
        transition: border-color 0.2s;
    }
    
    .repeat-radio-inner {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #000;
        display: none;
    }
    
    .repeat-option-item.selected .repeat-radio-circle {
        border-color: #000;
    }
    
    .repeat-option-item.selected .repeat-radio-inner {
        display: block;
    }
    
    .repeat-save-button {
        display: block;
        width: 100%;
        padding: 16px;
        background-color: #867a73;
        color: white;
        font-size: 18px;
        font-weight: bold;
        border: none;
        border-radius: 0;
        cursor: pointer;
        transition: background-color 0.2s;
    }
    
    .repeat-save-button:hover {
        background-color: #735240;
    }

    .repeat-save-button:disabled {
        background-color: #ccc;
        cursor: not-allowed;
    }

    .repeat-modal.loading {
        opacity: 0.6;
        pointer-events: none;
    }

    .repeat-alert {
        padding: 16px 24px;
        border-bottom: 1px solid #f0f0f0;
        margin: 0;
    }

    .repeat-alert-danger {
        background-color: #f8d7da;
        color: #721c24;
    }

    .repeat-alert-success {
        background-color: #d4edda;
        color: #155724;
    }
</style>

<header class="repeat-header">
    <a class="navbar-brand" href="{{ isset($task) && $task->id ? route('details', $task->id) : route('index') }}">
        <img src="{{ asset('images/logo.png') }}" alt="Logo">
    </a>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit">Déconnexion</button>
    </form>
</header>

<div class="repeat-container">
    <div class="repeat-modal" id="repeatModal">
        <div class="repeat-modal-header">
            <h2 class="repeat-modal-title">Paramètre de répétition</h2>
        </div>
        
        @if(session('error'))
            <div class="repeat-alert repeat-alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if(session('success'))
            <div class="repeat-alert repeat-alert-success">
                {{ session('success') }}
            </div>
        @endif

        <form id="repeatForm" method="POST" 
              action="{{ isset($task) && $task->id ? route('tasks.update', $task->id) : route('tasks.store') }}">
            @csrf
            @if(isset($task) && $task->id)
                @method('PUT')
            @else
                <input type="hidden" name="title" value="Nouvelle tâche">
            @endif
            
            <input type="hidden" name="repeat_type" id="repeatTypeInput" value="{{ isset($task) ? ($task->repeat_type ?? 'none') : 'none' }}">
            
            <ul class="repeat-option-list">
                <li class="repeat-option-item {{ (isset($task) && ($task->repeat_type ?? 'none') == 'none') || !isset($task) ? 'selected' : '' }}" 
                    data-value="none">
                    <div class="repeat-option-label">Pas de répétition</div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
                <li class="repeat-option-item {{ isset($task) && ($task->repeat_type ?? 'none') == 'daily' ? 'selected' : '' }}" 
                    data-value="daily">
                    <div class="repeat-option-label">Quotidiennement</div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
                <li class="repeat-option-item {{ isset($task) && ($task->repeat_type ?? 'none') == 'weekly' ? 'selected' : '' }}" 
                    data-value="weekly">
                    <div class="repeat-option-label">Hebdomadaire <span class="repeat-option-sublabel">(Vendredi)</span></div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
                <li class="repeat-option-item {{ isset($task) && ($task->repeat_type ?? 'none') == 'monthly' ? 'selected' : '' }}" 
                    data-value="monthly">
                    <div class="repeat-option-label">Mensuel <span class="repeat-option-sublabel">(Le 9)</span></div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
                <li class="repeat-option-item {{ isset($task) && ($task->repeat_type ?? 'none') == 'weekend' ? 'selected' : '' }}" 
                    data-value="weekend">
                    <div class="repeat-option-label">Week-end <span class="repeat-option-sublabel">(sam, dim)</span></div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
                <li class="repeat-option-item {{ isset($task) && ($task->repeat_type ?? 'none') == 'custom' ? 'selected' : '' }}" 
                    data-value="custom">
                    <div class="repeat-option-label">Personnalisé</div>
                    <div class="repeat-radio-circle">
                        <div class="repeat-radio-inner"></div>
                    </div>
                </li>
            </ul>
            <button type="submit" class="repeat-save-button" id="saveButton">Sauvegarder</button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const optionItems = document.querySelectorAll('.repeat-option-item');
    const repeatTypeInput = document.getElementById('repeatTypeInput');
    const form = document.getElementById('repeatForm');
    const saveButton = document.getElementById('saveButton');
    const modal = document.getElementById('repeatModal');
    
    // Gestion de la sélection des options
    optionItems.forEach(item => {
        item.addEventListener('click', function() {
            // Retirer la classe selected de tous les éléments
            optionItems.forEach(i => i.classList.remove('selected'));
            
            // Ajouter la classe selected à l'élément cliqué
            this.classList.add('selected');
            
            // Mettre à jour la valeur du champ caché
            const selectedValue = this.getAttribute('data-value');
            repeatTypeInput.value = selectedValue;
        });
    });
    
    // Gestion de la soumission du formulaire
    form.addEventListener('submit', function(e) {
        // Désactiver le bouton et afficher le loading
        saveButton.disabled = true;
        saveButton.textContent = 'Sauvegarde...';
        modal.classList.add('loading');
    });
});
</script>
@endsection
