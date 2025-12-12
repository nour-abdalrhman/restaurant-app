@extends('layouts.admin-layout')
@section('title', 'Create Meal')
@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-1" style="color: #667eea;">Add Meal</h2>
        <p class="text-muted">Create a new meal for your restaurant</p>
    </div>

    {{-- Error Messages --}}
    @if ($errors->any())
        <div class="alert-danger-custom">
            <div class="d-flex align-items-start">
                <div class="error-icon me-3">!</div>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <form method="POST" action="{{ route('meals.store') }}" enctype="multipart/form-data" class="form-card">
        @csrf

        <div class="mb-3">
            <label class="form-label fw-bold">Name</label>
            <input type="text" name="name" class="form-control-custom">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Description</label>
            <textarea name="description" class="form-control-custom"></textarea>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Price</label>
            <input type="number" name="price" class="form-control-custom">
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Category</label>
            <select name="category_id" class="form-select-custom">
                <option disabled selected>Select Category</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label fw-bold">Image</label>
            <input type="file" name="image" class="form-control-custom">
        </div>

        <button type="submit" class="btn-submit">Save Meal</button>
    </form>
</div>

<style>
    .form-card {
        background: white;
        padding: 30px;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        transition: all 0.3s ease;
    }

    .form-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 30px rgba(102,126,234,0.25);
    }

    .form-control-custom, .form-select-custom {
        border-radius: 10px;
        border: 1px solid #d1d5db;
        padding: 12px;
        width: 100%;
        transition: border 0.3s ease, box-shadow 0.3s ease;
    }

    .form-control-custom:focus, .form-select-custom:focus {
        border-color: #667eea;
        box-shadow: 0 0 0 3px rgba(102,126,234,0.2);
        outline: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 28px;
        border-radius: 12px;
        border: none;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102,126,234,0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(102,126,234,0.4);
    }

    .alert-danger-custom {
        background: linear-gradient(135deg, #f5576c 0%, #f093fb 100%);
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        animation: slideDown 0.4s ease;
        box-shadow: 0 4px 15px rgba(245,87,108,0.3);
        color: white;
    }

    .error-icon {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #f5576c;
        font-size: 20px;
    }

    .btn-close-custom {
        background: none;
        border: none;
        font-size: 28px;
        color: white;
        cursor: pointer;
        line-height: 1;
    }

    @keyframes slideDown {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

@endsection