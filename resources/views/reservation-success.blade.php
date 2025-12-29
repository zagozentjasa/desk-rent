<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Rezervacija uspešna</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-green-50 min-h-screen flex justify-center items-center p-6">

<div class="bg-white p-8 rounded shadow max-w-md w-full">
    <h1 class="text-2xl font-bold text-green-600 mb-4">
        ✅ Rezervacija uspešna
    </h1>

    <ul class="space-y-2 text-gray-700">
        <li><strong>Uporabnik:</strong> {{ $reservation->user_name }}</li>
        <li><strong>Lokacija:</strong> {{ $reservation->desk->office->location->name }}</li>
        <li><strong>Pisarna:</strong> {{ $reservation->desk->office->name }}</li>
        <li><strong>Miza:</strong> {{ $reservation->desk->name }}</li>
        <li><strong>Datum:</strong> {{ $reservation->date }}</li>
        <li><strong>Ura:</strong> {{ $reservation->start_time }} – {{ $reservation->end_time }}</li>
    </ul>

    <a href="{{ route('dashboard') }}"
       class="block mt-6 text-center bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Nova rezervacija
    </a>
</div>

</body>
</html>
