<form class="md:w-1/2 space-y-5" wire:submit.prevent='editVacancy'>
    {{-- Título vacante --}}
    <div>
        <x-label for="title" :value="__('Título Vacante')" />
        <x-input id="title" class="block mt-1 w-full" type="text" wire:model="title" :value="old('title')"
            placeholder="Título Vacante" />

        @error('title')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Salario Mensual --}}
    <div>
        <x-label for="salary" :value="__('Salario Mensual')" />
        <select wire:model="salary" id="salary"
            class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-full">
            <option value="">-- Seleccione --</option>
            @foreach ($salaries as $salary)
                <option value="{{ $salary->id }}">{{ $salary->salary }}</option>
            @endforeach
        </select>
        @error('salary')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Categoría --}}
    <div>
        <x-label for="category" :value="__('Categoría')" />
        <select wire:model="category" id="category"
            class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-full">
            <option value="">-- Seleccione --</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}">{{ $category->category }}</option>
            @endforeach
        </select>
        @error('category')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Empresa --}}
    <div>
        <x-label for="company" :value="__('Empresa')" />
        <x-input id="company" class="block mt-1 w-full" type="text" wire:model="company" :value="old('company')"
            placeholder="Empresa: ej. Netflix, Uber, Shopify" />
        @error('company')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Último día para postularse --}}
    <div>
        <x-label for="last_day" :value="__('Último día para postularse')" />
        <x-input id="last_day" class="block mt-1 w-full" type="date" wire:model="last_day" :value="old('last_day')" />
        @error('last_day')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Descripción Puesto --}}
    <div>
        <x-label for="description" :value="__('Descripción Puesto')" />
        <textarea wire:model="description" id="description" cols="30" rows="5"
            placeholder="Descripción general del puesto, experiencia"
            class="rounded-md shadow-sm border-gray-300 focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 w-full"></textarea>
        @error('description')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Imagen --}}
    <div>
        <x-label for="image" :value="__('Imagen')" />
        <x-input id="image" class="block mt-1 w-full" type="file" wire:model="new_image" accept='image/*' />
        {{-- ? Two way data binding --}}
        {{-- Envío datos al servidor pero también tengo una respuesta --}}
        <div class="my-5 w-80">
            @if($image)
                <x-label :value="__($new_image ? 'Imagen Nueva' : 'Imagen Actual')" />
                <img src="{{ $new_image ? $new_image->temporaryUrl() : asset('storage/vacancies/' . $image) }}" alt="{{ 'Imagen Vacante ' . $title }}">
            @endif
        </div>
        @error('image')
            <livewire:show-alert :message="$message" />
        @enderror
    </div>

    {{-- Submit, crear vacante --}}
    <x-button>
        Guardar Cambios
    </x-button>
</form>
