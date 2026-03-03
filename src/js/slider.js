import Swiper, { Navigation } from 'swiper'; // { Navigation } las llaves son un export nombrado, export default es para importar todo el modulo Swiper y export nombrado es para importar solo una funcion especifica
import 'swiper/css';
import 'swiper/css/navigation';

document.addEventListener('DOMContentLoaded', function() {
    if (document.querySelector('.slider')) {
        const opciones = {
            slidesPerView: 1, // Cantidad de slides que se muestran
            spaceBetween: 15, // Espacio entre slides
            freeMode: true, // Para que se pueda mover libremente
            navigation: {
                nextEl: '.swiper-button-next',
                prevEl: '.swiper-button-prev',
            },
            breakpoints: { // Para que se adapte a diferentes tamaños de pantalla (Media queries)
                768: {
                    slidesPerView: 2,
                },
                1024: {
                    slidesPerView: 3,
                },
                1200: {
                    slidesPerView: 4,
                },
            }
        }

        Swiper.use([Navigation]); // Para que funcione el boton de siguiente y anterior
        new Swiper('.slider', opciones)
    }
});
