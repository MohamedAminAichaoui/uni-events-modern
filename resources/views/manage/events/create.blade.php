@extends('layouts.app')
@section('title', 'New event')

@section('content')
<h1 class="text-3xl font-bold mb-6">New event</h1>
<<<<<<< HEAD
<form method="POST" action="{{ route('manage.events.store') }}" enctype="multipart/form-data" class="bg-white rounded-lg shadow-sm p-6 space-y-6">
=======
<form method="POST" action="{{ route('manage.events.store') }}" class="bg-white rounded-lg shadow-sm p-6 space-y-6">
>>>>>>> cd7b006f4296d15abf02673323cd3111028d8ab2
    @csrf
    @include('manage.events._form')
    <div class="flex gap-3">
        <button class="bg-indigo-600 text-white rounded px-4 py-2 hover:bg-indigo-700">Create event</button>
        <a href="{{ route('manage.events.index') }}" class="px-4 py-2 text-slate-600 hover:underline">Cancel</a>
    </div>
</form>
@endsection
