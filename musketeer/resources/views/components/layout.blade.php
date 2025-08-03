
<!doctype html>
<html lang="en">
<head>
    <title>TFN Music Platform</title>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* smooth scrolling */
        html { scroll-behavior: smooth; }

        /* horizontal carousel */
        .scroll-container {
            scroll-snap-type: x mandatory;
        }
        .scroll-item {
            scroll-snap-align: center;
        }

        /* PHP dynamic content highlight */
        .php-dynamic {
            border: 2px dashed #8b5cf6;
            position: relative;
        }

        .php-dynamic::after {
            content: "PHP";
            position: absolute;
            top: -10px;
            right: -10px;
            background: #8b5cf6;
            color: white;
            font-size: 10px;
            padding: 2px 6px;
            border-radius: 4px;
            z-index: 10;
        }

        /* Custom utility class for aspect ratio */
        .pb-3\/4 {
            padding-bottom: 75%;
            position: relative;
        }

        /* Skeleton loading animation */
        @keyframes pulse {
            0%, 100% {
                opacity: 0.6;
            }
            50% {
                opacity: 0.3;
            }
        }
        .skeleton {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
    </style>
</head>
<body id="top" class="bg-gray-50"
      x-data="{
          darkMode: localStorage.getItem('darkMode') === 'true',
          toggleDarkMode() {
              this.darkMode = !this.darkMode;
              localStorage.setItem('darkMode', this.darkMode);
              this.updateTheme();
          },
          updateTheme() {
              if (this.darkMode) {
                  document.body.classList.add('dark-theme');
                  document.body.style.backgroundColor = '#1f2937';
                  document.body.style.color = '#f9fafb';
              } else {
                  document.body.classList.remove('dark-theme');
                  document.body.style.backgroundColor = '#f9fafb';
                  document.body.style.color = '#1f2937';
              }
          }
      }"
      x-init="updateTheme()">

