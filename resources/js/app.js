import Alpine from 'alpinejs';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, FreeMode } from 'swiper/modules';
import 'swiper/css';
import 'swiper/css/navigation';
import 'swiper/css/pagination';

window.Alpine = Alpine;
window.gsap = gsap;
window.ScrollTrigger = ScrollTrigger;
window.Swiper = Swiper;
Swiper.use([Navigation, Pagination, Autoplay, FreeMode]);

gsap.registerPlugin(ScrollTrigger);

// Native scrolling is used on purpose: JS smooth-scroll (Lenis) made the page feel sluggish.
gsap.ticker.lagSmoothing(0);

Alpine.start();
