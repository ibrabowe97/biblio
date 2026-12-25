import Alpine from 'alpinejs';
import { createIcons, icons } from 'lucide';

window.Alpine = Alpine;
window.refreshIcons = () => createIcons({ icons });

document.addEventListener('DOMContentLoaded', () => {
    window.refreshIcons();
});

Alpine.start();
