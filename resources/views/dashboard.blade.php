<!DOCTYPE html>
<html lang="sl">
<head>
    <meta charset="UTF-8">
    <title>Rezervacija mize</title>

    <!-- Flatpickr -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    <!-- CSS na vrhu -->
    <style>
        body {
            background-image: url('https://adventurousmiriam.com/wp-content/uploads/2015/06/Ljubljana.jpg');
            background-size: cover;         /* slika pokrije celotno ozadje */
            background-position: center;    /* centrirana */
            background-repeat: no-repeat;
            color: #2647C8;
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            margin: 0;
            padding: 2rem;
            display: flex;
            justify-content: center;
        }
         .overlay-bg {
        position: fixed;
        inset: 0;
        background-color: rgba(114, 123, 159, 0.6); /* polprosojna lila barva */
        z-index: -1; /* za ozadje pod vsemi elementi */
    }
        h1, h2, label {
            color: #2647C8;
        }

        .container {
            width: 100%;
            max-width: 500px;
            background-color: #fff;
            padding: 2rem;
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        input, select {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border-radius: 0.375rem;
            border: 1px solid #2647C8;
            margin-bottom: 1rem;
            color: #2647C8;
            font-size: 1rem;
            height: 2.75rem; /* enaka višina za vse dropdown in input polja */
            box-sizing: border-box;
        }

        input::placeholder {
            color: #2647C8;
        }

        button {
            background-color: #FF3B30;
            color: white;
            font-weight: 600;
            font-size:large;
            border: none;
            border-radius: 0.375rem;
            padding: 0.5rem;
            width: 100%;
            height: 2.75rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        button:hover {
            background-color: #E03127;
        }

        .flex {
            display: flex;
            gap: 0.5rem;
        }

        .flex input {
            flex: 1;
            height: 2.75rem; /* enaka višina kot select polja */
        }

        .mt-8 { margin-top: 2rem; }
        .mb-4 { margin-bottom: 1rem; }

        table {
            width: 100%;
            border-collapse: collapse;
            color: #2647C8;
        }

        th, td {
            border: 1px solid #2647C8;
            padding: 0.5rem;
            text-align: left;
        }

        th {
            background-color: #d0d4f0;
        }

        tr:hover {
            background-color: #e0e4f5;
        }

        .error-box {
            background-color: #ffe5e5;
            color: #FF3B30;
            padding: 0.5rem;
            border-radius: 0.375rem;
            margin-bottom: 1rem;
        }
    </style>
</head>
<body>

<div class="container">

    <h1 class="mb-4">Rezervacija mize</h1>

    @if($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('reservations.store') }}">
        @csrf

        <!-- LOKACIJA -->
        <label>Lokacija</label>
        <select id="locationSelect">
            <option value="">Izberi lokacijo</option>
            @foreach($locations as $location)
                <option value="{{ $location->id }}">{{ $location->name }}</option>
            @endforeach
        </select>

        <!-- PISARNA -->
        <label>Pisarna</label>
        <select id="officeSelect" disabled>
            <option value="">Najprej izberi lokacijo</option>
        </select>

        <!-- MIZA -->
        <label>Miza</label>
        <select id="deskSelect" name="desk_id" disabled required>
            <option value="">Najprej izberi pisarno</option>
        </select>

        <!-- DATUM -->
        <label>Datum</label>
        <input type="text" id="datePicker" name="date" required>

        <!-- ČAS -->
        <div class="flex">
            <input type="time" name="start_time" required>
            <input type="time" name="end_time" required>
        </div>

        <!-- UPORABNIK -->
        <input type="text" name="user_name" placeholder="Vaše ime" required>

        <button type="submit">Rezerviraj</button>
    </form>

    <!-- AKTIVNE REZERVACIJE -->
    <div class="mt-8">
        <h2 class="mb-4">Aktivne rezervacije</h2>

        @if($activeReservations->isEmpty())
            <p>Ni aktivnih rezervacij.</p>
        @else
            <table>
                <thead>
                    <tr>
                        <th>Uporabnik</th>
                        <th>Lokacija</th>
                        <th>Pisarna</th>
                        <th>Miza</th>
                        <th>Datum</th>
                        <th>Ura</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($activeReservations as $res)
                    <tr>
                        <td>{{ $res->user_name }}</td>
                        <td>{{ $res->desk->office->location->name }}</td>
                        <td>{{ $res->desk->office->name }}</td>
                        <td>{{ $res->desk->name }}</td>
                        <td>{{ $res->date }}</td>
                        <td>{{ $res->start_time }} - {{ $res->end_time }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script>
flatpickr("#datePicker", {
    dateFormat: "Y-m-d",
    minDate: "today"
});

const locations = @json($locations);
const locationSelect = document.getElementById('locationSelect');
const officeSelect = document.getElementById('officeSelect');
const deskSelect = document.getElementById('deskSelect');

locationSelect.addEventListener('change', function () {
    officeSelect.innerHTML = '<option value="">Izberi pisarno</option>';
    deskSelect.innerHTML = '<option value="">Najprej izberi pisarno</option>';
    officeSelect.disabled = true;
    deskSelect.disabled = true;

    const location = locations.find(l => l.id == this.value);
    if (!location) return;

    location.offices.forEach(office => {
        officeSelect.add(new Option(office.name, office.id));
    });

    officeSelect.disabled = false;
});

officeSelect.addEventListener('change', function () {
    deskSelect.innerHTML = '<option value="">Izberi mizo</option>';
    deskSelect.disabled = true;

    const location = locations.find(l => l.id == locationSelect.value);
    if (!location) return;

    const office = location.offices.find(o => o.id == this.value);
    if (!office) return;

    office.desks.forEach(desk => {
        deskSelect.add(new Option(desk.name, desk.id));
    });

    deskSelect.disabled = false;
});
</script>
<!-- SUCCESS OVERLAY -->
@if(session('successReservation'))
<div id="successOverlay" style="
    position: fixed;
    inset: 0;
    background-color: rgba(0,0,0,0.4);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 50;
">
    <div style="
        background-color: #fff;
        padding: 2rem;
        border-radius: 0.75rem;
        max-width: 400px;
        width: 90%;
        text-align: center;
        color: #2647C8;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        position: relative;
    ">
        <h1 style="font-size:1.5rem; font-weight:bold; color:#FF3B30; margin-bottom:1rem;">
            ✅ Rezervacija uspešna
        </h1>

        <ul style="list-style:none; padding:0; margin:0; margin-bottom:1.5rem; text-align:left;">
            <li><strong>Uporabnik:</strong> {{ session('successReservation')->user_name }}</li>
            <li><strong>Lokacija:</strong> {{ session('successReservation')->desk->office->location->name }}</li>
            <li><strong>Pisarna:</strong> {{ session('successReservation')->desk->office->name }}</li>
            <li><strong>Miza:</strong> {{ session('successReservation')->desk->name }}</li>
            <li><strong>Datum:</strong> {{ session('successReservation')->date }}</li>
            <li><strong>Ura:</strong> {{ session('successReservation')->start_time }} – {{ session('successReservation')->end_time }}</li>
        </ul>

        <button id="closeSuccessBtn" style="
            background-color: #FF3B30;
            color: white;
            font-weight: 600;
            border: none;
            border-radius: 0.375rem;
            padding: 0.5rem 1rem;
            cursor: pointer;
            width: 100%;
            transition: all 0.2s;
        ">Nova rezervacija</button>
    </div>
</div>

<script>
    const closeBtn = document.getElementById('closeSuccessBtn');
    const overlay = document.getElementById('successOverlay');

    closeBtn.addEventListener('click', () => {
        overlay.style.display = 'none';
    });
</script>
@endif

</body>
</html>
