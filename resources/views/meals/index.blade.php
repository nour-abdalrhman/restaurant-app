@extends('layouts.admin-layout')
@section('title', 'Meals')
@section('content')

<div class="container mt-5">

    <div class="d-flex justify-content-between align-items-center mb-5">
        <div>
            <h2 class="fw-bold mb-1" style="color: #667eea;">Meals</h2>
            <p class="text-muted">Manage your restaurant meals</p>
        </div>
        <a href="{{ route('meals.create') }}" class="btn-add">
            <i class="bi bi-plus-circle me-2"></i> Add New Meal
        </a>
    </div>

    @if(session('success'))
        <div class="alert-success-custom">
            <div class="d-flex align-items-center">
                <div class="success-icon me-3">✓</div>
                <div>{{ session('success') }}</div>
            </div>
            <button type="button" class="btn-close-custom" data-bs-dismiss="alert">×</button>
        </div>
    @endif

    <div class="row g-4">
        @forelse($meals as $meal)
            <div class="col-md-4">
                <div class="meal-card">
                    @if($meal->image)
                        <img src="{{ asset('storage/' . $meal->image) }}" class="meal-img" alt="{{ $meal->name }}">
                    @endif
                    <div class="card-header-gradient"></div>
                    <div class="card-content">
                        <h5 class="meal-name">{{ $meal->name }}</h5>
                        <p class="meal-category">Category: {{ $meal->category->name }}</p>
                        <p class="meal-price">${{ number_format($meal->price,2) }}</p>
                        <div class="meal-actions">
                            <a href="{{ route('meals.edit', $meal) }}" class="btn-edit">
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('meals.destroy', $meal) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete" onclick="return confirm('Are you sure?')">
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <h4>No meals yet</h4>
                    <p>Start by creating your first meal</p>
                </div>
            </div>
        @endforelse
    </div>

</div>

<style>
    .btn-add {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 12px 28px;
        border-radius: 12px;
        border: none;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }

    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(102, 126, 234, 0.4);
        color: white;
    }

    .alert-success-custom {
        background: linear-gradient(135deg, #84fab0 0%, #8fd3f4 100%);
        padding: 16px 24px;
        border-radius: 12px;
        margin-bottom: 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        animation: slideDown 0.4s ease;
        box-shadow: 0 4px 15px rgba(132, 250, 176, 0.3);
    }

    .success-icon {
        width: 40px;
        height: 40px;
        background: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        color: #10b981;
        font-size: 20px;
    }

    .btn-close-custom {
        background: none;
        border: none;
        font-size: 28px;
        color: #155724;
        cursor: pointer;
        line-height: 1;
    }

    .meal-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        height: 100%;
    }

    .meal-card:hover {
        transform: translateY(-12px) scale(1.02);
        box-shadow: 0 20px 50px rgba(102, 126, 234, 0.25);
    }

    .meal-img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .card-header-gradient {
        height: 6px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }

    .card-content {
        padding: 30px;
        text-align: center;
    }

    .meal-name {
        color: #1e293b;
        font-weight: 700;
        font-size: 22px;
        margin-bottom: 8px;
        margin-top: 10px;
    }

    .meal-category {
        color: #64748b;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .meal-price {
        color: #10b981;
        font-weight: 700;
        font-size: 18px;
        margin-bottom: 20px;
    }

    .meal-actions {
        display: flex;
        gap: 12px;
        justify-content: center;
    }

    .btn-edit, .btn-delete {
        flex: 1;
        padding: 10px 20px;
        border-radius: 10px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        text-decoration: none;
        display: inline-block;
    }

    .btn-edit {
        background: linear-gradient(135deg, #fbc2eb 0%, #a6c1ee 100%);
        color: #333;
    }

    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(166, 193, 238, 0.4);
    }

    .btn-delete {
        background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        color: white;
    }

    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 87, 108, 0.4);
    }

    .empty-state {
        text-align: center;
        padding: 80px 20px;
        background: white;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    .empty-state h4 {
        color: #1e293b;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .empty-state p {
        color: #64748b;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

@endsection