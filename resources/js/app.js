import './bootstrap';
import './auth.js';


// resources/js/app.js
import Swal from 'sweetalert2';

// Expose Swal to the global window object so Alpine can access it.
window.Swal = Swal;

// Mendengarkan sinyal 'swal:success'
window.addEventListener('swal:success', event => {
    Swal.fire({
        icon: 'success',
        title: event.detail.title,
        text: event.detail.text,
        showConfirmButton: false,
        timer: 2000
    });
});

// Mendengarkan sinyal 'swal:error'
window.addEventListener('swal:error', event => {
    Swal.fire({
        icon: 'error',
        title: event.detail.title,
        text: event.detail.text,
        showConfirmButton: true
    });
});

import Alpine from 'alpinejs'
 
window.Alpine = Alpine
 
Alpine.start()