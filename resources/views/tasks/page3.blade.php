@extends('layouts.app')

@section('title', 'NoteBox - Temps')

@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sélecteur d'heure dynamique</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }

        body {
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
           
        }

        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px 20px;
            width: 100%;
            position: fixed;
            top: 0;
            left: 0;
            
            z-index: 1000;
            
        }

        header .navbar-brand img {
            height: 120px;
            width: auto;
        }

        header button {
            padding: 8px 15px;
            background-color: #867a73;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
        }

        header button:hover {
            background-color: #735240;
        }

        .container {
            width: 100%;
            max-width: 700px;
            background-color: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            margin: 150px 20px 20px 20px;
        }

        .header {
            display: flex;
            align-items: center;
            padding: 20px;
           
        }

        .clock-icon {
            background-color: black;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 20px;
        }

        .header-text {
            flex-grow: 1;
        }

        .header-title {
            font-size: 24px;
            font-weight: 600;
            color: #333;
        }

        .header-subtitle {
            font-size: 18px;
            color: #999;
            margin-top: 5px;
        }

        .time-picker {
            padding: 20px;
        }

        .time-selector-container {
            height: 220px;
            position: relative;
            overflow: hidden;
            margin-bottom: 10px;
            border-radius: 10px;
            background-color: #f8f9fa;
        }

        .time-selector {
            height: 100%;
            position: relative;
            display: flex;
        }

        .column {
            flex: 1;
            position: relative;
            overflow-y: scroll;
            -ms-overflow-style: none;
            scrollbar-width: none;
            scroll-snap-type: y mandatory;
            height: 100%;
        }

        .column::-webkit-scrollbar {
            display: none;
        }

        .time-option {
            height: 44px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            color: #aaa;
            transition: all 0.2s ease;
            scroll-snap-align: center;
        }

        .time-option.near {
            color: #666;
            font-size: 24px;
        }

        .time-option.selected {
            color: #000;
            font-size: 26px;
            font-weight: 500;
        }

        .selection-indicator {
            position: absolute;
            left: 0;
            right: 0;
            top: 50%;
            transform: translateY(-50%);
            height: 44px;
            background-color: rgba(134, 122, 115, 0.1);
            border-radius: 10px;
            z-index: 1;
            pointer-events: none;
        }

        .selected-time-display {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
            font-weight: 500;
            color: #333;
        }

        .button {
            padding: 12px 30px;
            background-color: #867a73;
            color: white;
            border: none;
            border-radius: 25px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s ease;
            width: 100%;
            margin-top: 20px;
        }

        .button:hover {
            background-color: #735240;
        }

        .button:disabled {
            background-color: #ccc;
            cursor: not-allowed;
        }
    </style>
