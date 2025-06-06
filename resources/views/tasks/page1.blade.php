@extends('layouts.app')

@section('title', 'NoteBox - Calendrier')

@section('content')
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendrier Floral</title>
    <style>
        header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100px;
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
        
        body {
            display: flex;
            flex-direction: column;
            padding: 0;
        }
            
        .main-content {
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
        }
        
        .calendar-container {
            width: 100%;
            max-width: 950px;
            background-color: #a6b8b9;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            position: relative;
        }
        
        .month-navigation {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 20px;
        }
        
        .nav-btn {
            background-color: #e6a8a8;
            border: none;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            transition: background-color 0.3s;
            padding: 10px 15px;
        }
        
        .nav-btn:hover {
            background-color: #d88c8c;
        }
        
        .month-year {
            text-align: center;
            background-color: #e6a8a8;
            color: white;
            padding: 15px;
            font-size: 2em;
            text-transform: lowercase;
            position: relative;
            width: 200px;
            margin: 0 auto;
        }
        
        .month-year span {
            font-size: 0.5em;
            vertical-align: super;
        }
        
        .days-header {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            background-color: #8a9e9f;
            color: white;
            font-weight: bold;
        }
        
        .days-header div {
            padding: 15px;
            text-align: center;
        }
        
        .calendar-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            grid-auto-rows: minmax(90px, auto);
            background-color: white;
        }
        
        .calendar-day {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: right;
            font-size: 1.2em;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .calendar-day:hover:not(.inactive) {
            background-color: #ffe6e6;
        }
        
        .calendar-day.inactive {
            background-color: #f5f5f5;
            color: #aaa;
            cursor: default;
        }
        
        .calendar-day.today {
            background-color: #ffe6e6;
            font-weight: bold;
        }
        
        .calendar-day.selected {
            background-color: #e6a8a8;
            color: white;
            font-weight: bold;
        }
        
        @media (max-width: 768px) {
            .calendar-grid {
                grid-auto-rows: minmax(60px, auto);
            }
            
            .calendar-day {
                padding: 5px;
                font-size: 1em;
            }
            
            header img {
                height: 60px;
            }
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
    
    <div class="main-content">
        <div class="calendar-container">
            <div class="month-navigation">
                <button class="nav-btn prev-month">◀ Précédent</button>
                <div class="month-year">
                    <span id="current-month"></span> <span id="current-year"></span>
                </div>
                <button class="nav-btn next-month">Suivant ▶</button>
            </div>
            
            <div class="days-header">
                <div>Lundi</div>
                <div>Mardi</div>
                <div>Mercredi</div>
                <div>Jeudi</div>
                <div>Vendredi</div>
                <div>Samedi</div>
                <div>Dimanche</div>
            </div>
            
            <div class="calendar-grid" id="calendar-grid">
                <!-- Les jours du calendrier seront générés ici -->
            </div>
        </div>
    </div>

    <script>
        const monthNames = [
            "janvier", "février", "mars", "avril", "mai", "juin",
            "juillet", "août", "septembre", "octobre", "novembre", "décembre"
        ];
        
        let currentDate = new Date();
        let currentMonth = currentDate.getMonth();
        let currentYear = currentDate.getFullYear();
        
        function generateCalendar(month, year) {
            const calendarGrid = document.getElementById('calendar-grid');
            const monthElement = document.getElementById('current-month');
            const yearElement = document.getElementById('current-year');
            
            monthElement.textContent = monthNames[month];
            yearElement.textContent = year;
            
            calendarGrid.innerHTML = '';
            
            const firstDay = new Date(year, month, 1);
            const daysInMonth = new Date(year, month + 1, 0).getDate();
            
            let startingDay = firstDay.getDay();
            startingDay = startingDay === 0 ? 6 : startingDay - 1;
            
            const prevMonthDays = new Date(year, month, 0).getDate();
            
            for (let i = startingDay - 1; i >= 0; i--) {
                const dayEl = document.createElement('div');
                dayEl.className = 'calendar-day inactive';
                dayEl.textContent = prevMonthDays - i;
                calendarGrid.appendChild(dayEl);
            }
            
            const today = new Date();
            const isCurrentMonth = today.getMonth() === month && today.getFullYear() === year;
            const todayDate = today.getDate();
            
            for (let i = 1; i <= daysInMonth; i++) {
                const dayEl = document.createElement('div');
                dayEl.className = 'calendar-day';
                
                if (isCurrentMonth && i === todayDate) {
                    dayEl.className += ' today';
                }
                
                dayEl.textContent = i;
                
                dayEl.addEventListener('click', function() {
                    const clickedDate = new Date(year, month, i);
                    onDayClick(clickedDate, this);
                });
                
                calendarGrid.appendChild(dayEl);
            }
            
            const cellsAdded = startingDay + daysInMonth;
            const cellsToAdd = 7 - (cellsAdded % 7);
            
            if (cellsToAdd < 7) {
                for (let i = 1; i <= cellsToAdd; i++) {
                    const dayEl = document.createElement('div');
                    dayEl.className = 'calendar-day inactive';
                    dayEl.textContent = i;
                    calendarGrid.appendChild(dayEl);
                }
            }
        }
        
        document.querySelector('.prev-month').addEventListener('click', function() {
            currentMonth--;
            if (currentMonth < 0) {
                currentMonth = 11;
                currentYear--;
            }
            generateCalendar(currentMonth, currentYear);
        });
        
        document.querySelector('.next-month').addEventListener('click', function() {
            currentMonth++;
            if (currentMonth > 11) {
                currentMonth = 0;
                currentYear++;
            }
            generateCalendar(currentMonth, currentYear);
        });
        
        function onDayClick(date, element) {
            const allDays = document.querySelectorAll('.calendar-day');
            allDays.forEach(day => day.classList.remove('selected'));
            
            element.classList.add('selected');
            
            const formattedDate = `${date.getFullYear()}-${(date.getMonth() + 1).toString().padStart(2, '0')}-${date.getDate().toString().padStart(2, '0')}`;
            
            // Sauvegarder la date et retourner à la page details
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
            
            const dateField = document.createElement('input');
            dateField.type = 'hidden';
            dateField.name = 'due_date';
            dateField.value = formattedDate;
            
            form.appendChild(csrfToken);
            form.appendChild(methodField);
            form.appendChild(dateField);
            document.body.appendChild(form);
            form.submit();
        }
        
        // Initialiser le calendrier avec le mois actuel
        generateCalendar(currentMonth, currentYear);
        
        // Si une date est déjà sélectionnée, la marquer comme sélectionnée
        @if($task->due_date)
            const selectedDate = new Date('{{ $task->due_date->format('Y-m-d') }}');
            if (selectedDate.getMonth() === currentMonth && selectedDate.getFullYear() === currentYear) {
                setTimeout(() => {
                    const days = document.querySelectorAll('.calendar-day:not(.inactive)');
                    days.forEach(day => {
                        if (parseInt(day.textContent) === selectedDate.getDate()) {
                            day.classList.add('selected');
                        }
                    });
                }, 100);
            }
        @endif
    </script>
</body>
</html>
@endsection
