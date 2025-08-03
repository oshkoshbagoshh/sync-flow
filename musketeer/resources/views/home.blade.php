!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Three First Names & Associates</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="//unpkg.com/alpinejs" defer></script>
  
</head>
<body class="bg-gradient-to-r from-blue-900 via-purple-900 to-purple-700 text-gray-900 font-sans">

<x-header />
<main class="max-w-4xl mx-auto p-6 space-y-12">
<x-hero-section title="Three First Names & Associates" subtitle="Partner with a Proven CTV Expert!" />

<section class="space-y-8">
      @include('partials.service')
      @include('partials.service')
</section>


    <section class="space-y-6">
      @include('partials.testimonial', [])
      @include('partials.testimonial', [])
    </section>

    <x-blog-preview 
     title=""
    
     />


<x-about-section ... />


<x-contact-form />
 </main>
</body>
</html>