<!-- Navbar -->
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
             // In a real app, this would be an AJAX call to your PHP backend
             setTimeout(() => {
                 // Simulate search results
                 this.searchResults = [
                     { id: 1, title: 'Search Result 1', type: 'album' },
                     { id: 2, title: 'Search Result 2', type: 'track' },
                     { id: 3, title: 'Search Result 3', type: 'artist' }
                 ].filter(item =>
                     item.title.toLowerCase().includes(this.searchQuery.toLowerCase())
                 );
                 this.isSearching = false;
             }, 500);
         },
         clearSearch() {
             this.searchQuery = '';
             this.searchResults = [];
         }
     }">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center">
                <a href="#" class="font-bold text-xl text-indigo-600 dark:text-indigo-400 php-dynamic">TFN Music</a>
            </div>

            <!-- Search Bar -->
            <div class="hidden md:flex items-center flex-1 max-w-xs mx-4">
                <div class="relative w-full">
                    <input
                        type="text"
                        class="w-full px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                        placeholder="Search music, artists..."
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
                        class="absolute w-full mt-1 bg-white dark:bg-gray-800 rounded-md shadow-lg z-10 php-dynamic"
                        x-show="searchQuery.length > 1"
                        x-transition
                        @click.away="searchResults = []"
                    >
                        <div x-show="isSearching" class="p-4 text-center text-gray-500 dark:text-gray-400">
                            <i class="fas fa-circle-notch fa-spin mr-2"></i> Searching...
                        </div>
                        <template x-if="!isSearching && searchResults.length === 0 && searchQuery.length > 1">
                            <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                                No results found for "<span x-text="searchQuery"></span>"
                            </div>
                        </template>
                        <template x-for="result in searchResults" :key="result.id">
                            <a
                                href="#"
                                class="block p-3 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center"
                            >
                                <i class="fas mr-2" :class="{
                                    'fa-compact-disc': result.type === 'album',
                                    'fa-music': result.type === 'track',
                                    'fa-user': result.type === 'artist'
                                }"></i>
                                <span x-text="result.title"></span>
                                <span class="ml-auto text-xs text-gray-500 dark:text-gray-400 capitalize" x-text="result.type"></span>
                            </a>
                        </template>
                    </div>
                </div>
            </div>

            <!-- Dark Mode Toggle -->
            <button
                @click="toggleDarkMode()"
                class="p-2 rounded-full text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none mr-4"
                aria-label="Toggle dark mode"
            >
                <i class="fas" :class="darkMode ? 'fa-sun' : 'fa-moon'"></i>
            </button>

            <!-- Mobile menu button -->
            <div class="md:hidden">
                <button @click="open = !open" class="text-gray-500 dark:text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 focus:outline-none">
                    <i class="fas fa-bars" x-show="!open"></i>
                    <i class="fas fa-times" x-show="open"></i>
                </button>
            </div>

            <!-- Desktop menu -->
            <div class="hidden md:flex space-x-4 php-dynamic">
                <a href="#albums" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Albums</a>
                <a href="#featured-tracks" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Tracks</a>
                <a href="#artist-of-week" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Artist</a>
                <a href="#filters" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 dark:hover:text-indigo-400">Filters</a>
            </div>
        </div>

        <!-- Mobile menu -->
        <div class="md:hidden" x-show="open" x-transition>
            <!-- Mobile Search -->
            <div class="px-2 pt-2 pb-3">
                <div class="relative">
                    <input
                        type="text"
                        class="w-full px-4 py-2 rounded-full bg-gray-100 dark:bg-gray-700 focus:outline-none"
                        placeholder="Search music, artists..."
                        x-model="searchQuery"
                        @input.debounce.300ms="search()"
                    >
                    <button
                        class="absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 dark:text-gray-400"
                        @click="clearSearch()"
                        x-show="searchQuery.length > 0"
                    >
                        <i class="fas fa-times"></i>
                    </button>
                </div>

                <!-- Mobile Search Results -->
                <div
                    class="mt-2 bg-white dark:bg-gray-800 rounded-md shadow-lg z-10 php-dynamic"
                    x-show="searchQuery.length > 1"
                    x-transition
                >
                    <div x-show="isSearching" class="p-4 text-center text-gray-500 dark:text-gray-400">
                        <i class="fas fa-circle-notch fa-spin mr-2"></i> Searching...
                    </div>
                    <template x-if="!isSearching && searchResults.length === 0 && searchQuery.length > 1">
                        <div class="p-4 text-center text-gray-500 dark:text-gray-400">
                            No results found
                        </div>
                    </template>
                    <template x-for="result in searchResults" :key="result.id">
                        <a
                            href="#"
                            class="block p-3 hover:bg-gray-100 dark:hover:bg-gray-700 flex items-center"
                        >
                            <i class="fas mr-2" :class="{
                                'fa-compact-disc': result.type === 'album',
                                'fa-music': result.type === 'track',
                                'fa-user': result.type === 'artist'
                            }"></i>
                            <span x-text="result.title"></span>
                            <span class="ml-auto text-xs text-gray-500 dark:text-gray-400 capitalize" x-text="result.type"></span>
                        </a>
                    </template>
                </div>
            </div>

            <div class="px-2 pt-2 pb-3 space-y-1 php-dynamic">
                <a href="#albums" class="block px-3 py-2 rounded text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 hover:text-indigo-600 dark:hover:text-indigo-400">Albums</a>
                <a href="#featured-tracks" class="block px-3 py-2 rounded text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 hover:text-indigo-600 dark:hover:text-indigo-400">Tracks</a>
                <a href="#artist-of-week" class="block px-3 py-2 rounded text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 hover:text-indigo-600 dark:hover:text-indigo-400">Artist</a>
                <a href="#filters" class="block px-3 py-2 rounded text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 hover:text-indigo-600 dark:hover:text-indigo-400">Filters</a>
            </div>
        </div>
    </div>
</nav>

