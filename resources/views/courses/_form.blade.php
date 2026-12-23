@if ($errors->any())
    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
        <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="name" name="name" value="{{ old('name', $course->name ?? '') }}" required>
    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="description">Description</label>
    <textarea class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="description" name="description" rows="4">{{ old('description', $course->description ?? '') }}</textarea>
    @error('description')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="duration">Duration (hours)</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration ?? '') }}" required>
    @error('duration')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="fee">Fee</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" required>
    @error('fee')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="difficulty">Difficulty</label>
    <select class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="difficulty" name="difficulty" required>
        @foreach (['Easy', 'Medium', 'Hard'] as $difficulty)
            <option value="{{ $difficulty }}" @selected(old('difficulty', $course->difficulty ?? '') === $difficulty)>{{ $difficulty }}</option>
        @endforeach
    </select>
    @error('difficulty')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-6">
    <input name="is_active" type="hidden" value="0">
    <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700"><input class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" name="is_active" type="checkbox" value="1" @checked(old('is_active', $course->is_active ?? true))> Active</label>
    @error('is_active')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" type="submit">{{ $submitLabel }}</button>
