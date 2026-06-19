@extends('layouts.app')

@section('title', 'Contact Us - Anandas Goushala')

@section('content')
<section class="pt-12 pb-8 md:pt-16 md:pb-12 bg-cream border-b border-gray-100">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 text-center slide-up">
        <h1 class="text-4xl md:text-5xl font-heading font-bold text-charcoal mb-4">Get in Touch</h1>
        <p class="text-base md:text-lg text-charcoal/70 max-w-2xl mx-auto">Have questions about donations, volunteering, or reporting a cow in need? We're here to help.</p>
    </div>
</section>

<section class="py-16 md:py-24 bg-white relative">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
            
            <!-- Contact Info -->
            <div class="slide-up">
                <div class="bg-charcoal rounded-3xl p-10 text-cream h-full relative overflow-hidden">
                    <div class="absolute -right-16 -top-16 w-64 h-64 bg-saffron/20 rounded-full blur-3xl"></div>
                    <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-ochre/20 rounded-full blur-3xl"></div>
                    
                    <h3 class="text-3xl font-heading font-bold text-white mb-8 relative z-10">Contact Information</h3>
                    
                    <div class="space-y-8 relative z-10">
                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center shrink-0 text-saffron mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">Our Location</h4>
                                <p class="text-cream/70">Nanjapura Post - Halagur,<br>Gram Panchayat - Byadarahalli,<br>Malavalli Taluk, Mandya Dist - 571421</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center shrink-0 text-saffron mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">Helpline</h4>
                                <p class="text-cream/70">+91 7090695002<br>+91 7676289023</p>
                            </div>
                        </div>

                        <div class="flex items-start">
                            <div class="w-12 h-12 bg-white/10 rounded-full flex items-center justify-center shrink-0 text-saffron mr-4">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-white mb-1">Email Us</h4>
                                <p class="text-cream/70"><a href="mailto:anandasgoushala@gmail.com" class="hover:text-white transition-colors">anandasgoushala@gmail.com</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Form -->
            <div class="slide-up">
                <div class="bg-cream rounded-3xl p-10 border border-gray-100 shadow-xl h-full">
                    <h3 class="text-2xl font-heading font-bold text-charcoal mb-6">Send us a message</h3>
                    
                    <form action="#" method="POST" class="space-y-6">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-charcoal/70 mb-2">Full Name</label>
                                <input type="text" id="name" name="name" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors" placeholder="John Doe">
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-medium text-charcoal/70 mb-2">Email Address</label>
                                <input type="email" id="email" name="email" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors" placeholder="john@example.com">
                            </div>
                        </div>
                        
                        <div>
                            <label for="subject" class="block text-sm font-medium text-charcoal/70 mb-2">Subject</label>
                            <input type="text" id="subject" name="subject" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors" placeholder="How can we help you?">
                        </div>
                        
                        <div>
                            <label for="message" class="block text-sm font-medium text-charcoal/70 mb-2">Message</label>
                            <textarea id="message" name="message" rows="4" class="w-full bg-white border border-gray-200 rounded-xl px-4 py-3 focus:outline-none focus:ring-2 focus:ring-saffron/50 focus:border-saffron transition-colors resize-none" placeholder="Write your message here..."></textarea>
                        </div>
                        
                        <button type="submit" class="w-full bg-saffron hover:bg-ochre text-white font-bold py-4 rounded-xl transition-colors shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener("DOMContentLoaded", () => {
    if(window.gsap && window.ScrollTrigger) {
        gsap.utils.toArray('.slide-up').forEach(element => {
            gsap.from(element, {
                y: 50,
                opacity: 0,
                duration: 1,
                ease: "power3.out",
                scrollTrigger: {
                    trigger: element,
                    start: "top 85%",
                }
            });
        });
    }
});
</script>
@endsection
