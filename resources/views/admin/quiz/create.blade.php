@extends('admin.layouts.app', ['title' => 'Tambah Soal'])

@section('content')
<form method="POST" action="{{ route('admin.quiz.store') }}" class="bg-white border rounded-2xl shadow-sm p-6 space-y-5 max-w-4xl">
    @php $quiz = null; @endphp
    @include('admin.quiz._form')
    <div class="flex items-center gap-3 pt-2">
        <button class="px-6 py-2.5 rounded-lg bg-blue-700 text-white font-bold hover:bg-blue-800 transition">Simpan Soal</button>
        <a href="{{ route('admin.quiz.index') }}" class="text-sm text-slate-500 hover:text-slate-800">Batal</a>
    </div>
</form>
@endsection
