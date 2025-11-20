@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Edit Staff</h1>
        {{-- Back to Dashboard --}}
        <a href="{{ route('admin.dashboard') }}" class="btn btn-primary">
            ← Back to Dashboard
        </a>
    </div>

    {{-- Success Message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card shadow rounded">
        <div class="card-body">
            <form id="editStaffForm" action="{{ route('admin.staff.update', $staff->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Name --}}
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <input type="text" 
                           name="name" 
                           id="name" 
                           class="form-control @error('name') is-invalid @enderror" 
                           value="{{ old('name', $staff->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Email --}}
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email" 
                           name="email" 
                           id="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           value="{{ old('email', $staff->email) }}" 
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Phone --}}
                <div class="mb-3">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" 
                           name="phone" 
                           id="phone" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           value="{{ old('phone', $staff->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Role --}}
                <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select name="role" 
                            id="role" 
                            class="form-select @error('role') is-invalid @enderror" 
                            required>
                        <option value="admin" {{ old('role', $staff->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="staff" {{ old('role', $staff->role) === 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Birthdate --}}
                <div class="mb-3">
                    <label for="birthdate" class="form-label">Birthdate</label>
                    <input type="date" 
                           name="birthdate" 
                           id="birthdate" 
                           class="form-control @error('birthdate') is-invalid @enderror" 
                           value="{{ old('birthdate', $staff->birthdate) }}">
                    @error('birthdate')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Age (auto from birthdate) --}}
                <div class="mb-3">
                    <label for="age" class="form-label">Age</label>
                    <input type="text" 
                           name="age" 
                           id="age" 
                           class="form-control" 
                           value="" 
                           readonly>
                </div>

                {{-- Gender --}}
                <div class="mb-3">
                    <label for="gender" class="form-label">Gender</label>
                    <select name="gender" 
                            id="gender" 
                            class="form-select @error('gender') is-invalid @enderror">
                        <option value="Male" {{ old('gender', $staff->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                        <option value="Female" {{ old('gender', $staff->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                    </select>
                    @error('gender')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Address --}}
                <div class="mb-3">
                    <label for="street" class="form-label">Street</label>
                    <input type="text" name="street" id="street" class="form-control" value="{{ old('street', $staff->street) }}">
                </div>

                <div class="mb-3">
                    <label for="city" class="form-label">City</label>
                    <input type="text" name="city" id="city" class="form-control" value="{{ old('city', $staff->city) }}">
                </div>

                <div class="mb-3">
                    <label for="region" class="form-label">Region</label>
                    <input type="text" name="region" id="region" class="form-control" value="{{ old('region', $staff->region) }}">
                </div>

                <div class="mb-3">
                    <label for="zip_code" class="form-label">Zip Code</label>
                    <input type="text" name="zip_code" id="zip_code" class="form-control" value="{{ old('zip_code', $staff->zip_code) }}">
                </div>

                {{-- Save Button --}}
                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.staff_list') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-success">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function calculateAge(birthdate) {
        const birthDate = new Date(birthdate);
        if (!isNaN(birthDate)) {
            const today = new Date();
            let age = today.getFullYear() - birthDate.getFullYear();
            const m = today.getMonth() - birthDate.getMonth();
            if (m < 0 || (m === 0 && today.getDate() < birthDate.getDate())) {
                age--;
            }
            return age;
        }
        return '';
    }

    // Auto-calculate when birthdate changes
    document.getElementById('birthdate').addEventListener('change', function() {
        document.getElementById('age').value = calculateAge(this.value);
    });

    // Pre-fill age from DB birthdate on page load
    window.addEventListener('DOMContentLoaded', function() {
        const birthdate = document.getElementById('birthdate').value;
        if (birthdate) {
            document.getElementById('age').value = calculateAge(birthdate);
        }
    });

    // Clear all fields if update was successful
    @if(session('success'))
        document.getElementById('editStaffForm').reset();
        document.getElementById('age').value = '';
    @endif
</script>
@endsection
