@extends('layout')

@section('content')
<div class="container mt-4">
    <h2>Edit PDF</h2>
    <form action="{{ route('pdf.update', $pdf->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div class="mb-3">
            <label for="title" class="form-label">Judul PDF</label>
            <input type="text" name="title" class="form-control" value="{{ $pdf->title }}" required>
        </div>
        
        <div class="mb-3">
            <label for="file" class="form-label">Ganti File PDF (Opsional)</label>
            <input type="file" name="file" class="form-control">
        </div>
        
        <button type="submit" class="btn btn-success">Simpan Perubahan</button>
        <a href="{{ route('pdf.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
