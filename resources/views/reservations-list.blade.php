<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Seznam rezervacij</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen p-8">

<div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Trenutne rezervacije</h1>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($reservations->isEmpty())
        <p class="text-gray-700">Ni aktivnih rezervacij.</p>
    @else
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100">
                    <th class="border p-2 text-left">Uporabnik</th>
                    <th class="border p-2 text-left">Lokacija</th>
                    <th class="border p-2 text-left">Pisarna</th>
                    <th class="border p-2 text-left">Miza</th>
                    <th class="border p-2 text-left">Datum</th>
                    <th class="border p-2 text-left">Ura</th>
                    <th class="border p-2 text-left">Akcija</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $res)
                <tr class="hover:bg-gray-50">
                    <td class="border p-2">{{ $res->user_name }}</td>
                    <td class="border p-2">{{ $res->desk->office->location->name }}</td>
                    <td class="border p-2">{{ $res->desk->office->name }}</td>
                    <td class="border p-2">{{ $res->desk->name }}</td>
                    <td class="border p-2">{{ $res->date }}</td>
                    <td class="border p-2">{{ $res->start_time }} - {{ $res->end_time }}</td>
                    <td class="border p-2">
                        <form action="{{ route('reservations.destroy', $res) }}" method="POST" onsubmit="return confirm('Preklicati rezervacijo?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="bg-red-500 text-white px-2 py-1 rounded hover:bg-red-600">Prekliči</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <a href="{{ route('dashboard') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
        Nova rezervacija
    </a>
</div>

</body>
</html>
