<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <title>Restaurant Beheer - Menukaart</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4 md:p-8">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row justify-between items-center mb-10 bg-white p-6 rounded-xl shadow-md border-l-8 border-orange-500">
            <div>
                <h1 class="text-4xl font-black text-gray-800 tracking-tight">Onze Menukaart</h1>
                <p class="text-gray-500 mt-1 font-medium italic">Beheer de heerlijkste gerechten van ons restaurant</p>
            </div>
            <a href="{{ route('dishes.create') }}" class="mt-4 md:mt-0 bg-orange-500 text-white px-8 py-3 rounded-full font-bold hover:bg-orange-600 transition duration-300 shadow-lg flex items-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Gerecht Toevoegen
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-r shadow-sm flex items-center" role="alert">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 mr-3 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span class="font-bold">{{ session('success') }}</span>
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($dishes as $dish)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-xl transition duration-300 transform hover:-translate-y-1 group">
                    <div class="p-6">
                        <div class="flex justify-between items-start mb-4">
                            <span class="inline-block px-3 py-1 rounded-full text-xs font-bold uppercase tracking-wider 
                                @if($dish->category == 'Voorgerecht') bg-blue-100 text-blue-800 
                                @elseif($dish->category == 'Hoofdgerecht') bg-orange-100 text-orange-800 
                                @elseif($dish->category == 'Nagerecht') bg-pink-100 text-pink-800 
                                @else bg-gray-100 text-gray-800 @endif">
                                {{ $dish->category }}
                            </span>
                            <span class="text-xl font-black text-orange-600">€{{ number_format($dish->price, 2, ',', '.') }}</span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-orange-500 transition duration-300">{{ $dish->name }}</h3>
                        <p class="text-gray-600 text-sm leading-relaxed mb-6 italic">{{ $dish->description ?: 'Geen beschrijving beschikbaar.' }}</p>
                        
                        <div class="flex justify-end pt-4 border-t border-gray-100">
                            <form action="{{ route('dishes.destroy', $dish) }}" method="POST" onsubmit="return confirm('Weet je zeker dat je dit gerecht wilt verwijderen?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-600 transition duration-200 flex items-center text-sm font-semibold">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Verwijderen
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full bg-white p-12 rounded-2xl shadow-sm border border-dashed border-gray-300 text-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto text-gray-300 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                    </svg>
                    <p class="text-xl font-semibold text-gray-500">Nog geen gerechten op de kaart...</p>
                    <p class="text-gray-400 mt-2">Begin met het toevoegen van je eerste culinaire hoogstandje!</p>
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>
