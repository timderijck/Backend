<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuw Product Toevoegen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-4 md:p-8">
    <div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-gray-200">
        <h1 class="text-3xl font-extrabold text-gray-900 mb-8">Nieuw Product Toevoegen</h1>

        <form action="{{ route('products.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1">Producttitel</label>
                <input type="text" name="title" id="title" class="w-full border border-gray-300 px-4 py-2.5 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" placeholder="bijv. Klassieke Burger" required>
            </div>

            <div>
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-1">Beschrijving</label>
                <textarea name="description" id="description" rows="3" class="w-full border border-gray-300 px-4 py-2.5 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" placeholder="Korte toelichting over het product..."></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="price" class="block text-sm font-semibold text-gray-700 mb-1">Prijs (€)</label>
                    <div class="relative">
                        <span class="absolute left-3 top-2.5 text-gray-400">€</span>
                        <input type="number" step="0.01" name="price" id="price" class="w-full border border-gray-300 pl-8 pr-4 py-2.5 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" placeholder="0.00" required>
                    </div>
                </div>
            </div>

            <div>
                <label for="ingredients" class="block text-sm font-semibold text-gray-700 mb-1">Ingrediënten</label>
                <textarea name="ingredients" id="ingredients" rows="2" class="w-full border border-gray-300 px-4 py-2.5 rounded-md focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none transition" placeholder="bijv. Rundvlees, Sla, Tomaat, Ui..."></textarea>
            </div>

            <div class="flex items-center space-x-4 pt-4 border-t border-gray-100">
                <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-md font-bold hover:bg-indigo-700 transition shadow-md hover:shadow-lg">Opslaan</button>
                <a href="{{ route('products.index') }}" class="text-gray-600 font-medium hover:text-gray-900 px-4 py-2 transition">Annuleren</a>
            </div>
        </form>
    </div>
</body>
</html>
