<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Task extends Model
{
    use HasFactory;

    /**
     * Les attributs qui sont mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'title',
        'icon',
        'color',
        'due_date',
        'due_time',
        'repeat_type',
        'reminder_type',
        'reminder_time',
        'user_id',
        'completed'
    ];

    /**
     * Les attributs qui doivent être convertis en dates.
     *
     * @var array
     */
    protected $casts = [
        'due_date' => 'date',
        'completed' => 'boolean',
    ];

    /**
     * Relation avec l'utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Définir une couleur aléatoire pour la tâche
     */
    public function setRandomColor()
    {
        $colors = [
            '#e3f2fd', // blue
            '#e8f5e9', // green
            '#f3e5f5', // purple
            '#fff3e0', // orange
            '#fffde7', // yellow
            '#fce4ec', // pink
            '#f5f5f5', // gray
        ];
        
        $this->color = $colors[array_rand($colors)];
        return $this;
    }

    /**
     * Définir une icône aléatoire pour la tâche
     */
    public function setRandomIcon()
    {
        $icons = ['📝', '📅', '⏰', '🔔', '📌', '✅', '🎯', '💼', '🏠', '🍽️', '💪', '🧠', '📚', '🛌', '💊', '🚿'];
        
        $this->icon = $icons[array_rand($icons)];
        return $this;
    }
}
