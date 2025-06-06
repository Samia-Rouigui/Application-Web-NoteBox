<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Carbon\Carbon;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = Task::where('user_id', Auth::id())->orderBy('due_date')->get();
        return view('tasks.index', ['tasks' => $tasks]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userTasks = Task::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
        return view('tasks.choix1', compact('userTasks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation simple
        $request->validate([
            'title' => 'required|string|max:255',
        ]);

        // Enregistrer la tâche avec l'ID utilisateur
        $task = new Task();
        $task->title = $request->input('title');
        $task->user_id = Auth::id();
        
        // Définir l'icône et la couleur selon le titre
        $this->setTaskIconAndColor($task);
        
        // Définir la date d'échéance par défaut à aujourd'hui
        $task->due_date = Carbon::now();
        
        $task->save();

        // Rediriger vers la page de détails avec l'ID de la tâche
        return redirect()->route('details', ['id' => $task->id])->with('success', 'Tâche créée avec succès !');
    }

    /**
     * Définir l'icône et la couleur selon le titre de la tâche
     */
    private function setTaskIconAndColor($task)
    {
        $predefinedTasks = [
            'Répondre aux emails' => ['icon' => '📧', 'color' => '#f3e5f5'],
            'Gérer mon budget' => ['icon' => '💰', 'color' => '#fffde7'],
            'Se couper les ongles' => ['icon' => '✂️', 'color' => '#e3f2fd'],
            'Prendre le petit-déjeuner' => ['icon' => '☕', 'color' => '#fce4ec'],
            'Boire de l\'eau' => ['icon' => '💧', 'color' => '#e3f2fd'],
            'Suivi humeur' => ['icon' => '😊', 'color' => '#e8f5e9'],
            'Réflexion' => ['icon' => '🧠', 'color' => '#f3e5f5'],
            'Faire le lit' => ['icon' => '🛌', 'color' => '#fff3e0'],
            'Prendre des médicaments' => ['icon' => '💊', 'color' => '#e8f5e9'],
            'Professionnels' => ['icon' => '💼', 'color' => '#fff3e0'],
            'Prendre une douche' => ['icon' => '🚿', 'color' => '#f3e5f5'],
            'Soin de la peau' => ['icon' => '🧴', 'color' => '#e3f2fd'],
            'Faire une pause' => ['icon' => '⏸️', 'color' => '#fce4ec'],
            'Préparer le dîner' => ['icon' => '🍽️', 'color' => '#fffde7'],
            'Préparer un repas sain' => ['icon' => '🥗', 'color' => '#f5f5f5'],
            'Noter ses pensées' => ['icon' => '📝', 'color' => '#fce4ec'],
        ];
        
        // Vérifier si c'est une tâche prédéfinie
        if (isset($predefinedTasks[$task->title])) {
            $task->icon = $predefinedTasks[$task->title]['icon'];
            $task->color = $predefinedTasks[$task->title]['color'];
        } else {
            // Pour les tâches personnalisées, pas d'icône mais couleur aléatoire
            $task->icon = '';
            $task->setRandomColor();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id = null)
    {
        try {
            if (!$id) {
                // Si pas d'ID, récupérer la dernière tâche de l'utilisateur
                $task = Task::where('user_id', Auth::id())
                          ->latest()
                          ->first();
                
                if (!$task) {
                    // Si aucune tâche trouvée, créer une tâche par défaut
                    $task = new Task();
                    $task->title = 'Nouvelle tâche';
                    $task->icon = '';
                    $task->setRandomColor();
                    $task->due_date = Carbon::now();
                    $task->user_id = Auth::id();
                    $task->save();
                }
            } else {
                // Récupérer la tâche spécifique
                $task = Task::where('id', $id)
                          ->where('user_id', Auth::id())
                          ->firstOrFail();
            }
            
            return view('tasks.details', compact('task'));
            
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Tâche non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $task = Task::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();
            
            $validator = Validator::make($request->all(), [
                'title' => 'sometimes|required|string|max:255',
                'due_date' => 'nullable|date',
                'due_time' => 'nullable|string',
                'repeat_type' => 'nullable|string',
                'reminder_type' => 'nullable|string',
                'reminder_time' => 'nullable|string',
            ]);

            if ($validator->fails()) {
                return back()->withErrors($validator)->withInput();
            }

            // Mettre à jour les champs de la tâche
            if ($request->has('title')) {
                $task->title = $request->input('title');
            }
            
            if ($request->has('due_date')) {
                $task->due_date = $request->input('due_date');
            }
            
            if ($request->has('due_time')) {
                $task->due_time = $request->input('due_time');
            }
            
            if ($request->has('repeat_type')) {
                $task->repeat_type = $request->input('repeat_type');
            }
            
            if ($request->has('reminder_type')) {
                $task->reminder_type = $request->input('reminder_type');
            }
            
            if ($request->has('reminder_time')) {
                $task->reminder_time = $request->input('reminder_time');
            }
            
            $task->save();

            // Si la requête vient d'une page spécifique, rediriger vers la page détails
            if ($request->has('due_date') || $request->has('due_time') || 
                $request->has('repeat_type') || $request->has('reminder_type')) {
                return redirect()->route('details', ['id' => $task->id])
                                 ->with('success', 'Paramètres mis à jour !');
            }
            
            // Si c'est une mise à jour depuis la page détails, rediriger vers l'index
            return redirect()->route('index')->with('success', 'Tâche mise à jour !');
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Erreur lors de la mise à jour: ' . $e->getMessage());
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $task = Task::where('id', $id)
                       ->where('user_id', Auth::id())
                       ->firstOrFail();
            
            $task->delete();

            return redirect()->route('index')->with('success', 'Tâche supprimée !');
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }

    /**
     * Show the calendar page.
     */
    public function showCalendar($id = null)
    {
        try {
            $task = $this->getTaskOrDefault($id);
            return view('tasks.page1', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Tâche non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Show the repeat settings page.
     */
    public function showRepeatSettings($id = null)
    {
        try {
            $task = $this->getTaskOrDefault($id);
            return view('tasks.page2', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Tâche non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Show the time settings page.
     */
    public function showTimeSettings($id = null)
    {
        try {
            $task = $this->getTaskOrDefault($id);
            return view('tasks.page3', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Tâche non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Show the reminder settings page.
     */
    public function showReminderSettings($id = null)
    {
        try {
            $task = $this->getTaskOrDefault($id);
            return view('tasks.page4', compact('task'));
        } catch (\Exception $e) {
            return redirect()->route('index')->with('error', 'Tâche non trouvée: ' . $e->getMessage());
        }
    }

    /**
     * Helper method to get task or create default one
     */
    private function getTaskOrDefault($taskId = null)
    {
        if ($taskId) {
            $task = Task::where('id', $taskId)
                       ->where('user_id', Auth::id())
                       ->first();
            
            if ($task) {
                return $task;
            }
        }

        // Essayer de récupérer la dernière tâche de l'utilisateur
        $lastTask = Task::where('user_id', Auth::id())->latest()->first();
        
        if ($lastTask) {
            return $lastTask;
        }

        // Créer une tâche par défaut et la sauvegarder dans la base de données
        $task = new Task();
        $task->title = 'Nouvelle tâche';
        $task->icon = '';
        $colors = ['#e3f2fd', '#e8f5e9', '#f3e5f5', '#fff3e0', '#fffde7', '#fce4ec', '#f5f5f5'];
        $task->color = $colors[array_rand($colors)];
        $task->due_date = Carbon::now();
        $task->user_id = Auth::id();
        $task->save();
        
        return $task;
    }
}
