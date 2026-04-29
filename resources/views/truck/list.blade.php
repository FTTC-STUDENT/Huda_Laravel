<h2>All Trucks</h2>

<style>
    .truck-table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 15px;
        font-family: Arial, sans-serif;
    }

    .truck-table th, .truck-table td {
        border: 1px solid #ddd;
        padding: 10px;
        text-align: left;
    }

    .truck-table th {
        background-color: #333;
        color: white;
    }

    .truck-table tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    .truck-table tr:hover {
        background-color: #ddd;
    }
</style>

<table class="truck-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Truck Name</th>
            <th>Truck Number</th>
        </tr>
    </thead>

    <tbody>
        @foreach($trucks as $index => $truck)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $truck->name }}</td>
                <td>{{ $truck->number }}</td>
            </tr>
        @endforeach
    </tbody>
</table>