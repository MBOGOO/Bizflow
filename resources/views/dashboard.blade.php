<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800">Dashboard</h2>
            
            <!-- Optional: Quick Add Product button in header -->
            <a href="{{ route('products.create') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-6 px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <!-- Total Products Card -->
            <div class="bg-blue-500 text-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold">Total Products</h3>
                <p class="text-3xl mt-2">{{ $totalProducts }}</p>
            </div>

            <!-- Low Stock Products Card -->
            <div class="bg-red-500 text-white p-6 rounded shadow">
                <h3 class="text-lg font-semibold">Low Stock Products</h3>
                <p class="text-3xl mt-2">{{ $lowStockProducts->count() }}</p>
            </div>

            <!-- Quick Search / Actions Card -->
            <div class="bg-gray-100 p-6 rounded shadow">
                <h3 class="text-lg font-semibold">Quick Search</h3>
                <input id="productSearch" type="text" placeholder="Search products..." 
                       class="w-full mt-2 border rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" />
            </div>
        </div>

        <!-- Products Table -->
        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full border rounded">
                <thead>
                    <tr class="bg-gray-200">
                        <th class="px-4 py-2 border">Name</th>
                        <th class="px-4 py-2 border">Price</th>
                        <th class="px-4 py-2 border">Quantity</th>
                        <th class="px-4 py-2 border">Actions</th>
                    </tr>
                </thead>
                <tbody id="productsTable">
                    @forelse($lowStockProducts as $product)
                        <tr class="bg-red-100">
                            <td class="px-4 py-2 border">{{ $product->name }}</td>
                            <td class="px-4 py-2 border">{{ $product->price }}</td>
                            <td class="px-4 py-2 border">{{ $product->quantity }}</td>
                            <td class="px-4 py-2 border flex gap-2">
                                <a href="{{ route('products.edit', $product->id) }}" class="bg-yellow-500 text-white px-2 py-1 rounded">Edit</a>

                                <form action="{{ route('products.destroy', $product->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-2 text-center">No low stock products.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Quick Search Script -->
    <script>
        const searchInput = document.getElementById('productSearch');
        const tableRows = document.getElementById('productsTable').getElementsByTagName('tr');

        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            for (let i = 0; i < tableRows.length; i++) {
                const td = tableRows[i].getElementsByTagName('td')[0];
                tableRows[i].style.display = td && td.textContent.toLowerCase().includes(filter) ? '' : 'none';
            }
        });
    </script>
</x-app-layout>
