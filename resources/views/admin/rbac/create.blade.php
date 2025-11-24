@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4 max-w-3xl">
    <h1 class="text-2xl font-semibold mb-4">Créer un rôle</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-800 border border-red-300 p-3 rounded mb-4">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.rbac.store') }}" class="bg-white p-4 shadow rounded">
        @csrf
        <div class="mb-4">
            <label class="block mb-1 font-medium">Nom du rôle</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required />
        </div>
        <div class="mb-4">
            <label class="block mb-2 font-medium">Permissions</label>
            <div class="grid grid-cols-2 gap-2 max-h-80 overflow-auto">
                @foreach($permissions as $perm)
                    <label class="flex items-center gap-2">
                        <input type="checkbox" name="permissions[]" value="{{ $perm->name }}" />
                        <span>{{ $perm->name }}</span>
                    </label>
                @endforeach
            </div>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Enregistrer</button>
            <a href="{{ route('admin.rbac.index') }}" class="bg-gray-200 px-4 py-2 rounded">Annuler</a>
        </div>
    </form>
</div>
@endsection
