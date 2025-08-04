@props(['song', 'showWaveform' => true, 'autoplay' => false])

<div class="audio-player"
     x-data="audioPlayer({{ json_encode($song, JSON_THROW_ON_ERROR) }}, {{ $showWaveform ? 'true' : 'false' }}, {{ $autoplay ? 'true' : 'false' }})">
    <div class="flex items-center space-x-4 p-4 bg-white rounded-lg shadow-lg border border-electric-blue/20">
        <!-- Album Art -->
        <div class="flex-shrink-0">
            <img src="{{ $song->image_url ?? asset('images/default-cover.jpg') }}"
                 alt="{{ $song->title }}"
                 class="w-20 h-20 rounded-lg object-cover shadow-md hover:shadow-lg transition-shadow duration-300">
        </div>

        <!-- Song Info -->
        <div class="flex-grow">
            <h3 class="text-lg font-semibold text-indigo">{{ $song->title }}</h3>
            <p class="text-sm text-blue-violet">{{ $song->genre->name }}</p>
        </div>

        <!-- Waveform -->
        @if($showWaveform)
            <div class="flex-grow">
                <div id="waveform-{{ $song->id }}" class="w-full h-16"></div>
            </div>
        @endif

        <!-- Controls -->
        <div class="flex items-center space-x-4">
            <button @click="previous" class="p-2 rounded-full hover:bg-electric-blue/10 transition-colors duration-200">
                <svg class="w-6 h-6 text-sapphire" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 19l-7-7 7-7m8 14l-7-7 7-7"/>
                </svg>
            </button>

            <button @click="togglePlay"
                    class="p-2 rounded-full hover:bg-electric-blue/10 transition-colors duration-200">
                <svg x-show="!isPlaying" class="w-8 h-8 text-sapphire" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                </svg>
                <svg x-show="isPlaying" class="w-8 h-8 text-sapphire" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </button>

            <button @click="next" class="p-2 rounded-full hover:bg-electric-blue/10 transition-colors duration-200">
                <svg class="w-6 h-6 text-sapphire" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M13 5l7 7-7 7M5 5l7 7-7 7"/>
                </svg>
            </button>

            <!-- Volume Control -->
            <div class="flex items-center space-x-2">
                <button @click="toggleMute"
                        class="p-1 rounded-full hover:bg-electric-blue/10 transition-colors duration-200">
                    <svg x-show="!isMuted" class="w-5 h-5 text-sapphire" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15.536 8.464a5 5 0 010 7.072m2.828-9.9a9 9 0 010 12.728M5.586 15.536a5 5 0 001.414 1.414m2.828-9.9a9 9 0 012.728-2.728"/>
                    </svg>
                    <svg x-show="isMuted" class="w-5 h-5 text-sapphire" fill="none" stroke="currentColor"
                         viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5.586 15.536a5 5 0 001.414 1.414m2.828-9.9a9 9 0 012.728-2.728"/>
                    </svg>
                </button>
                <input type="range"
                       x-model="volume"
                       @input="updateVolume"
                       min="0"
                       max="1"
                       step="0.1"
                       class="w-24 accent-electric-blue">
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/howler/2.2.3/howler.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/wavesurfer.js/7.7.3/wavesurfer.esm.min.js"></script>
    <script>
        function audioPlayer(song, showWaveform, autoplay) {
            return {
                song: song,
                isPlaying: false,
                isMuted: false,
                volume: 0.5,
                wavesurfer: null,
                sound: null,

                init() {
                    // Initialize Howler
                    this.sound = new Howl({
                        src: [this.song.audio_url],
                        html5: true,
                        volume: this.volume,
                        onplay: () => this.isPlaying = true,
                        onpause: () => this.isPlaying = false,
                        onstop: () => this.isPlaying = false,
                        onend: () => this.isPlaying = false
                    });

                    // Initialize WaveSurfer if needed
                    if (showWaveform) {
                        this.wavesurfer = WaveSurfer.create({
                            container: `#waveform-${this.song.id}`,
                            waveColor: '#8338EC', // blue-violet
                            progressColor: '#51E5FF', // electric-blue
                            cursorColor: '#440381', // indigo
                            barWidth: 2,
                            barRadius: 3,
                            cursorWidth: 1,
                            height: 64,
                            barGap: 3,
                            responsive: true
                        });

                        this.wavesurfer.load(this.song.audio_url);

                        // Sync WaveSurfer with Howler
                        this.wavesurfer.on('play', () => this.sound.play());
                        this.wavesurfer.on('pause', () => this.sound.pause());
                        this.wavesurfer.on('seek', (progress) => {
                            const duration = this.sound.duration();
                            this.sound.seek(duration * progress);
                        });
                    }

                    // Autoplay if requested
                    if (autoplay) {
                        this.togglePlay();
                    }
                },

                togglePlay() {
                    if (this.isPlaying) {
                        this.sound.pause();
                        if (this.wavesurfer) this.wavesurfer.pause();
                    } else {
                        this.sound.play();
                        if (this.wavesurfer) this.wavesurfer.play();
                    }
                },

                toggleMute() {
                    this.isMuted = !this.isMuted;
                    this.sound.mute(this.isMuted);
                },

                updateVolume() {
                    this.sound.volume(this.volume);
                },

                previous() {
                    // Implement previous track logic
                },

                next() {
                    // Implement next track logic
                }
            }
        }
    </script>
@endpush
