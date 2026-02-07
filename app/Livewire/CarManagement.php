<?php

namespace App\Livewire;

use App\Models\Car;
use Illuminate\Auth\Access\AuthorizationException;
use Livewire\Component;

class CarManagement extends Component
{
    public bool $showModal = false;
    public string $make;
    public string $carId;
    public bool $isEditing;
    public string $model;
    public int $year;
    public string $color;

    // Rules
    protected array $rules = [
        'make' => 'required|string|max:255',
        'model' => 'required|string|max:255',
        'year' => 'required|integer|min:1900|max:2020', // . (date(`Y`)+1)
        'color' => 'required|string|max:100',
    ];

    /**
     * @throws AuthorizationException
     */
    public function create(): void
    {
        $this->authorize('car.create');
        $this->resetForm();
        $this->showModal = true;
    }

    /**
     * @throws AuthorizationException
     */
    public function edit($id): void
    {
        $this->authorize('car.edit');
        $car = Car::findOrFail($id);
        $this->make = $car->make;
        $this->model = $car->model;
        $this->year = $car->year;
        $this->color = $car->color;
        $this->showModal = true;
    }

    /**
     * @throws AuthorizationException
     */
    public function save(): void
    {
        if ($this->isEditing) {
            $this->authorize('car.edit');
        } else {
            $this->authorize('car.create');
        }

        $this->validate();

        $carData = [
            'make' => $this->make,
            'model' => $this->model,
            'year' => $this->year,
            'color' => $this->color,
        ];

        if ($this->isEditing) {
            $car = Car::findOrFail($this->carId)->update($carData);
        } else {
            Car::create($carData);
        }

        $this->resetForm();
        $this->showModal = false;
        session()->flash('message', 'Car save successfully.');
    }

    /**
     * @throws AuthorizationException
     */
    public function delete($id): void
    {
        $this->authorize('car.delete');
        Car::findOrFail($id)->delete();
        session()->flash('message', 'Car deleted successfully.');
    }

    public function resetForm(): void
    {
        $this->make = '';
        $this->model = '';
        $this->year = 2000;
        $this->color = '';
        $this->carId = '';
        $this->isEditing = false;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function render()
    {
        $this->authorize('car.view');
        return view('livewire.car-management', ['cars' => Car::query()->paginate(10)]);
    }
}
