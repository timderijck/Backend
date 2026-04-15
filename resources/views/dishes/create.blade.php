<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Nieuw Gerecht Toevoegen</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 md:p-8">
    <div class="max-w-3xl mx-auto">
        <div class="mb-6 flex items-center">
            <a href="{{ route('dishes.index') }}" class="text-gray-500 hover:text-orange-500 transition duration-200 flex items-center font-bold">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Terug naar Overzicht
            </a>
        </div>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <div class="bg-orange-500 p-8">
                <h1 class="text-3xl font-black text-white tracking-tight">Culinair Meesterwerk</h1>
                <p class="text-orange-100 mt-2 font-medium">Voeg een nieuw gerecht toe aan je exclusieve menukaart</p>
            </div>

            <form action="{{ route('dishes.store') }}" method="POST" class="p-8 space-y-6">
                @csrf
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Naam Gerecht</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition duration-200"
                            placeholder="Bijv. Ossenhaas met truffel">
                        @error('name') <p class="mt-1 text-red-500 text-sm font-bold">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Categorie</label>
                        <select name="category" id="category" required
                            class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition duration-200 appearance-none bg-no-repeat bg-right">
                            <option value="Voorgerecht" {{ old('category') == 'Voorgerecht' ? 'selected' : '' }}>Voorgerecht</option>
                            <option value="Hoofdgerecht" {{ old('category', 'Hoofdgerecht') == 'Hoofdgerecht' ? 'selected' : '' }}>Hoofdgerecht</option>
                            <option value="Nagerecht" {{ old('category') == 'Nagerecht' ? 'selected' : '' }}>Nagerecht</option>
                            <option value="Bijgerecht" {{ old('category') == 'Bijgerecht' ? 'selected' : '' }}>Bijgerecht</option>
                        </select>
                        @error('category') <p class="mt-1 text-red-500 text-sm font-bold">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div>
                    <label for="price" class="block text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Prijs (€)</label>
                    <div class="relative">
                        <span class="absolute left-4 top-3.5 text-gray-400 font-bold">€</span>
                        <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}" required
                            class="w-full pl-8 pr-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition duration-200"
                            placeholder="19,50">
                    </div>
                    @error('price') <p class="mt-1 text-red-500 text-sm font-bold">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-bold text-gray-700 uppercase tracking-wider mb-2">Beschrijving</label>
                    <textarea name="description" id="description" rows="4"
                        class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-200 outline-none transition duration-200"
                        placeholder="Vertel de gasten wat dit gerecht zo speciaal maakt...">{{ old('description') }}</textarea>
                    @error('description') <p class="mt-1 text-red-500 text-sm font-bold">{{ $message }}</p> @enderror
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-orange-500 text-white px-8 py-4 rounded-xl font-black text-lg hover:bg-orange-600 transition duration-300 shadow-lg transform hover:scale-[1.02] active:scale-95">
                        Gerecht Op de Kaart Zetten
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
