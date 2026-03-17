<!DOCTYPE html>
<html>
<head>
    <title>Testmodel CRUD</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">Testmodel Overzicht</h1>
            <a href="{{ route('testmodels.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">Nieuw Item Toevoegen</a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2 text-left">ID</th>
                    <th class="border p-2 text-left">Titel</th>
                    <th class="border p-2 text-left">Inhoud</th>
                    <th class="border p-2 text-left">Acties</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tests as $test)
                <tr>
                    <td class="border p-2">{{ $test->id }}</td>
                    <td class="border p-2">{{ $test->title }}</td>
                    <td class="border p-2">{{ Str::limit($test->content, 50) }}</td>
                    <td class="border p-2">
                        <div class="flex space-x-2">
                            <a href="{{ route('testmodels.show', $test) }}" class="text-blue-500 hover:underline">Bekijken</a>
                            <a href="{{ route('testmodels.edit', $test) }}" class="text-yellow-500 hover:underline">Bewerken</a>
                            <form action="{{ route('testmodels.destroy', $test) }}" method="POST" onsubmit="return confirm('Weet je het zeker?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:underline">Verwijderen</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="border p-4 text-center text-gray-500">Geen items gevonden.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>
