
@csrf

<x-form-input name="name" label="Student Name" :value="$student->name ?? ''" />

<x-form-input name="email" label="Email" type="email" :value="$student->email ?? ''" />

<x-form-input name="phone" label="Phone" :value="$student->phone ?? ''" />

<x-form-textarea name="address" label="Address" :value="$student->address ?? ''" />

<x-form-input name="date_of_birth" label="Date of Birth" type="date" :value="$student->date_of_birth ?? ''" />

<button type="submit" class="btn btn-primary">
    {{ isset($student) ? 'Update Student' : 'Create Student' }}
</button>
