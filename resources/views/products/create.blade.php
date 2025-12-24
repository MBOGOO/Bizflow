<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Add Product</h2>
    </x-slot>

    <div class="py-4">
        <form action="{{ route('products.store') }}" method="POST">
            @csrf

            <div class="mt-4">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input id="name" type="text" name="name" value="{{ old('name') }}" required />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="category_id" :value="__('Category')" />
                <select id="category_id" name="category_id" class="border rounded p-1 w-full">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="description" :value="__('Description')" />
                <textarea id="description" name="description" class="border rounded w-full">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="price" :value="__('Price')" />
                <x-text-input id="price" type="number" step="0.01" name="price" value="{{ old('price') }}" required />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="quantity" :value="__('Quantity')" />
                <x-text-input id="quantity" type="number" name="quantity" value="{{ old('quantity') }}" required />
                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-primary-button>Add Product</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
