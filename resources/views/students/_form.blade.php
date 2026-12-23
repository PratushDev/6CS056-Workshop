@if ($errors->any())
    <div class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
        <ul class="list-disc space-y-1 pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="name">Name</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="name" name="name" value="{{ old('name', $student->name ?? '') }}" required>
    @error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="email">Email</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="email" name="email" type="email" value="{{ old('email', $student->email ?? '') }}" required>
    @error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="phone">Phone</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="phone" name="phone" value="{{ old('phone', $student->phone ?? '') }}" required>
    @error('phone')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-5">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="address">Address</label>
    <textarea class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="address" name="address" rows="4">{{ old('address', $student->address ?? '') }}</textarea>
    @error('address')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<div class="mb-6">
    <label class="mb-2 block text-sm font-medium text-gray-700" for="date_of_birth">Date of birth</label>
    <input class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-gray-900 focus:border-blue-500 focus:ring-2 focus:ring-blue-500" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', isset($student) ? $student->date_of_birth?->format('Y-m-d') : '') }}">
    @error('date_of_birth')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror
</div>
<button class="cursor-pointer rounded-md bg-blue-600 px-4 py-2.5 font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2" type="submit">{{ $submitLabel }}</button>
