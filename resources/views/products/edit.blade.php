<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <h1>Edit Product</h1>
        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="InvId" class="form-label">Inventory ID</label>
                <input type="text" name="InvId" class="form-control @error('InvId') is-invalid @enderror" value="{{ old('InvId', $product->InvId) }}" required>
                @error('InvId')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="PartName" class="form-label">Part Name</label>
                <input type="text" name="PartName" class="form-control @error('PartName') is-invalid @enderror" value="{{ old('PartName', $product->PartName) }}" required>
                @error('PartName')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="PartNo" class="form-label">Part Number</label>
                <input type="text" name="PartNo" class="form-control @error('PartNo') is-invalid @enderror" value="{{ old('PartNo', $product->PartNo) }}" required>
                @error('PartNo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="TypeName" class="form-label">Type Name</label>
                <input type="text" name="TypeName" class="form-control @error('TypeName') is-invalid @enderror" value="{{ old('TypeName', $product->TypeName) }}">
                @error('TypeName')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="Status" class="form-label">Status</label>
                <input type="text" name="Status" class="form-control @error('Status') is-invalid @enderror" value="{{ old('Status', $product->Status) }}" required>
                @error('Status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label for="Level" class="form-label">Level</label>
                <select name="Level" class="form-control @error('Level') is-invalid @enderror" required>
                    <option value="1" {{ old('Level', $product->Level) == '1' ? 'selected' : '' }}>1</option>
                    <option value="2" {{ old('Level', $product->Level) == '2' ? 'selected' : '' }}>2</option>
                    <option value="3" {{ old('Level', $product->Level) == '3' ? 'selected' : '' }}>3</option>
                </select>
                @error('Level')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</body>
</html>