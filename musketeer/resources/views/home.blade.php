<div>
<x-header logo="https://tfnms.co/logo.png" title="Three First <br /> Names & Associates" />

<x-hero-section heading="Three First Names & Associates" subheading="Partner with a Proven CTV Expert!" />

<section class="space-y-8">
  @include('components.partials.__service', [
    'title' => 'CTV Vendor Management & Technical Dev Support',
    'subtitle' => 'Does your CTV buy require coordination across multiples platforms or teams?',
    'description' => 'Receive hands-on technical support to manage your CTV platforms, ranging from pixel troubleshooting coordination to API data integrations, and improve team efficiency',
    'icon' => null
  ])
  @include('components.partials.__service', [
    'title' => 'Music Licensing & Creative Collaboration',
    'subtitle' => 'Are your CTV ads optimized with sound?',
    'description' => 'Collaborate with independent artists to enrich your creatives with original music and ensure your ads are taking full advantage of the sight, sound, and feel that TV advertising provides',
    'icon' => '<svg class="w-12 h-12 text-cyan-400 drop-shadow-md" fill="currentColor" viewBox="0 0 24 24"><path d="M12 1a4 4 0 0 0-4 4v5a4 4 0 0 0 8 0V5a4 4 0 0 0-4-4zM6 10a6 6 0 0 0 12 0v-1h-1v1a5 5 0 0 1-10 0v-1H6v1zM4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2H4z"/></svg>'
  ])
</section>

<section class="space-y-6">
  @include('components.partials.__testimonial', [
    'quote' => '“We wouldn’t want anyone besides Nate on our team. Not only does he know his shit, he tells us the truth.”',
    'author' => 'Head of Customer Acquisition, Software Brand'
  ])
  @include('components.partials.__testimonial', [
    'quote' => '“Nathan Scott is one of the best in the CTV space. If your brand or agency needs any help navigating CTV, I highly recommend connecting with him.”',
    'author' => 'Head of Revenue Operations, Digital Marketing Agency'
  ])
</section>

<x-blog-preview >
  title="What TV Can Learn from Music: Insights for the Future of CTV"
  author="Nathan Scott"
  date="October 13, 2024"
  excerpt="The TV industry is at a pivotal moment, facing the same kinds of digital shifts that rocked the music world over the past two decades. Just as MP3s transformed how we listened to music, streaming platforms like Netflix, Hulu, and Amazon Prime Video are reshaping how we consume video content. But the music industry didn’t adapt without challenges – formats evolved, piracy surged, and record labels had to rethink distribution."
  more="To understand where TV might be heading and how advertisers can leverage these shifts, we can look at music’s evolution and consider how its journey from physical formats to digital streaming..."
</x-blog-preview>

<x-about-section>
  title="About Three First Names & Associates"
  vision="Combining a unique perspective of the TV advertising industry with a passion for the music industry, <strong>Three First Names & Associates</strong> is a consultancy focused on advising brands and agencies on the transition from traditional TV to streaming."
  founder="Founded by <strong>Nathan Michael Scott</strong> (three first names... get it? lol), our team is a blend of industry expertise and technical skill – bringing together software engineers, data compliance officers, and independent musicians – with the mission to ease the adoption of streaming for advertisers and ultimately enhance the CTV ad experience for viewers."
  meet="“With nearly a decade of experience in the media and advertising industry, I am uniquely positioned to help brands & agencies...”"
</x-about-section>

<x-contact-form
  heading="Contact Us"
  description="Interested in enhancing your CTV campaigns? Here’s how you can contact us!"
  action="#"
  buttonText="Submit Form"
/>
</div>
