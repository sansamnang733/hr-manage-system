@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <h4 class="mb-3">Employee / Create</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('employee.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Department → Position --}}
        <div class="card mb-3">
            <div class="card-header bg-light fw-bold">
                Department ➜ Position
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label">Department</label>
                    <select name="department" class="form-select">
                        <option value="">-- Choose Department --</option>
                        <option value="HR-Admin">HR-Admin</option>
                    </select>
                </div> 

                <div class="mb-3">
                    <label class="form-label">Position</label>
                    <input type="text" name="position" class="form-control" placeholder="Position">
                </div>

                <div class="mb-3">
                    <label class="form-label">Employee (Optional)</label>
                    <select class="form-select">
                        <option value="">-- Choose Employee --</option>
                    </select>
                </div>
            </div>
        </div>

        {{-- Employee Info --}}
        <div class="card">
            <div class="card-header bg-info text-white fw-bold">
                Fill Employee Info
            </div>
            <div class="card-body row g-3">

                <div class="col-md-6">
                    <label class="form-label">Employee Code *</label>
                    <input type="text" name="employee_code" class="form-control" required>

                    <label class="form-label mt-3">Gender *</label><br>
                    <input type="radio" name="gender" value="Male" checked> Male
                    <input type="radio" name="gender" value="Female" class="ms-3"> Female

                    <label class="form-label mt-3">Nationality</label>
                    <input type="text" name="nationality" class="form-control">

                    <label class="form-label mt-3">Employee Type *</label>
                    <select name="employee_type" class="form-select" required>
                        <option value="Full_time">Full-Time</option>
                        <option value="Part_time">Part-Time</option>
                        <option value="Contract">Contract</option>
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Full Name *</label>
                    <input type="text" name="full_name" class="form-control" required>

                    <label class="form-label mt-3">Date of Birth *</label>
                    <input type="date" name="dob" class="form-control" required>

                    <label class="form-label mt-3">Email *</label>
                    <input type="email" name="email" class="form-control" required>

                    <label class="form-label mt-3">Status *</label><br>
                    <input type="radio" name="status" value="Active" checked> Active
                    <input type="radio" name="status" value="Inactive" class="ms-3"> Inactive
                    <input type="radio" name="status" value="Terminated" class="ms-3"> Terminated
                </div>

                <div class="col-12">
                    <label class="form-label mt-3">Address</label>
                    <textarea name="address" class="form-control"></textarea>
                </div>

                <div class="col-12">
                    <label class="form-label mt-3">Profile Image</label>
                    <input type="file" name="profile" class="form-control">
                </div>
            </div>

            <div class="card-footer text-end">
                <button type="submit" class="btn btn-primary px-5">Submit</button>
            </div>
        </div>
    </form>
</div>
@endsection
