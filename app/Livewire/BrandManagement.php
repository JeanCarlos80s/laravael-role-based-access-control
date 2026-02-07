<?php

namespace App\Livewire;

use App\Models\Brand;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\View\View;
use Livewire\Component;

class BrandManagement extends Component
{
    public $showModal = false;
    public $name;
    public $carId;
    public $isEditing = false;

    protected $rules = [
        'name' => 'required|string|max:255',
    ];

    /**
     * @throws AuthorizationException
     */
    public function create(): void
    {
        $this->authorize('brand.create');
        $this->resetForm();
        $this->showModal = true;
    }

    /**
     * @throws AuthorizationException
     */
    public function edit($id): void
    {
        $this->authorize('brand.edit');
        $brand = Brand::query()->findOrFail($id);
        $this->name = $brand->name;
        $this->showModal = true;
    }

    public function save(): void
    {
        if ($this->isEditing) {
            $this->authorize('brand.edit');
        } else {
            $this->authorize('brand.create');
        }

        $this->validate();

        $brandData = [
            'name' => $this->name,
        ];

        if ($this->isEditing) {
            Brand::query()->findOrFail($this->carId)->update($brandData);
            session()->flash('message', 'Brand updated successfully.');
        } else {
            Brand::query()->create($brandData);
            session()->flash('message', 'Brand created successfully.');
        }
        $this->showModal = false;
        $this->resetForm();
    }

    /**
     * @throws AuthorizationException
     */
    public function delete(): void {
        $this->authorize('brand.delete');
        Brand::query()->findOrFail($this->carId)->delete();
        session()->flash('message', 'Brand deleted successfully.');
    }

    public function resetForm(): void {
        $this->name = '';
        $this->carId = null;
        $this->isEditing = false;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->resetForm();
    }

    /**
     * @throws AuthorizationException
     */
    public function render(): View
    {
        $this->authorize('brand.view');
        $brands = Brand::query()->paginate(10);
        return view('livewire.brand-management', ['brands' => $brands]);
    }
}
