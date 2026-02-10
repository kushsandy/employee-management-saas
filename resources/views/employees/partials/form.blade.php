<div class="mb-3">
    <label class="form-label">Company</label>
    <select name="company_id"
            class="form-select @error('company_id') is-invalid @enderror">
        <option value="">Select Company</option>

        @foreach($companies as $company)
            <option value="{{ $company->id }}"
                {{ old('company_id', $employee->company_id ?? '') == $company->id ? 'selected' : '' }}>
                {{ $company->name }}
            </option>
        @endforeach
    </select>

    @error('company_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label">Name</label>
    <input type="text" name="name"
           class="form-control @error('name') is-invalid @enderror"
           value="{{ old('name', $employee->name ?? '') }}">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Email</label>
    <input type="email" name="email"
           class="form-control @error('email') is-invalid @enderror"
           value="{{ old('email', $employee->email ?? '') }}">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Department</label>
    <input type="text" name="department"
           class="form-control @error('department') is-invalid @enderror"
           value="{{ old('department', $employee->department ?? '') }}">
    @error('department') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Date of Joining</label>
    <input type="date" name="date_of_joining"
           class="form-control @error('date_of_joining') is-invalid @enderror"
           value="{{ old('date_of_joining', $employee->date_of_joining ?? '') }}">
    @error('date_of_joining') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status"
            class="form-select @error('status') is-invalid @enderror">
        <option value="active"
            {{ old('status', $employee->status ?? '') === 'active' ? 'selected' : '' }}>
            Active
        </option>
        <option value="inactive"
            {{ old('status', $employee->status ?? '') === 'inactive' ? 'selected' : '' }}>
            Inactive
        </option>
    </select>
    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>
