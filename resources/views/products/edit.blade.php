<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Edit Product</h2>
    </x-slot>

    <div class="py-4">
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- Name -->
            <div class="mt-4">
                <x-input-label for="name" :value="__('Name')" />
                <x-text-input 
                    id="name" 
                    type="text" 
                    name="name" 
                    value="{{ old('name', $product->name) }}" 
                    required 
                    autofocus 
                    class="block mt-1 w-full"
                />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <!-- Category -->
            <div class="mt-4">
                <x-input-label for="category_id" :value="__('Category')" />
                <select id="category_id" name="category_id" class="border rounded p-1 w-full">
                    <option value="">-- Select Category --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @if($product->category_id == $category->id) selected @endif>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
            </div>
<div class="mb-4">
    <x-input-label for="category" :value="__('Category')" />
    <select name="category_id" id="category" class="block mt-1 w-full border rounded px-2 py-1">
        <option value="">Select Category</option>
        @foreach($categories as $category)
            <option value="{{ $category->id }}" @if(old('category_id') == $category->id) selected @endif>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>
            <!-- Description -->
            <div class="mt-4">
                <x-input-label for="description" :value="__('Description')" />
                <textarea 
                    id="description" 
                    name="description" 
                    class="border rounded w-full"
                >{{ old('description', $product->description) }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <!-- Price -->
            <div class="mt-4">
                <x-input-label for="price" :value="__('Price')" />
                <x-text-input 
                    id="price" 
                    type="number" 
                    step="0.01" 
                    name="price" 
                    value="{{ old('price', $product->price) }}" 
                    required 
                    class="block mt-1 w-full"
                />
                <x-input-error :messages="$errors->get('price')" class="mt-2" />
            </div>

            <!-- Quantity -->
            <div class="mt-4">
                <x-input-label for="quantity" :value="__('Quantity')" />
                <x-text-input 
                    id="quantity" 
                    type="number" 
                    name="quantity" 
                    value="{{ old('quantity', $product->quantity) }}" 
                    required 
                    class="block mt-1 w-full"
                />
                <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
            </div>

            <!-- Submit Button -->
            <div class="mt-4">
                <x-primary-button>Update Product</x-primary-button>
            </div>
        </form>
    </div>
</x-app-layout>
