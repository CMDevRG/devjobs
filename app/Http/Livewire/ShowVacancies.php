<?php

namespace App\Http\Livewire;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use App\Models\Vacancy;
use Livewire\Component;

class ShowVacancies extends Component
{
    // ? Method B from the component
    // ? Si quiero que escuche con el wire:click necesito definir listeners, no basta solo con tener el mismo método nombrado
    // protected $listeners = ['prueba'];
    // public function prueba($vacante_id)
    // {
    //     dd(
    //         $vacante_id
    //     );
    // }

    // ? Con esto permitimos el uso del policy de vacantes en el metodo de eliminar, así evitamos que una persona mal intencionada modifique el id de la vacancy y borre otro
    use AuthorizesRequests;

    protected $listeners = ['deleteVacancy'];
    // public function eliminarVacante($id) // También sirve originalmente, afortunadamente livewire soporta route model binding y se simplifica como está abajo
    public function deleteVacancy(Vacancy $vacancy)
    {
        // Primero verificamos que si pertenece a dicho usuario
        $this->authorize('delete', $vacancy);
        // Luego eliminamos
        $vacancy->delete();
    }

    public function render()
    {
        $vacancies = Vacancy::where('user_id', auth()->user()->id)->paginate(10);
        return view('livewire.show-vacancies', ['vacancies' => $vacancies]);
    }
}
