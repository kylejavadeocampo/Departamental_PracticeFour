<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <p>Served to you by {{ Auth::user()->name }}</p>
    <table style="width: 100%; border: 1px solid black;">
        <thead>
            <tr style="text-align: center;">
                <th>id</th>
                <th>Mural Code</th>
                <th>Mural Name</th>
                <th>Site Type</th>
                <th>Inspection Date</th>
                <th>Condition</th>
                <th>Affected Area(%)</th>
                <th>Expected Priority</th>
            </tr>
        </thead>
            @forelse ($datas as $data)
                <tr style="text-align: center;">
                    <td>{{ $data -> id}}</td>
                    <td>{{ $data -> mural_id }}</td>
                    <td>{{ $data -> mural_name }}</td>
                    <td>{{ $data -> site_type }}</td>
                    <td>{{ $data -> inspection_date }}</td>
                    <td>{{ $data -> condition }}</td>
                    <td>{{ $data -> affected_area_percent }}</td>
                    <td>{{ $data -> follow_up_priority }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center;">No data available</td>
                </tr>
            @endforelse
        <tbody>

        </tbody>
    </table>
</body>
</html>