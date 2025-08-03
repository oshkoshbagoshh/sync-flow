<div class="hidden md:flex items-center flex-1 max-w-xs mx-4">
    <div class="relative w-full">
        <input
            type="text"
            class="w-full px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            placeholder="{{ __('Search music, artists...') }}"
            x-model="searchQuery"
            @input.debounce.300ms="search()"
            @keydown.escape="clearSearch()"
        >
        <button
            class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400"
            @click="clearSearch()"
            x-show="searchQuery.length > 0"
        >
            <i class="fas fa-times"></i>
        </button>

        <!-- Search Results Dropdown -->
        <div
            class="absolute w-full mt-1 bg-white dark:bg-gray-800 rounded-md shadow-lg z-10"
            x-show="searchQuery.length > 1"
            x-transition
            @click.away="searchResults = []"
        >
            <x-search-results />
        </div>
    </div>
</div>