</head>
<body>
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
            <div class="clock-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 6V12L16 14" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="12" r="9" stroke="white" stroke-width="2"/>
                </svg>
            </div>
            <div class="header-text">
                <div class="header-title">Heure spécifiée</div>
                <div class="header-subtitle">Définissez une heure pour le faire</div>
            </div>
        </div>

        <div class="time-picker">
            <div class="time-selector-container">
                <div class="selection-indicator"></div>
                <div class="time-selector">
                    <div class="column" id="hours"></div>
                    <div class="column" id="minutes"></div>
                </div>
            </div>
            <div class="selected-time-display" id="time-display">
                Heure sélectionnée: {{ $task->due_time ?? '09:00' }}
            </div>
            <button class="button" onclick="saveTime()" id="confirmButton">Confirmer</button>
        </div>
    </div>

    <script>
        let selectedHour = '{{ $task->due_time ? substr($task->due_time, 0, 2) : "09" }}';
        let selectedMinute = '{{ $task->due_time ? substr($task->due_time, 3, 2) : "00" }}';
        
        document.addEventListener('DOMContentLoaded', function() {
            const hoursColumn = document.getElementById('hours');
            const minutesColumn = document.getElementById('minutes');
            const timeDisplay = document.getElementById('time-display');
            
            function generateTimeOptions() {
                // Generate hours (00-23)
                for (let i = 0; i < 2; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.innerHTML = '&nbsp;';
                    hoursColumn.appendChild(div);
                }
                
                for (let i = 0; i < 24; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.textContent = i.toString().padStart(2, '0');
                    div.dataset.value = i.toString().padStart(2, '0');
                    hoursColumn.appendChild(div);
                }
                
                for (let i = 0; i < 2; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.innerHTML = '&nbsp;';
                    hoursColumn.appendChild(div);
                }
                
                // Generate minutes (00-59)
                for (let i = 0; i < 2; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.innerHTML = '&nbsp;';
                    minutesColumn.appendChild(div);
                }
                
                for (let i = 0; i < 60; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.textContent = i.toString().padStart(2, '0');
                    div.dataset.value = i.toString().padStart(2, '0');
                    minutesColumn.appendChild(div);
                }
                
                for (let i = 0; i < 2; i++) {
                    const div = document.createElement('div');
                    div.className = 'time-option';
                    div.innerHTML = '&nbsp;';
                    minutesColumn.appendChild(div);
                }
            }
            
            function updateTimeDisplay() {
                timeDisplay.textContent = `Heure sélectionnée: ${selectedHour}:${selectedMinute}`;
            }
            
            function scrollToValue(column, value) {
                const options = column.querySelectorAll('.time-option[data-value]');
                for (let i = 0; i < options.length; i++) {
                    if (options[i].dataset.value === value) {
                        options[i].scrollIntoView({ block: 'center', behavior: 'smooth' });
                        break;
                    }
                }
            }
            
            function setupScrollEvents() {
                const columns = [
                    { element: hoursColumn, updateFunc: (val) => { selectedHour = val; } },
                    { element: minutesColumn, updateFunc: (val) => { selectedMinute = val; } }
                ];
                
                columns.forEach(({ element, updateFunc }) => {
                    element.addEventListener('scroll', function() {
                        clearTimeout(element.scrollTimeout);
                        element.scrollTimeout = setTimeout(() => {
                            const options = element.querySelectorAll('.time-option[data-value]');
                            const columnRect = element.getBoundingClientRect();
                            const columnCenter = columnRect.top + columnRect.height / 2;
                            
                            // Reset all options
                            options.forEach(opt => {
                                opt.className = 'time-option';
                            });
                            
                            let closestOption = null;
                            let minDistance = Infinity;
                            
                            options.forEach(option => {
                                const optRect = option.getBoundingClientRect();
                                const optCenter = optRect.top + optRect.height / 2;
                                const distance = Math.abs(optCenter - columnCenter);
                                
                                if (distance < 30) {
                                    option.classList.add('near');
                                }
                                
                                if (distance < minDistance) {
                                    minDistance = distance;
                                    closestOption = option;
                                }
                            });
                            
                            if (closestOption && closestOption.dataset.value) {
                                closestOption.classList.add('selected');
                                updateFunc(closestOption.dataset.value);
                                updateTimeDisplay();
                                
                                // Smooth scroll to center the selected option
                                setTimeout(() => {
                                    closestOption.scrollIntoView({ block: 'center', behavior: 'smooth' });
                                }, 50);
                            }
                        }, 100);
                    });
                });
            }
            
            // Initialize
            generateTimeOptions();
            
            // Set initial values after a short delay
            setTimeout(() => {
                scrollToValue(hoursColumn, selectedHour);
                scrollToValue(minutesColumn, selectedMinute);
                setupScrollEvents();
                updateTimeDisplay();
            }, 200);
        });
        
        function saveTime() {
            const confirmButton = document.getElementById('confirmButton');
            confirmButton.disabled = true;
            confirmButton.textContent = 'Sauvegarde...';
            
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
            
            const timeField = document.createElement('input');
            timeField.type = 'hidden';
            timeField.name = 'due_time';
            timeField.value = `${selectedHour}:${selectedMinute}`;
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            form.appendChild(timeField);
            document.body.appendChild(form);
            form.submit();
        }
    </script>
</body>
</html>
@endsection
