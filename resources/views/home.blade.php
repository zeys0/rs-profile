
<x-layouts.app >
    
    <x-home.hero-section :heroes="$heroes" />

    <x-ui.doctor-search :specialties="$specialties" :doctors="$doctors" />
    
    {{-- <x-home.why-us-section /> --}}

    <x-home.services-section />

    <x-home.certificate-section  />

    <x-home.latest-news-section :posts="$latestPosts" />

    <x-home.latest-hospital-section :videos="$latestVideos" />

    <x-home.partners-section />

    <x-home.find-our-section/>

    <x-home.reviews-section />


</x-layouts.app>