<!-- Main content -->
<main class="container mx-auto px-4 py-8">
    <!-- Albums grid -->
    <section id="albums" class="mb-12"
             x-data="{
                 albums: [],
                 isLoading: true,
                 currentPage: 1,
                 totalPages: 1,
                 loadAlbums() {
                     this.isLoading = true;
                     // In a real app, this would fetch from your PHP backend
                     setTimeout(() => {
                         // Simulate album data
                         this.albums = [
                             { id: 1, title: 'Album Title 1', artist: 'Artist Name 1' },
                             { id: 2, title: 'Album Title 2', artist: 'Artist Name 2' },
                             { id: 3, title: 'Album Title 3', artist: 'Artist Name 3' },
                             { id: 4, title: 'Album Title 4', artist: 'Artist Name 4' }
                         ];
                         this.totalPages = 3;
                         this.isLoading = false;
                     }, 1000);
                 },
                 nextPage() {
                     if (this.currentPage < this.totalPages) {
                         this.currentPage++;
                         this.loadAlbums();
                     }
                 },
                 prevPage() {
                     if (this.currentPage > 1) {
                         this.currentPage--;
                         this.loadAlbums();
                     }
                 }
             }"
             x-init="loadAlbums()">
        <h2 class="text-2xl font-bold mb-6 flex items-center">
            <span class="mr-2"><i class="fas fa-compact-disc text-indigo-600 dark:text-indigo-400"></i></span>
            Albums
        </h2>

        <!-- Loading State -->
        <div x-show="isLoading" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <template x-for="i in 4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                    <div class="relative pb-3/4">
                        <svg class="absolute inset-0 h-full w-full skeleton" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 300 225" preserveAspectRatio="xMidYMid slice">
                            <rect width="100%" height="100%" fill="#cbd5e1"></rect>
                            <path d="M145,80 L155,80 L155,145 L145,145 Z" fill="#94a3b8"></path>
                            <circle cx="150" cy="70" r="10" fill="#94a3b8"></circle>
                            <path d="M130,170 L170,170 M120,180 L180,180 M110,190 L190,190" stroke="#94a3b8" stroke-width="5"></path>
                        </svg>
                    </div>
                    <div class="p-4">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded skeleton w-3/4 mb-2"></div>
                        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded skeleton w-1/2"></div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Loaded Content -->
        <div x-show="!isLoading" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 php-dynamic">
            <template x-for="album in albums" :key="album.id">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden hover:shadow-lg transition-shadow duration-300"
                     @click="window.location.href = '#album-' + album.id">
                    <div class="relative pb-3/4">
                        <svg class="absolute inset-0 h-full w-full" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 300 225" preserveAspectRatio="xMidYMid slice">
                            <rect width="100%" height="100%" fill="#cbd5e1"></rect>
                            <path d="M145,80 L155,80 L155,145 L145,145 Z" fill="#94a3b8"></path>
                            <circle cx="150" cy="70" r="10" fill="#94a3b8"></circle>
                            <path d="M130,170 L170,170 M120,180 L180,180 M110,190 L190,190" stroke="#94a3b8" stroke-width="5"></path>
                        </svg>
                    </div>
                    <div class="p-4">
                        <p class="font-semibold dark:text-white" x-text="album.title"></p>
                        <p class="text-sm text-gray-600 dark:text-gray-400" x-text="album.artist"></p>
                    </div>
                </div>
            </template>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center mt-8" x-show="!isLoading && totalPages > 1">
            <nav class="flex items-center space-x-2">
                <button
                    @click="prevPage()"
                    :disabled="currentPage === 1"
                    :class="{'opacity-50 cursor-not-allowed': currentPage === 1}"
                    class="px-3 py-1 rounded bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none"
                >
                    <i class="fas fa-chevron-left"></i>
                </button>

                <span class="text-gray-700 dark:text-gray-300">
                    Page <span x-text="currentPage"></span> of <span x-text="totalPages"></span>
                </span>

                <button
                    @click="nextPage()"
                    :disabled="currentPage === totalPages"
                    :class="{'opacity-50 cursor-not-allowed': currentPage === totalPages}"
                    class="px-3 py-1 rounded bg-indigo-600 text-white hover:bg-indigo-700 focus:outline-none"
                >
                    <i class="fas fa-chevron-right"></i>
                </button>
            </nav>
        </div>
    </section>

    <!-- Featured tracks carousel -->
    <section id="featured-tracks" class="mb-12"
             x-data="{
                 tracks: [],
                 isLoading: true,
                 scrollLeft: 0,
                 scrollRight: 0,
                 containerRef: null,
                 loadTracks() {
                     this.isLoading = true;
                     // In a real app, this would fetch from your PHP backend
                     setTimeout(() => {
                         // Simulate track data
                         this.tracks = [
                             { id: 1, title: 'Track Title 1', artist: 'Artist 1' },
                             { id: 2, title: 'Track Title 2', artist: 'Artist 2' },
                             { id: 3, title: 'Track Title 3', artist: 'Artist 3' },
                             { id: 4, title: 'Track Title 4', artist: 'Artist 4' },
                             { id: 5, title: 'Track Title 5', artist: 'Artist 5' }
                         ];
                         this.isLoading = false;
                     }, 1200);
                 },
                 scrollNext() {
                     if (this.containerRef) {
                         this.containerRef.scrollBy({ left: 300, behavior: 'smooth' });
                     }
                 },
                 scrollPrev() {
                     if (this.containerRef) {
                         this.containerRef.scrollBy({ left: -300, behavior: 'smooth' });
                     }
                 },
                 initScroll() {
                     this.containerRef = this.$refs.trackContainer;
                 }
             }"
             x-init="loadTracks(); $nextTick(() => initScroll())">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold flex items-center">
                <span class="mr-2"><i class="fas fa-music text-indigo-600 dark:text-indigo-400"></i></span>
                Featured Tracks
            </h2>

            <!-- Carousel Controls -->
            <div class="flex space-x-2">
                <button
                    @click="scrollPrev()"
                    class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 focus:outline-none"
                    aria-label="Previous tracks"
                >
                    <i class="fas fa-chevron-left"></i>
                </button>
                <button
                    @click="scrollNext()"
                    class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-indigo-100 dark:hover:bg-indigo-900 focus:outline-none"
                    aria-label="Next tracks"
                >
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Loading State -->
        <div x-show="isLoading" class="flex overflow-x-auto gap-4 pb-4">
            <template x-for="i in 5">
                <div class="flex-none w-48 md:w-56 bg-white dark:bg-gray-800 rounded-lg shadow">
                    <div class="relative pb-3/4">
                        <svg class="absolute inset-0 h-full w-full skeleton" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 300 225" preserveAspectRatio="xMidYMid slice">
                            <rect width="100%" height="100%" fill="#cbd5e1"></rect>
                            <circle cx="150" cy="100" r="30" fill="#94a3b8"></circle>
                            <path d="M150,70 L150,130" stroke="#94a3b8" stroke-width="5"></path>
                            <path d="M130,100 L130,150 Q130,170 150,170 Q170,170 170,150 L170,100" stroke="#94a3b8" stroke-width="5" fill="none"></path>
                        </svg>
                    </div>
                    <div class="p-4">
                        <div class="h-4 bg-gray-200 dark:bg-gray-700 rounded skeleton w-3/4 mb-2"></div>
                        <div class="h-3 bg-gray-200 dark:bg-gray-700 rounded skeleton w-1/2"></div>
                    </div>
                </div>
            </template>
        </div>

        <!-- Loaded Content -->
        <div
            x-show="!isLoading"
            class="scroll-container flex overflow-x-auto gap-4 pb-4 php-dynamic"
            x-ref="trackContainer"
            @scroll="scrollLeft = $el.scrollLeft; scrollRight = $el.scrollWidth - $el.scrollLeft - $el.clientWidth"
        >
            <template x-for="track in tracks" :key="track.id">
                <div class="scroll-item flex-none w-48 md:w-56 bg-white dark:bg-gray-800 rounded-lg shadow hover:shadow-lg transition-shadow duration-300"
                     x-data="{
                         isPlaying: false,
                         togglePlay() {
                             this.isPlaying = !this.isPlaying;
                             // In a real app, this would trigger audio playback
                             console.log(this.isPlaying ? 'Playing' : 'Paused', 'track', track.id);
                         }
                     }">
                    <div class="relative pb-3/4">
                        <svg class="absolute inset-0 h-full w-full" xmlns="http://www.w3.org/2000/svg"
                             viewBox="0 0 300 225" preserveAspectRatio="xMidYMid slice">
                            <rect width="100%" height="100%" fill="#cbd5e1"></rect>
                            <circle cx="150" cy="100" r="30" fill="#94a3b8"></circle>
                            <path d="M150,70 L150,130" stroke="#94a3b8" stroke-width="5"></path>
                            <path d="M130,100 L130,150 Q130,170 150,170 Q170,170 170,150 L170,100" stroke="#94a3b8" stroke-width="5" fill="none"></path>
                        </svg>

                        <!-- Play/Pause Button Overlay -->
                        <button
                            @click.stop="togglePlay()"
                            class="absolute inset-0 w-full h-full flex items-center justify-center bg-black bg-opacity-0 hover:bg-opacity-30 transition-opacity duration-300"
                        >
                            <span class="w-12 h-12 rounded-full bg-indigo-600 flex items-center justify-center text-white">
                                <i class="fas" :class="isPlaying ? 'fa-pause' : 'fa-play'"></i>
                            </span>
                        </button>
                    </div>
                    <div class="p-4">
                        <p class="font-semibold dark:text-white" x-text="track.title"></p>
                        <p class="text-sm text-gray-600 dark:text-gray-400" x-text="track.artist"></p>
                    </div>
                </div>
            </template>
        </div>
    </section>

    <!-- Artist of the Week -->
    <section id="artist-of-week" class="mb-12 php-dynamic"
             x-data="{
                 artist: null,
                 isLoading: true,
                 isFollowing: false,
                 loadArtist() {
                     this.isLoading = true;
                     // In a real app, this would fetch from your PHP backend
                     setTimeout(() => {
                         // Simulate artist data
                         this.artist = {
                             id: 1,
                             name: 'Artist Name',
                             username: 'artist',
                             bio: 'A brief bio or highlight of the featured artist. This artist has been making waves in the industry with their unique sound and captivating performances.',
                             followers: 12500
                         };
                         this.isLoading = false;
                     }, 800);
                 },
                 toggleFollow() {
                     this.isFollowing = !this.isFollowing;
                     // In a real app, this would call your PHP backend
                     console.log(this.isFollowing ? 'Following' : 'Unfollowed', this.artist.name);

                     if (this.isFollowing) {
                         // Show notification
                         this.$dispatch('show-notification', {
                             message: `You are now following ${this.artist.name}`,
                             type: 'success'
                         });
                     }
                 },
                 shareArtist() {
                     // In a real app, this would open a share dialog
                     console.log('Sharing artist', this.artist.name);

                     // Show notification
                     this.$dispatch('show-notification', {
                         message: `Share link for ${this.artist.name} copied to clipboard`,
                         type: 'info'
                     });
                 }
             }"
             x-init="loadArtist()">
        <h2 class="text-2xl font-bold mb-6 flex items-center">
            <span class="mr-2"><i class="fas fa-star text-indigo-600 dark:text-indigo-400"></i></span>
            TFN Artist of the Week
        </h2>

        <!-- Loading State -->
        <div x-show="isLoading" class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow">
            <div class="flex flex-col sm:flex-row items-start">
                <div class="flex-shrink-0 mb-4 sm:mb-0 sm:mr-4">
                    <div class
