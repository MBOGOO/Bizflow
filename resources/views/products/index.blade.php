<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Inventory</h2>
    </x-slot>

    <div class="py-4">
        <!-- Search Form -->
        <form method="GET" action="{{ route('products.index') }}" class="mb-4 flex gap-2">
            <input type="text" name="search" placeholder="Search products..." value="{{ request('search') }}" class="border rounded p-1">
            <button type="submit" class="px-3 py-1 bg-blue-500 text-white rounded">Search</button>
            <a href="{{ route('products.index') }}" class="px-3 py-1 bg-gray-500 text-white rounded">Clear</a>
        </form>

        <a href="{{ route('products.create') }}" class="mb-4 inline-block px-4 py-2 bg-green-500 text-white rounded">Add Product</a>

        @if(session('success'))
            <div class="text-green-600 mb-2">{{ session('success') }}</div>
        @endif

        <table class="min-w-full border border-gray-200">
            <thead class="bg-gray-100">
                <tr>
                    <th class="px-4 py-2 border">Name</th>
                    <th class="px-4 py-2 border">Category</th>
                    <th class="px-4 py-2 border">Description</th>
                    <th class="px-4 py-2 border">Price</th>
                    <th class="px-4 py-2 border">Quantity</th>
                    <th class="px-4 py-2 border">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr @if($product->quantity <= 5) class="bg-red-100" @endif>
                        <td class="px-4 py-2 border">{{ $product->name }}</td>
                        <td class="px-4 py-2 border">{{ $product->category->name ?? '-' }}</td>
                        <td class="px-4 py-2 border">{{ $product->description }}</td>
                        <td class="px-4 py-2 border">{{ $product->price }}</td>
                        <td class="px-4 py-2 border">{{ $product->quantity }}</td>
                        <td class="px-4 py-2 border">
                            <a href="{{ route('products.edit', $product->id) }}" class="text-blue-600">Edit</a>
                            <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-600" onclick="return confirm('Delete product?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
