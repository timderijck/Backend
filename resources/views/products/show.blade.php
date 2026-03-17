<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>{{ $product->title }} - Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-4 md:p-8">
    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow-md overflow-hidden border border-gray-100">
        <div class="p-8">
            <div class="uppercase tracking-wide text-sm text-indigo-500 font-bold mb-1">Product Details</div>
            <h1 class="text-3xl font-extrabold text-gray-900 mb-4">{{ $product->title }}</h1>
            
            <div class="mb-6">
                <span class="text-2xl font-bold text-indigo-600">€{{ number_format($product->price, 2, ',', '.') }}</span>
            </div>

            <div class="space-y-6">
                @if($product->description)
                <div>
                    <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Beschrijving</h2>
                    <p class="text-gray-600 leading-relaxed">{{ $product->description }}</p>
                </div>
                @endif

                @if($product->ingredients)
                <div>
                    <h2 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Ingrediënten</h2>
                    <p class="text-gray-500 italic">{{ $product->ingredients }}</p>
                </div>
                @endif
            </div>

            <div class="mt-10 flex items-center space-x-6 border-t border-gray-100 pt-8">
                <a href="{{ route('products.edit', $product) }}" class="bg-amber-100 text-amber-800 px-6 py-2 rounded-md font-bold hover:bg-amber-200 transition">Bewerken</a>
                <a href="{{ route('products.index') }}" class="text-indigo-600 font-bold hover:text-indigo-900 transition underline">Terug naar overzicht</a>
            </div>
        </div>
    </div>
</body>
</html>
