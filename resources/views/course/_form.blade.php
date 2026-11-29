
@csrf

<x-form-input name="name" label="Course Name" :value="$course->name ?? ''" />

<x-form-textarea name="description" label="Description" :value="$course->description ?? ''" />

<x-form-input name="duration" label="Duration (Weeks)" type="number" :value="$course->duration ?? ''" />

<x-form-input name="fee" label="Course Fee" type="number" :value="$course->fee ?? ''" />

<div class="form-group">
    <label for="difficulty">Difficulty</label>
    <select name="difficulty" id="difficulty" class="form-control">
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" @selected(old('difficulty', $course->difficulty ?? '') == $level)>
                {{ $level }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>
        <input type="checkbox" name="is_active" value="1"
            @checked(old('is_active', $course->is_active ?? false))>
        Active Course
    </label>
</div>

<button type="submit" class="btn btn-primary">
    {{ isset($course) ? 'Update Course' : 'Create Course' }}
</button>
