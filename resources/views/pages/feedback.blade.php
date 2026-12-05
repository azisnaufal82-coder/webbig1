@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    
    <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-8 sm:p-12">
        
        <div class="mb-8">
            <div class="text-sm text-blue-600 font-medium mb-4">
                <a href="/" class="hover:underline">Beranda</a> <span class="text-gray-400 mx-2">/</span> Feedback
            </div>
            <h1 class="text-4xl font-extrabold text-gray-900 mb-3">Kirim Feedback</h1>
            <p class="text-gray-500 text-lg">Bantu kami membuat GeoEdu BIG menjadi lebih baik lagi dengan memberikan saran, kritik, atau melaporkan kendala.</p>
        </div>

        @if(session('success'))
        <div class="bg-green-50 border border-green-200 p-4 mb-8 rounded-xl flex items-center">
            <svg class="h-6 w-6 text-green-500 mr-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <p class="text-green-700 font-medium">{{ session('success') }}</p>
        </div>
        @endif

        <form method="POST" action="{{ route('feedback.store') }}" class="space-y-8">
            @csrf

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                    <input type="text" name="nama" required maxlength="100"
                           value="{{ auth()->check() ? auth()->user()->name : old('nama') }}"
                           class="w-full border rounded-xl p-3.5 focus:outline-none {{ auth()->check() ? 'border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed' : 'border-gray-300 focus:ring-2 focus:ring-blue-600' }} @error('nama') border-red-500 @enderror"
                           @auth readonly @endauth>
                    @error('nama') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Email</label>
                    <input type="email" name="email" maxlength="150"
                           value="{{ auth()->check() ? auth()->user()->email : old('email') }}"
                           class="w-full border rounded-xl p-3.5 focus:outline-none {{ auth()->check() ? 'border-gray-200 bg-gray-50 text-gray-500 cursor-not-allowed' : 'border-gray-300 focus:ring-2 focus:ring-blue-600' }} @error('email') border-red-500 @enderror"
                           @auth readonly @endauth placeholder="opsional, agar bisa kami balas">
                    @error('email') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Subjek Pesan <span class="text-red-500">*</span></label>
                    <input type="text" name="subjek" value="{{ old('subjek') }}" class="w-full border border-gray-300 rounded-xl p-3.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-colors @error('subjek') border-red-500 @enderror" placeholder="Contoh: Fitur Peta Error" required>
                    @error('subjek') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Kategori Feedback</label>
                    <select name="tipe" class="w-full border border-gray-300 rounded-xl p-3.5 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 bg-white">
                        <option value="Saran" {{ old('tipe') == 'Saran' ? 'selected' : '' }}>💡 Saran & Masukan</option>
                        <option value="Kritik" {{ old('tipe') == 'Kritik' ? 'selected' : '' }}>📝 Kritik</option>
                        <option value="Pertanyaan" {{ old('tipe') == 'Pertanyaan' ? 'selected' : '' }}>❓ Pertanyaan</option>
                        <option value="Bug" {{ old('tipe') == 'Bug' ? 'selected' : '' }}>🐛 Lapor Kendala/Error</option>
                    </select>
                    @error('tipe') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Penilaian Anda untuk web ini</label>
                <div class="flex flex-wrap items-center gap-6">
                    @for($i = 1; $i <= 5; $i++)
                    <label class="flex items-center cursor-pointer group p-2 border border-transparent hover:bg-gray-50 rounded-lg transition-colors">
                        <input type="radio" name="rating" value="{{ $i }}" {{ old('rating') == $i ? 'checked' : '' }} class="h-5 w-5 text-blue-600 focus:ring-blue-600 border-gray-300">
                        <span class="ml-2 text-gray-700 group-hover:text-blue-600 font-medium text-lg">{{ $i }} ⭐</span>
                    </label>
                    @endfor
                </div>
                @error('rating') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Detail Pesan <span class="text-red-500">*</span></label>
                <textarea name="pesan" rows="6" class="w-full border border-gray-300 rounded-xl p-4 focus:ring-2 focus:ring-blue-600 focus:border-blue-600 transition-colors text-gray-800 @error('pesan') border-red-500 @enderror" placeholder="Tuliskan secara detail pesan yang ingin Anda sampaikan di sini..." required>{{ old('pesan') }}</textarea>
                @error('pesan') <p class="text-red-500 text-sm mt-1.5">{{ $message }}</p> @enderror
            </div>

            <div class="pt-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-8 rounded-xl shadow-md transition-all duration-200 flex items-center justify-center sm:w-auto w-full">
                    Kirim Feedback
                    <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection