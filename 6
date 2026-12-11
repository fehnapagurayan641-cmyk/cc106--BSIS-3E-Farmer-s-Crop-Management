<!DOCTYPE html>
<html>
<head>
    <title>Farmer's Crop Management</title>
    <style>
        body { font-family: Arial; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background: #2E7D32; color: white; }
        .btn { padding: 8px 12px; text-decoration: none; border-radius: 5px; color: white; }
        .add { background: #2E7D32; }
        .edit { background: #2196F3; }
        .delete { background: #f44336; border: none; cursor: pointer; }
    </style>
</head>
<body>
    <h1>Farmer's Crop Management and Market Information System</h1>
    <p>BSIS 3A - Fehna Pagurayan - CC106</p>
    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif
    <a href="/crops/create" class="btn add">+ Add Crop</a>
    <table>
        <tr>
            <th>ID</th><th>Crop Name</th><th>Farmer</th><th>Quantity (kg)</th><th>Price (₱)</th><th>Market</th><th>Status</th><th>Action</th>
        </tr>
        @foreach($crops as $crop)
        <tr>
            <td>{{ $crop->id }}</td>
            <td>{{ $crop->crop_name }}</td>
            <td>{{ $crop->farmer_name }}</td>
            <td>{{ $crop->quantity }}</td>
            <td>₱{{ $crop->price }}</td>
            <td>{{ $crop->market }}</td>
            <td>{{ $crop->status }}</td>
            <td>
                <a href="/crops/{{ $crop->id }}/edit" class="btn edit">Edit</a>
                <form action="/crops/{{ $crop->id }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn delete" onclick="return confirm('Delete this crop?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
</body>
</html>
