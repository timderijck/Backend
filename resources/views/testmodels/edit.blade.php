<!DOCTYPE html>
<html>
<head>
    <title>Item Bewerken</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Item Bewerken</h1>

        <form action="{{ route('testmodels.update', $testmodel) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-medium mb-2">Titel</label>
                <input type="text" name="title" id="title" value="{{ $testmodel->title }}" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500" required>
            </div>

            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-medium mb-2">Inhoud</label>
                <textarea name="content" id="content" rows="4" class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">{{ $testmodel->content }}</textarea>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">Bijwerken</button>
                <a href="{{ route('testmodels.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Annuleren</a>
            </div>
        </form>
    </div>
</body>
</html>
