<?php

namespace App\Http\Livewire;

use App\Models\Vacancy;
use App\Notifications\CandidateNotification;
use Livewire\Component;
use Livewire\WithFileUploads;

class ApplyVacancy extends Component
{
    use WithFileUploads;
    
    public $cv;
    public $vacancy;
    
    protected $rules = [
        'cv' => 'required|mimes:pdf'
    ];

    public function mount(Vacancy $vacancy)
    {
        $this->vacancy = $vacancy;
    }

    public function postularme()
    {
        $data = $this->validate();

        // Almacenar CV
        $cv = $this->cv->store('public/cv');
        $data['cv'] = str_replace('public/cv/', '', $cv);

        $this->vacancy->candidates()->create([
            'user_id' => auth()->user()->id,
            'cv' => $data['cv']
        ]);

        // Crear notificación y enviar email
        $this->vacancy->reclutador->notify(new CandidateNotification($this->vacancy->id, $this->vacancy->title, auth()->user()->id));

        session()->flash('message', 'Se envió correctamente tu información, mucha suerte');

        return redirect()->back();
    }

    public function render()
    {
        return view('livewire.apply-vacancy');
    }
}
