@extends('layouts.app')

@section('title', 'My Medical Info')

@section('content')
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="container mt-5">
    <div class="card shadow-lg border-0">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0"><i class="fas fa-notes-medical me-2"></i> My Medical Information</h3>
            <button class="btn btn-light btn-sm" id="toggleEdit">
                <i class="fas fa-edit"></i> Edit
            </button>
        </div>

        <div class="card-body">
            {{-- View Mode --}}
            <div id="viewSection">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-venus-mars me-2"></i> Gender</h6>
                        <p>{{ $medicalProfile?->gender ?? 'Not specified' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-birthday-cake me-2"></i> Age</h6>
                        <p>{{ $medicalProfile?->age ?? 'Not specified' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-tint me-2"></i> Blood Group</h6>
                        <p>{{ $medicalProfile?->blood_group ?? 'Not specified' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-allergies me-2"></i> Allergies</h6>
                        <p>{{ $medicalProfile?->allergies ?? 'None reported' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-heartbeat me-2"></i> Chronic Conditions</h6>
                        <p>{{ $medicalProfile?->chronic_conditions ?? 'None reported' }}</p>
                    </div>
                    <div class="col-md-6 mb-3">
                        <h6><i class="fas fa-pills me-2"></i> Medications</h6>
                        <p>{{ $medicalProfile?->medications ?? 'No current medications' }}</p>
                    </div>
                </div>

                <div class="alert alert-warning mt-4">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Emergency Contact:</strong>
                    {{ $medicalProfile?->emergency_contact ?? 'Not specified' }}
                </div>
            </div>

            {{-- Edit Mode --}}
            <div id="editSection" style="display: none;">
                <form method="POST" action="{{ route('medical-profiles.update', $medicalProfile?->id) }}">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Gender</label>
                            <select name="gender" class="form-control">
                                <option value="" disabled {{ !$medicalProfile?->gender ? 'selected' : '' }}>Select Gender</option>
                                <option value="Male" {{ $medicalProfile?->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                <option value="Female" {{ $medicalProfile?->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                <option value="Other" {{ $medicalProfile?->gender == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label class="form-label">Age</label>
                            <input type="number" name="age" class="form-control" value="{{ $medicalProfile?->age }}">
                        </div>

                        {{-- Autocomplete Blood Group --}}
                        <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">Blood Group</label>
                            <input type="text" id="bloodGroupInput" name="blood_group"
                                   class="form-control" autocomplete="off"
                                   value="{{ $medicalProfile?->blood_group }}">
                            <div id="bloodGroupSuggestions" class="list-group position-absolute w-100 shadow-sm"
                                 style="z-index:1000; display:none; max-height:200px; overflow-y:auto;"></div>
                        </div>

                        {{-- Autocomplete Allergies --}}
                        <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">Allergies</label>
                            <input type="text" id="allergiesInput" name="allergies"
                                   class="form-control" autocomplete="off"
                                   value="{{ $medicalProfile?->allergies }}">
                            <div id="allergySuggestionsBox" class="list-group position-absolute w-100 shadow-sm"
                                 style="z-index:1000; display:none; max-height:200px; overflow-y:auto;"></div>
                        </div>

                        {{-- Autocomplete Chronic Conditions --}}
                        <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">Chronic Conditions</label>
                            <input type="text" id="chronicInput" name="chronic_conditions"
                                   class="form-control" autocomplete="off"
                                   value="{{ $medicalProfile?->chronic_conditions }}">
                            <div id="chronicSuggestionsBox" class="list-group position-absolute w-100 shadow-sm"
                                 style="z-index:1000; display:none; max-height:200px; overflow-y:auto;"></div>
                        </div>

                        {{-- Autocomplete Medications --}}
                        <div class="col-md-6 mb-3 position-relative">
                            <label class="form-label">Medications</label>
                            <input type="text" id="medicationsInput" name="medications"
                                   class="form-control" autocomplete="off"
                                   value="{{ $medicalProfile?->medications }}">
                            <div id="medicationSuggestionsBox" class="list-group position-absolute w-100 shadow-sm"
                                 style="z-index:1000; display:none; max-height:200px; overflow-y:auto;"></div>
                        </div>

                        <div class="col-md-12 mb-3">
                            <label class="form-label">Emergency Contact</label>
                            <input type="text" name="emergency_contact" class="form-control"
                                   value="{{ $medicalProfile?->emergency_contact }}">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary me-2" id="cancelEdit">Cancel</button>
                        <button type="submit" class="btn btn-success">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- JS for toggle + autocomplete --}}
<script>
    const toggleBtn = document.getElementById('toggleEdit');
    const viewSection = document.getElementById('viewSection');
    const editSection = document.getElementById('editSection');
    const cancelBtn = document.getElementById('cancelEdit');

    toggleBtn.addEventListener('click', () => {
        viewSection.style.display = 'none';
        editSection.style.display = 'block';
    });

    cancelBtn.addEventListener('click', () => {
        editSection.style.display = 'none';
        viewSection.style.display = 'block';
    });

    // ===== Autocomplete Helper Function =====
    function setupAutocomplete(inputId, boxId, suggestions) {
        const input = document.getElementById(inputId);
        const box = document.getElementById(boxId);

        input.addEventListener("input", function() {
            const query = this.value.toLowerCase();
            box.innerHTML = "";

            if (query.length > 0) {
                const filtered = suggestions.filter(item =>
                    item.toLowerCase().includes(query)
                );

                if (filtered.length > 0) {
                    filtered.forEach(item => {
                        const option = document.createElement("button");
                        option.type = "button";
                        option.className = "list-group-item list-group-item-action";
                        option.textContent = item;

                        option.onclick = () => {
                            input.value = item;
                            box.style.display = "none";
                        };

                        box.appendChild(option);
                    });
                    box.style.display = "block";
                } else {
                    box.style.display = "none";
                }
            } else {
                box.style.display = "none";
            }
        });

        document.addEventListener("click", function(e) {
            if (!input.contains(e.target) && !box.contains(e.target)) {
                box.style.display = "none";
            }
        });
    }

    // ===== Static Suggestions =====
    const bloodGroups = ["A+", "A-", "B+", "B-", "O+", "O-", "AB+", "AB-"];
    const allergySuggestions = ["Peanuts", "Dust", "Pollen", "Seafood", "Penicillin", "Milk", "Eggs", "Latex", "Insect Bites"];
    const chronicConditions = ["Diabetes", "Hypertension", "Asthma", "Heart Disease", "Arthritis", "Kidney Disease"];
    const medications = ["Paracetamol", "Ibuprofen", "Metformin", "Insulin", "Atorvastatin", "Amoxicillin"];

    // ===== Initialize Autocomplete =====
    setupAutocomplete("bloodGroupInput", "bloodGroupSuggestions", bloodGroups);
    setupAutocomplete("allergiesInput", "allergySuggestionsBox", allergySuggestions);
    setupAutocomplete("chronicInput", "chronicSuggestionsBox", chronicConditions);
    setupAutocomplete("medicationsInput", "medicationSuggestionsBox", medications);
</script>

@push('styles')
<style>
    .card { border-radius: 1rem; overflow: hidden; }
    .card-header { border-bottom: none; font-weight: 600; font-size: 1.2rem; }
    .form-label { font-weight: 600; color: #333; }
    .form-control {
        border-radius: 0.5rem;
        border: 1px solid #ddd;
        padding: 10px;
        transition: all 0.2s ease-in-out;
    }
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, .25);
    }
    .btn { border-radius: 0.5rem; font-weight: 500; }
    .btn-success { background-color: #28a745; border: none; }
    .list-group-item { cursor: pointer; }
    .list-group-item:hover { background-color: #0d6efd; color: #fff; }
</style>
@endpush
@endsection
