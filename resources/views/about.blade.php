<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Our Family</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600&display=swap" rel="stylesheet">

</head>

<body class="relative min-h-screen font-sans text-slate-800 bg-cover bg-center bg-fixed overflow-y-auto">

  <!-- Blurred Background Image -->
  <div 
    class="absolute inset-0 bg-cover bg-center bg-fixed blur-lg scale-105 z-0" 
    style="background-image: url('{{ asset('images/bg.jpg') }}');">
  </div>

  <!-- Content (kept clear) -->
  <div class="relative z-10">
    <!-- Navbar -->
    <nav class="flex justify-between items-center p-6 bg-white/80 backdrop-blur-md shadow-sm">
      <a href="{{ route('landing') }}" class="text-slate-700 hover:text-indigo-600 transition font-medium">← Back to Home</a>
    </nav>
  

    <!-- Carousel Section -->
   <!-- Tabs Section -->
  <section x-data="{ tab: 'photos', slide: 1, total: 9 }" 
         class="max-w-3xl mx-auto  p-8 bg-white/80 backdrop-blur-md rounded-2xl shadow-md text-center relative">

  <!-- Tabs Navigation -->
    <div class="flex justify-center gap-6 mb-8 border-b border-slate-300 pb-2">
      <button 
        @click="tab = 'photos'" 
        :class="tab === 'photos' ? 'text-indigo-600 border-b-2 border-indigo-600 font-semibold' : 'text-slate-600 hover:text-indigo-500'"
        class="pb-1 transition">
        📸 Photos
      </button>
      <button 
        @click="tab = 'videos'" 
        :class="tab === 'videos' ? 'text-indigo-600 border-b-2 border-indigo-600 font-semibold' : 'text-slate-600 hover:text-indigo-500'"
        class="pb-1 transition">
        🎥 Videos
      </button>
    </div>
   <div x-show="tab === 'photos'" x-transition>

      <!-- Heading -->
     <h2 class="text-4xl -mt-3 font-extrabold mb-4 text-center"
        style="font-family: 'Cormorant Garamond', serif;">
      ELLAGA FAMILIA
    </h2>
      <!-- FAMILY -->
      <template x-if="slide === 1">
        <div>
          <p class="text-slate-600 mb-6">Our beloved Ellaga Family — united in laughter, love, and life.</p>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/fam.jpg') }}',
            '{{ asset('images/fam1.jpg') }}',
            '{{ asset('images/fam2.jpg') }}',
            '{{ asset('images/fam3.jpg') }}',
            '{{ asset('images/fam4.jpg') }}',
            '{{ asset('images/fam5.jpg') }}',
            '{{ asset('images/fam6.jpg') }}'
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-56 overflow-hidden rounded-xl">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" x-transition:enter="transition transform duration-700"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition transform duration-700"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0"
                class="absolute w-full h-full object-cover rounded-xl">
            </template>
          </div>
        </div>
      </template>


       <!-- FATHER -->
      <template x-if="slide === 2">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/ed.jpg') }}',
            '{{ asset('images/ed1.jpg') }}',
            '{{ asset('images/ed2.jpg') }}',
            '{{ asset('images/ed3.jpg') }}', 
            '{{ asset('images/ed4.jpg') }}',
            '{{ asset('images/ed5.jpg') }}',
            '{{ asset('images/ed6.jpg') }}',
            '{{ asset('images/ed7.jpg') }}',
            '{{ asset('images/ed8.jpg') }}',
            '{{ asset('images/ed9.jpg') }}',
            '{{ asset('images/ed10.jpg') }}',
            '{{ asset('images/ed11.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" x-transition:enter="transition transform duration-700"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition transform duration-700"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0"
                class="absolute w-full h-full object-cover rounded-xl">
            </template>
          </div>
          <p class="text-slate-600">Papa - the pillar of our family.</p>
        </div>
      </template>

      <!-- MOTHER -->
      <template x-if="slide === 3">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/mam.jpg') }}',
            '{{ asset('images/mama.jpg') }}',
            '{{ asset('images/ma1.jpg') }}',
            '{{ asset('images/ma2.jpg') }}',
            '{{ asset('images/ma3.jpg') }}',
            '{{ asset('images/ma4.jpg') }}',
            '{{ asset('images/ma5.jpg') }}',
            '{{ asset('images/ma6.jpg') }}',
            '{{ asset('images/ma7.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" x-transition:enter="transition transform duration-700"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition transform duration-700"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0"
                class="absolute w-full h-full object-cover rounded-xl">
            </template>
          </div>
          <p class="text-slate-600">Mama - the heart of our home.</p>
        </div>
      </template>

      <!-- SIBLING 1 -->
      <template x-if="slide === 4">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/ya.jpg') }}',
            '{{ asset('images/ya2.jpg') }}',
            '{{ asset('images/ya3.jpg') }}',
            '{{ asset('images/ya4.png') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">Kuya</p>
        </div>
      </template>

       <!-- SIBLING 2 -->
      <template x-if="slide === 5">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/dex.jpg') }}',
            '{{ asset('images/dex1.jpg') }}',
            '{{ asset('images/dex2.jpg') }}',
            '{{ asset('images/dex3.jpg') }}',
            '{{ asset('images/dex4.jpg') }}',
            '{{ asset('images/dex5.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">Dexter</p>
        </div>
      </template>

       <!-- SIBLING 3 -->
      <template x-if="slide === 6">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/jef.jpg') }}',
            '{{ asset('images/jef1.jpg') }}',
            '{{ asset('images/jef2.jpg') }}',
            '{{ asset('images/jef3.jpg') }}',
            '{{ asset('images/jef4.jpg') }}',
            '{{ asset('images/jef5.jpg') }}',
            '{{ asset('images/jef6.jpg') }}',
            '{{ asset('images/jef7.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">Jeffrey</p>
        </div>
      </template>

     <!-- SIBLING 4 -->
      <template x-if="slide === 7">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/jas.jpg') }}',
            '{{ asset('images/jas1.jpg') }}',
            '{{ asset('images/jas2.jpg') }}',
            '{{ asset('images/jas3.jpg') }}',
            '{{ asset('images/jas4.jpg') }}',
            '{{ asset('images/jas5.jpg') }}',
            '{{ asset('images/jas6.jpg') }}',
            '{{ asset('images/jas7.jpg') }}'
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">JasperQT</p>
        </div>
      </template>

      <!-- SIBLING 5 -->
      <template x-if="slide === 8">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/may.jpg') }}',
            '{{ asset('images/may1.jpg') }}',
            '{{ asset('images/may2.jpg') }}',
            '{{ asset('images/may3.jpg') }}',
            '{{ asset('images/may4.jpg') }}',
            '{{ asset('images/may5.jpg') }}',
            '{{ asset('images/may6.jpg') }}',
            '{{ asset('images/may7.jpg') }}',
            '{{ asset('images/may8.jpg') }}',
            '{{ asset('images/may9.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">Maymay</p>
        </div>
      </template>

         <!-- PETS -->
      <template x-if="slide === 9">
        <div>
          <div x-data="{current:0, imgs:[
            '{{ asset('images/ana.jpg') }}',
            '{{ asset('images/anan.jpg') }}',
            '{{ asset('images/an.jpg') }}',
            '{{ asset('images/an1.jpg') }}',
            '{{ asset('images/an2.jpg') }}',
            '{{ asset('images/an3.jpg') }}',
            '{{ asset('images/an4.jpg') }}',
            '{{ asset('images/an5.jpg') }}',
            '{{ asset('images/an6.jpg') }}',
            '{{ asset('images/an7.jpg') }}',
            '{{ asset('images/an8.jpg') }}',
          ]}" x-init="setInterval(()=>current=(current+1)%imgs.length,3000)" class="relative h-80 overflow-hidden rounded-xl mb-4">
            <template x-for="(i,index) in imgs" :key="index">
              <img :src="i" x-show="current===index" class="absolute w-full h-full object-cover rounded-xl"
                x-transition:enter="transition duration-700 ease-out transform"
                x-transition:enter-start="translate-y-full opacity-0"
                x-transition:enter-end="translate-y-0 opacity-100"
                x-transition:leave="transition duration-700 ease-in transform"
                x-transition:leave-start="translate-y-0 opacity-100"
                x-transition:leave-end="-translate-y-full opacity-0">
            </template>
          </div>
          <p class="text-slate-600">Anan - DA</p>
        </div>
      </template>

      <!-- Navigation Buttons -->
      <div class="mt-8 flex justify-between items-center">
        <button 
          @click="if(slide > 1) slide--" 
          :disabled="slide === 1"
          class="px-4 py-2 bg-slate-200 rounded-lg text-slate-700 hover:bg-slate-300 disabled:opacity-50 disabled:cursor-not-allowed transition">
          ← Previous
        </button>

        <span class="text-slate-600 font-medium">Slide <span x-text="slide"></span> / <span x-text="total"></span></span>

        <button 
          @click="if(slide < total) slide++" 
          :disabled="slide === total"
          class="px-4 py-2 bg-indigo-500 text-white rounded-lg hover:bg-indigo-600 disabled:opacity-50 disabled:cursor-not-allowed transition">
          Next →
        </button>
      </div>

      
      <!-- Music Player -->
      <div x-data="musicPlayer()" class="text-center mt-10 relative">
        <button 
          @click="toggleMusic"
          class="px-6 py-3 bg-indigo-500 text-white rounded-full font-medium shadow-md hover:bg-indigo-600 transition"
          x-text="isPlaying ? '⏸️ Pause Music' : '🎵 Play Music'">
        </button>

        <!-- Volume Control 
        <div class="mt-4 flex justify-center items-center gap-3">
          <label class="text-sm text-slate-700 font-medium">Volume:</label>
          <input type="range" min="0" max="1" step="0.01" x-model="volume" @input="adjustVolume" class="w-40 accent-indigo-500">
        </div>-->

        <audio x-ref="audio" loop>
          <source src="{{ asset('music/piano.mp3') }}" type="audio/mpeg">
          Your browser does not support the audio element.
        </audio>
      </div>
      </div>
      
      <!-- 🎥 VIDEOS TAB -->
     <div x-show="tab === 'videos'" x-data="{ current: 0, videos: [
    { src: '{{ asset('videos/family.mp4') }}', title: 'Family Moments 🎬', desc: 'Watch our favorite captured memories together.' },
    { src: '{{ asset('videos/vacation.mp4') }}', title: 'Vacation Trip 🌴', desc: 'Relaxing times during our beach vacation.' },
    { src: '{{ asset('videos/birthday.mp4') }}', title: 'Birthday Celebration 🎂', desc: 'Fun times during our family birthday event.' },
  ]}" 
  x-transition
  class="text-center">

  <!-- Video Title -->
  <h2 class="text-3xl font-bold mb-2" 
      style="font-family: 'Cormorant Garamond', serif;"
      x-text="videos[current].title"></h2>

  <!-- Video Description -->
  <p class="text-slate-600 mb-6" x-text="videos[current].desc"></p>

  <!-- Video Player -->
  <div class="relative max-w-2xl mx-auto">
    <video 
      class="w-full rounded-2xl shadow-lg border border-slate-300"
      controls
      x-bind:src="videos[current].src">
      Your browser does not support the video tag.
    </video>

    <!-- Prev Button -->
    <button 
      @click="current = (current - 1 + videos.length) % videos.length"
      class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-white/70 hover:bg-white text-slate-700 font-semibold px-3 py-2 rounded-full shadow-md transition">
      ‹
    </button>

    <!-- Next Button -->
    <button 
      @click="current = (current + 1) % videos.length"
      class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-white/70 hover:bg-white text-slate-700 font-semibold px-3 py-2 rounded-full shadow-md transition">
      ›
    </button>
  </div>

  <!-- Video Counter -->
  <div class="mt-4 text-sm text-slate-500">
    <span x-text="current + 1"></span> / <span x-text="videos.length"></span>
  </div>
</div>

    </section>
    
  </div>
  <script>
    function musicPlayer() {
      return {
        isPlaying: false,
        volume: 0.5,
        toggleMusic() {
          const audio = this.$refs.audio;
          audio.volume = this.volume;
          if (this.isPlaying) {
            audio.pause();
            document.body.classList.remove('happy');
          } else {
            audio.play();
            document.body.classList.add('happy');
          }
          this.isPlaying = !this.isPlaying;
        },
        adjustVolume() {
          const audio = this.$refs.audio;
          audio.volume = this.volume;
        }
      }
    }
  </script>

  <style>
    /* Slight warmth & brightness when music plays */
    body.happy {
      transition: filter 2s ease, background-color 2s ease;
      filter: brightness(1.05) saturate(1.1);
      background-color: rgba(255, 248, 230, 0.3);
    }
  </style>

</body>
</html>
