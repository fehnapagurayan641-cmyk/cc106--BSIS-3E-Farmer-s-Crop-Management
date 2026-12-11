<!DOCTYPE html>
<html>
<head><title>Edit Crop</title>
<style>body{font-family:Arial;padding:20px;} input,select{width:100%;padding:10px;margin:8px 0;} button{background:green;color:white;padding:10px 20px;border:none;}</style>
</head>
<body>
<h1>Edit Crop</h1>
<form action="/crops/{{ $crop->id }}" method="POST">
@csrf
@method('PUT')
<label>Crop Name:</label>
<input type="text" name="crop_name" value="{{ $crop->crop_name }}" required>
<label>Farmer Name:</label>
<input type="text" name="farmer_name" value="{{ $crop->farmer_name }}" required>
<label>Quantity (kg):</label>
<input type="number" name="quantity" value="{{ $crop->quantity }}" required>
<label>Price per kg (₱):</label>
<input type="number" step="0.01" name="price" value="{{ $crop->price }}" required>
<label>Market:</label>
<input type="text" name="market" value="{{ $crop->market }}" required>
<label>Status:</label>
<select name="status" required>
<option value="Available" {{ $crop->status == 'Available' ? 'selected' : '' }}>Available</option>
<option value="Sold Out" {{ $crop->status == 'Sold Out' ? 'selected' : '' }}>Sold Out</option>
<option value="Harvested" {{ $crop->status == 'Harvested' ? 'selected' : '' }}>Harvested</option>
</select>
<button type="submit">Update Crop</button>
</form>
<a href="/crops">Back</a>
</body>
</html>
