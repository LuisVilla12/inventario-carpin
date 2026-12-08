import Alpine from 'alpinejs';
import { Notyf } from 'notyf';
import 'notyf/notyf.min.css';
window.Alpine = Alpine;

Alpine.start();


// Hacemos la instancia accesible globalmente en window
window.notyf = new Notyf({
    duration: 3500,
    position: {
        x: 'right',
        y: 'top',
    },
    dismissible: true
});
