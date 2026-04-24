<div class="mt-8">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 max-w-xl mx-auto ring-1 ring-gray-950/5 dark:ring-white/10">
        <h2 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Ubah Password</h2>
        <form action="{{ route('update.password') ?? '#' }}" method="POST">
            @csrf
            <div class="mb-4">
                <label for="new_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password Baru</label>
                <input type="password" name="new_password" id="new_password" 
                       class="w-full rounded-lg border-none shadow-sm ring-1 ring-inset ring-gray-300 focus:ring-2 focus:ring-inset focus:ring-primary-600 dark:bg-white/5 dark:ring-white/20 dark:text-white dark:focus:ring-primary-500 @error('new_password') ring-danger-500 @enderror" 
                       placeholder="Minimal 5 karakter">
                
                @error('new_password')
                    <p class="mt-2 text-sm text-danger-600">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="fi-btn bg-primary-600 px-4 py-2 rounded-lg text-sm font-semibold text-white hover:bg-primary-500 shadow-sm ring-1 ring-inset ring-primary-600 focus:ring-2 focus:ring-offset-2 focus:ring-primary-600">
                Simpan Perubahan
            </button>
        </form>
    </div>
</div>
