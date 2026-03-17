<!DOCTYPE html>
<html>
<head>
    <title>Item Details</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-6">Item Details</h1>

        <div class="mb-4">
            <h2 class="text-gray-700 font-bold">Titel:</h2>
            <p class="text-lg">{{ $testmodel->title }}</p>
        </div>

        <div class="mb-6">
            <h2 class="text-gray-700 font-bold">Inhoud:</h2>
            <p class="text-gray-600 whitespace-pre-wrap">{{ $testmodel->content }}</p>
        </div>

        <div class="flex space-x-4">
            <a href="{{ route('testmodels.edit', $testmodel) }}" class="bg-yellow-500 text-white px-6 py-2 rounded hover:bg-yellow-600">Bewerken</a>
            <a href="{{ route('testmodels.index') }}" class="bg-gray-500 text-white px-6 py-2 rounded hover:bg-gray-600">Terug naar Overzicht</a>
        </div>
    </div>
</body>
</html>
