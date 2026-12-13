@extends('layouts.admin')

@section('content')

<div class="panel">
    <h2>Edit Promo</h2>
    <p>Perbarui informasi promo penerbangan.</p>

    @if($errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.promotions.update', $promotion->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-grid">
            <div>
                <label>Nama Promo</label>
                <input type="text" name="name" class="form-control"
                       value="{{ old('name', $promotion->name) }}" required>
            </div>

            <div>
                <label>Kode Promo</label>
                <input type="text" name="code" class="form-control"
                       value="{{ old('code', $promotion->code) }}" required>
            </div>

            <div>
                <label>Diskon (%)</label>
                <input type="number" name="discount" class="form-control"
                       value="{{ old('discount', $promotion->discount) }}"
                       min="1" max="100" step="0.01" required>
            </div>

            <div>
                <label>Tanggal Mulai</label>
                <input type="date" name="start_date" class="form-control"
                       value="{{ old('start_date', $promotion->start_date) }}" required>
            </div>

            <div>
                <label>Tanggal Berakhir</label>
                <input type="date" name="end_date" class="form-control"
                       value="{{ old('end_date', $promotion->end_date) }}" required>
            </div>

            <div>
                <label>Status Promo</label>
                <select name="is_active" class="form-control">
                    <option value="1" {{ old('is_active', $promotion->is_active) == '1' ? 'selected' : '' }}>
                        Aktif
                    </option>
                    <option value="0" {{ old('is_active', $promotion->is_active) == '0' ? 'selected' : '' }}>
                        Nonaktif
                    </option>
                </select>
            </div>
        </div>

        <div style="display:flex; gap:10px; margin-top:20px;">
            <button type="submit" class="btn">Simpan Perubahan</button>

            <a href="{{ route('admin.promotions.index') }}" class="btn">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection
