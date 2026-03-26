@extends('layouts.app')
@section('title', 'Report Incident')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('user.dashboard')],
    ['label' => 'Incidents', 'url' => route('user.incidents.index')],
    ['label' => 'Report New', 'url' => '#']
]" />

<div class="row mt-4">
    <div class="col-lg-8">
        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('user.incidents.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="title" class="form-label fw-bold">Incident Title <span class="text-danger">*</span></label>
                        <input type="text" name="title" id="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title') }}" required>
                        @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="category" class="form-label fw-bold">Category <span class="text-danger">*</span></label>
                            <select name="category" id="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Select Category</option>
                                @foreach(\App\Enums\IncidentCategory::cases() as $category)
                                    <option value="{{ $category->value }}" {{ old('category') == $category->value ? 'selected' : '' }}>{{ $category->value }}</option>
                                @endforeach
                            </select>
                            @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="priority" class="form-label fw-bold">Priority <span class="text-danger">*</span></label>
                            <select name="priority" id="priority" class="form-select @error('priority') is-invalid @enderror" required>
                                <option value="">Select Priority</option>
                                @foreach(\App\Enums\IncidentPriority::cases() as $priority)
                                    <option value="{{ $priority->value }}" {{ old('priority') == $priority->value ? 'selected' : '' }}>{{ $priority->value }}</option>
                                @endforeach
                            </select>
                            @error('priority') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="incident_date" class="form-label fw-bold">Date of Incident <span class="text-danger">*</span></label>
                        <input type="date" name="incident_date" id="incident_date" class="form-control @error('incident_date') is-invalid @enderror" value="{{ old('incident_date', date('Y-m-d')) }}" required>
                        @error('incident_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label fw-bold">Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description') }}</textarea>
                        @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-5">
                        <label for="evidence" class="form-label fw-bold">Evidence File (Optional)</label>
                        <input type="file" name="evidence" id="evidence" class="form-control @error('evidence') is-invalid @enderror" accept=".jpg,.jpeg,.png,.pdf">
                        <div class="form-text">Max size: 5MB. Formats: JPG, PNG, PDF.</div>
                        @error('evidence') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('user.incidents.index') }}" class="btn btn-light fw-medium">Cancel</a>
                        <button type="submit" class="btn btn-primary fw-bold px-4">Submit Report</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
