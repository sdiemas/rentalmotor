<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Daftar Akun</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gradient-to-br from-gray-50 via-blue-50 to-indigo-50 flex items-center justify-center p-4">

  <div class="w-full max-w-md">
    <div class="bg-white/90 backdrop-blur-sm rounded-2xl shadow-lg border border-gray-200/60 p-6">

      <div class="mb-6 text-center">
        <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-indigo-600 text-white font-bold">RR</div>
        <h1 class="mt-3 text-2xl font-bold text-gray-900">Buat Akun Baru</h1>
        <p class="text-sm text-gray-600">Silakan lengkapi data di bawah ini.</p>
      </div>

      {{-- error messages --}}
      @if ($errors->any())
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm p-3">
          <ul class="list-disc list-inside">
            @foreach ($errors->all() as $e)
              <li>{{ $e }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
        @csrf

        <div>
          <label class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
          <input type="text" name="name" value="{{ old('name') }}"
                 class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                 placeholder="Nama kamu" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" value="{{ old('email') }}"
                 class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                 placeholder="nama@email.com" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">No. Telepon</label>
          <input type="text" name="no_telepon" value="{{ old('no_telepon') }}"
                 class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                 placeholder="08xxxxxxxxxx" required>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
          <div>
            <label class="block text-sm font-medium text-gray-700">Password</label>
            <input type="password" name="password"
                   class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                   placeholder="Minimal 8 karakter" required>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                   placeholder="Ulangi password" required>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Daftar sebagai</label>
          <select name="role"
                  class="mt-1 w-full border rounded-xl p-3 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
            <option value="penyewa" {{ old('role','penyewa')==='penyewa' ? 'selected' : '' }}>Penyewa</option>
            <option value="pemilik" {{ old('role')==='pemilik' ? 'selected' : '' }}>Pemilik</option>
          </select>
          <p class="text-xs text-gray-500 mt-1">Akun <b>admin</b> tidak bisa daftar dari sini (dibuat oleh admin).</p>
        </div>

        <button type="submit"
                class="w-full py-3 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700 transition">
          Daftar
        </button>

        <div class="text-center text-sm text-gray-600">
          Sudah punya akun?
          <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Masuk</a>
        </div>
      </form>
    </div>
  </div>

</body>
</html>
