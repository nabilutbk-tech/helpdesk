<section>
    <header>
        <h2 class="text-lg font-bold text-slate-900 dark:text-white">
            Informasi Profil & Akademik
        </h2>
        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
            Perbarui informasi akun dan data akademik Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <x-input-label for="name" value="Nama Lengkap" class="dark:text-slate-300" />
                <x-text-input id="name" name="name" type="text" class="mt-1 block w-full dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-blue-500" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                <x-input-error class="mt-2" :messages="$errors->get('name')" />
            </div>

            <div>
                <x-input-label for="email" value="Email" class="dark:text-slate-300" />
                <x-text-input id="email" name="email" type="email" class="mt-1 block w-full dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-blue-500" :value="old('email', $user->email)" required autocomplete="username" />
                <x-input-error class="mt-2" :messages="$errors->get('email')" />
            </div>

            <div>
                <x-input-label for="nim" value="NIM" class="dark:text-slate-300" />
                <x-text-input id="nim" name="nim" type="text" class="mt-1 block w-full dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-blue-500" :value="old('nim', $user->nim)" placeholder="Contoh: 42240200" />
                <x-input-error class="mt-2" :messages="$errors->get('nim')" />
            </div>

            <div>
                <x-input-label for="kelas" value="Kelas" class="dark:text-slate-300" />
                <x-text-input id="kelas" name="kelas" type="text" class="mt-1 block w-full dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-blue-500" :value="old('kelas', $user->kelas)" placeholder="Contoh: TI-4A" />
                <x-input-error class="mt-2" :messages="$errors->get('kelas')" />
            </div>

            <div>
                <x-input-label for="jurusan" value="Jurusan" class="dark:text-slate-300" />
                <select id="jurusan" name="jurusan" class="mt-1 block w-full border-gray-300 dark:border-slate-700 dark:bg-slate-900 dark:text-white focus:border-blue-500 focus:ring-blue-500 rounded-md shadow-sm">
                    <option value="" disabled {{ old('jurusan', $user->jurusan) ? '' : 'selected' }}>Pilih Jurusan...</option>
                    <option value="Teknik Informatika" {{ old('jurusan', $user->jurusan) == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                    <option value="Sistem Informasi" {{ old('jurusan', $user->jurusan) == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                    <option value="Rekayasa Perangkat Lunak" {{ old('jurusan', $user->jurusan) == 'Rekayasa Perangkat Lunak' ? 'selected' : '' }}>Rekayasa Perangkat Lunak</option>
                </select>
                <x-input-error class="mt-2" :messages="$errors->get('jurusan')" />
            </div>

            <div>
                <x-input-label for="angkatan" value="Tahun Angkatan" class="dark:text-slate-300" />
                <x-text-input id="angkatan" name="angkatan" type="text" class="mt-1 block w-full dark:bg-slate-900 dark:border-slate-700 dark:text-white focus:ring-blue-500" :value="old('angkatan', $user->angkatan)" placeholder="Contoh: 2024" />
                <x-input-error class="mt-2" :messages="$errors->get('angkatan')" />
            </div>
        </div>

        <div class="flex items-center gap-4 pt-4 border-t border-slate-200 dark:border-slate-700 mt-6">
            <x-primary-button class="bg-blue-600 hover:bg-blue-700 text-white rounded-lg px-6 py-2">
                Simpan Perubahan
            </x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-green-600 dark:text-green-400 font-medium">
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>