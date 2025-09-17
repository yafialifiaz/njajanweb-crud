@extends('admin.layouts.app')

@section('title', 'Tambah Pengeluaran')

@section('content')
    <h1 class="mb-4">Tambah Pengeluaran</h1>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('admin.expenses.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="description" class="form-label">Nama Pengeluaran</label>
                    <input type="text" name="description" id="description"
                           class="form-control @error('description') is-invalid @enderror"
                           value="{{ old('description') }}" required>
                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="amount" class="form-label">Jumlah (Rp)</label>
                    <input type="number" name="amount" id="amount"
                           class="form-control @error('amount') is-invalid @enderror"
                           value="{{ old('amount') }}" required>
                    @error('amount')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="expense_date" class="form-label">Tanggal</label>
                    <input type="date" name="expense_date" id="expense_date"
                           class="form-control @error('expense_date') is-invalid @enderror"
                           value="{{ old('expense_date', date('Y-m-d')) }}" required>
                    @error('expense_date')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ route('admin.expenses.index') }}" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>
@endsection
