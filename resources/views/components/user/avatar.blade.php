@if(isset($user) && $user->exists)  {{-- Tambahkan $user->exists untuk memastikan user benar-benar ada di DB --}}
    <a href="{{ route('profile', $user->id) }}" class="flex mr-3 items-center text-sm text-center transition border-2 border-transparent rounded-full focus:outline-none">
        <img {{ $attributes->merge(['class' => 'object-cover w-10 h-10 rounded-full' ]) }} src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}" />
        <span class="mt-2 text-sm ml-2 pb-1 text-gray-700">{{ $user->name }}</span>
    </a>
@else
    <span class="inline-flex rounded-md">
        <button type="button" class="inline-flex items-center px-3 py-2 text-sm font-medium leading-4 text-gray-500 transition bg-white border border-transparent rounded-md hover:text-gray-700 focus:outline-none">
            {{ Auth::user() ? Auth::user()->name : 'Guest' }}
        </button>
    </span>
@endif