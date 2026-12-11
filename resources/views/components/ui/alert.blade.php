@if (session('success'))
    <p role="status" class="card mb-4 bg-green-100!">{{ session('success') }}</p>
@endif
@if ($errors->any())
    <p role="alert" class="card mb-4 bg-red-100!">{{ $errors->first() }}</p>
@endif
