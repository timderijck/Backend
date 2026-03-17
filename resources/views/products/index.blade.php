<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Productbeheer</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-4 md:p-8">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <div class="flex justify-between items-center mb-8">
            <h1 class="text-3xl font-extrabold text-gray-900">Product Overzicht</h1>
            <a href="{{ route('products.create') }}" class="bg-indigo-600 text-white px-5 py-2.5 rounded-md font-medium hover:bg-indigo-700 transition duration-150">Nieuw Product</a>
        </div>

        @if(session('success'))
            <div class="bg-green-50 border-l-4 border-green-500 text-green-800 p-4 mb-6" role="alert">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-gray-200 bg-gray-50">
                        <th class="px-4 py-3 font-semibold text-gray-700">Titel {{ $rr }}</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Prijs</th>
                        <th class="px-4 py-3 font-semibold text-gray-700">Ingrediënten</th>
                        <th class="px-4 py-3 font-semibold text-gray-700 text-right">Acties</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition duration-75">
                        <td class="px-4 py-4 font-medium text-gray-900">{{ $product->title }}</td>
                        <td class="px-4 py-4 text-gray-600">€{{ number_format($product->price, 2, ',', '.') }}</td>
                        <td class="px-4 py-4 text-gray-500 italic text-sm">{{ Str::limit($product->ingredients, 40) }}</td>
                        <td class="px-4 py-4 text-right">
                            <div class="flex justify-end space-x-3">
                                <a href="{{ route('products.show', $product) }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Bekijken</a>
                                <a href="{{ route('products.edit', $product) }}" class="text-amber-600 hover:text-amber-900 font-medium">Bewerken</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" class="inline" onsubmit="return confirm('Dit product definitief verwijderen?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-900 font-medium">Verwijderen</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-4 py-12 text-center text-gray-500">Er zijn nog geen producten toegevoegd.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
