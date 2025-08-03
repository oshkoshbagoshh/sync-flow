<nav class="bg-white shadow dark:bg-gray-800"
x-data="{
open: false,
searchQuery: '',
searchResults: [],
isSearching: false,
search() {
if (this.searchQuery.length < 2) {
this.searchResults = [];
return;
}
this.isSearching = true;

// Call Laravel backend
fetch(`/api/search?q=${this.searchQuery}`)
.then(response => response.json())
.then(data => {
this.searchResults = data;
this.isSearching = false;
})
.catch(error => {
console.error('Search error:', error);
this.isSearching = false;
});
},
clearSearch() {
this.searchQuery = '';
this.searchResults = [];
}
}">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <!-- Logo -->
            <div class="flex items-center">
                <a href="{{ route('home') }}" class="font-bold text-xl text-indigo-600 dark:text-indigo-400">
                    {{ config('app.name', 'TFN Music') }}
                </a>
            </div>

            <!-- Search Bar -->
            <x-search-bar />

            <!-- Dark Mode Toggle -->
            <x-dark-mode-toggle />

            <!-- Navigation Links -->
            <div class="hidden md:flex space-x-4">
                <x-nav-link :href="route('albums')" :active="request()->routeIs('albums')">
                    {{ __('Albums') }}
                </x-nav-link>
                <x-nav-link :href="route('tracks')" :active="request()->routeIs('tracks')">
                    {{ __('Tracks') }}
                </x-nav-link>
                <x-nav-link :href="route('artists')" :active="request()->routeIs('artists')">
                    {{ __('Artists') }}
                </x-nav-link>
                <x-nav-link :href="route('filters')" :active="request()->routeIs('filters')">
                    {{ __('Filters') }}
                </x-nav-link>
            </div>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-gray-500 dark:text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none">
                    <i class="fas" :class="open ? 'fa-times' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden" x-show="open" x-transition>
            <x-mobile-menu />
        </div>
    </div>
</nav>
