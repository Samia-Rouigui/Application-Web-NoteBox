@extends('layouts.app')

@section('title', 'NoteBox - Temps')

@section('content')
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    body {
      background-color: #f5f5f5;
      color: #000;
      font-size: 16px;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }

    .container {
      width: 100%;
      max-width: 600px;
      background-color: #fff;
      border-radius: 20px;
      overflow: hidden;
      box-shadow: 4px 4px 12px rgba(0,0,0,0.1);
      
    }

    .header {
      display: flex;
      align-items: center;
      justify-content: center;
      position: relative;
      padding: 20px;
      border-bottom: 1px solid #f0f0f0;
    }

    .title {
      font-size: 20px;
      font-weight: 600;
    }

    .close-btn {
      position: absolute;
      left: 20px;
      font-size: 24px;
      background: none;
      border: none;
      cursor: pointer;
    }

    .option {
      padding: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid #f0f0f0;
    }

   

    .option-text {
      font-size: 18px;
      font-weight: 500;
    }

    .time {
      color: #999;
      font-size: 18px;
    }

    .radio-custom {
      width: 30px;
      height: 30px;
      border: 2px solid #000;
      border-radius: 50%;
      display: inline-block;
      position: relative;
    }

    .selected .radio-custom::after {
      content: "";
      width: 16px;
      height: 16px;
      background-color: #000;
      border-radius: 50%;
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
    }
    
    .button-container {
      padding: 20px;
      display: flex;
      justify-content: center;
    }
    
    .confirm-btn {
      background-color: #867a73;
      color: white;
      border: none;
      border-radius: 10px;
      padding: 15px 30px;
      font-size: 18px;
      font-weight: 500;
      cursor: pointer;
      width: 100%;
      transition: background-color 0.2s;
    }
     
        body {
            background-color: #f5f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
           
            padding: 10px 20px;
            width: 100%;
            position: absolute;
            top: 0;
            left: 0;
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
    
    .confirm-btn:hover {
      background-color: #867a73;
    }
  </style>

     <header>
        <a class="navbar-brand" href="{{ route('details', $task->id ?? 1) }}">
            <img src="{{ asset('images/logo.png') }}" alt="Logo">
        </a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </header>
  <div class="container">
    <div class="header">
      <h1 class="title">Paramètre de rappel</h1>
    </div>
    
    <div class="option selected" id="option-none">
      <span class="option-text">Pas d'alerte</span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="option" id="option-morning">
      <span class="option-text">Rappel du matin <span class="time">(9:00)</span></span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="option" id="option-noon">
      <span class="option-text">Rappel de midi <span class="time">(12:00)</span></span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="option" id="option-afternoon">
      <span class="option-text">Rappel de l'après-midi <span class="time">(16:00)</span></span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="option" id="option-evening">
      <span class="option-text">Rappel du soir <span class="time">(19:00)</span></span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="option" id="option-custom" onclick="goToPage3()">
      <span class="option-text">Personnalisé</span>
      <span class="radio-custom"></span>
    </div>
    
    <div class="button-container">
      <button class="confirm-btn">Valider</button>
    </div>
  </div>

  <script>
    // Get all option elements
    const options = document.querySelectorAll('.option');
    let selectedOption = "option-none";
    
    // Add click event listener to each option
    options.forEach(option => {
      option.addEventListener('click', () => {
        // Remove selected class from all options
        options.forEach(item => {
          item.classList.remove('selected');
        });
        
        // Add selected class to clicked option
        option.classList.add('selected');
        selectedOption = option.id;
      });
    });
    
    // Confirm button functionality
    const confirmBtn = document.querySelector('.confirm-btn');
    confirmBtn.addEventListener('click', () => {
      // Get the selected reminder type based on the option id
      let reminderType = "";
      let reminderTime = "";
      
      switch(selectedOption) {
        case "option-none":
          reminderType = "none";
          break;
        case "option-morning":
          reminderType = "morning";
          reminderTime = "09:00";
          break;
        case "option-noon":
          reminderType = "noon";
          reminderTime = "12:00";
          break;
        case "option-afternoon":
          reminderType = "afternoon";
          reminderTime = "16:00";
          break;
        case "option-evening":
          reminderType = "evening";
          reminderTime = "19:00";
          break;
        case "option-custom":
          reminderType = "custom";
          break;
      }
      
      // Créer un formulaire pour soumettre les données
      const form = document.createElement('form');
      form.method = 'POST';
      form.action = '{{ route("tasks.update", $task->id ?? 1) }}';
      
      const csrfToken = document.createElement('input');
      csrfToken.type = 'hidden';
      csrfToken.name = '_token';
      csrfToken.value = '{{ csrf_token() }}';
      
      const methodField = document.createElement('input');
      methodField.type = 'hidden';
      methodField.name = '_method';
      methodField.value = 'PUT';
      
      const reminderTypeField = document.createElement('input');
      reminderTypeField.type = 'hidden';
      reminderTypeField.name = 'reminder_type';
      reminderTypeField.value = reminderType;
      
      const reminderTimeField = document.createElement('input');
      reminderTimeField.type = 'hidden';
      reminderTimeField.name = 'reminder_time';
      reminderTimeField.value = reminderTime;
      
      form.appendChild(csrfToken);
      form.appendChild(methodField);
      form.appendChild(reminderTypeField);
      form.appendChild(reminderTimeField);
      document.body.appendChild(form);
      form.submit();
    });
    
    function goToPage3() {
      window.location.href = "{{ route('page3', ['id' => $task->id ?? 1]) }}";
    }
</script>


@endsection