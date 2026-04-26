<x-app-layout>
    <x-slot name="header">
        <h2 class="font-extrabold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('messages.edit_user') ?? 'Edit User' }}: {{ $user->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-3xl border border-gray-100 p-8">
                <form action="{{ route('users.update', $user) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="space-y-6">
                        <div>
                            <label for="name" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">{{ __('messages.name') }}</label>
                            <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold" required>
                            @error('name') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold" required>
                            @error('email') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="role" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Role</label>
                            <select name="role" id="role" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold" required>
                                <option value="seller" {{ old('role', $user->role) == 'seller' ? 'selected' : '' }}>Seller</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                            @error('role') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>

                        <div class="bg-gray-50 p-6 rounded-2xl border border-gray-100">
                            <p class="text-xs font-bold text-gray-400 uppercase tracking-wider mb-4 italic italic">Leave blank if you don't want to change the password.</p>
                            
                            <div class="space-y-4">
                                <div>
                                    <label for="password" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">New Password (Optional)</label>
                                    <input type="password" name="password" id="password" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                                    @error('password') <p class="mt-1 text-xs text-red-500">{{ $message }}</p> @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation" class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Confirm New Password</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="block w-full border-gray-200 rounded-xl shadow-sm focus:ring-indigo-500 focus:border-indigo-500 font-bold">
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-6 pt-4">
                            <a href="{{ route('users.index') }}" class="text-xs font-black uppercase text-gray-400 hover:text-gray-600 transition-colors">
                                {{ __('messages.cancel') }}
                            </a>
                            <button type="submit" class="inline-flex items-center px-10 py-4 bg-indigo-600 border border-transparent rounded-2xl font-bold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 shadow-lg shadow-indigo-200 transition duration-150">
                                {{ __('messages.update') }}
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
