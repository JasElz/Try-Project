<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>The Ellaga Family</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
  <style>
    /* Glassmorphism effect */
    .glass {
      background: rgba(255, 255, 255, 0.15);
      border: 1px solid rgba(255, 255, 255, 0.25);
      backdrop-filter: blur(16px) saturate(150%);
      -webkit-backdrop-filter: blur(16px) saturate(150%);
      box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
    }
  </style>
</head>

<body class="relative font-sans min-h-screen flex items-center justify-center text-white overflow-hidden">

  <!-- 🖼️ Background -->
  <div class="absolute inset-0">
    <img src="{{ asset('images/bgg.jpg') }}" 
         alt="Family Background" 
         class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/70"></div>
  </div>

  <!-- 🌟 Glassy Content Box -->
  <div class="glass relative text-center px-10 py-10 rounded-3xl max-w-xl z-10">

    <h1 class="text-5xl font-extrabold text-white mb-4 tracking-tight drop-shadow-[0_3px_10px_rgba(0,0,0,0.9)]">
      The <span class="text-indigo-400">Ellaga</span> Family
    </h1>

    <p class="text-gray-100 text-lg mb-8 leading-relaxed drop-shadow-[0_3px_6px_rgba(0,0,0,0.8)]">
      A place where you can see gwapo, gwapa, pangit, dakog agtang si anan, ug daghan pa!
    </p>

    <a href="{{ route('about') }}" 
       class="inline-block bg-indigo-500 hover:bg-indigo-600 text-white px-8 py-3 rounded-xl font-medium text-lg transition-transform transform hover:-translate-y-1 hover:shadow-lg">
      Pislita ni(gga)
    </a>
  </div>

</body>
</html>
