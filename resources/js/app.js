import './bootstrap';

import Alpine from 'alpinejs';
import { mountHomePage } from './components/HomePage';

window.Alpine = Alpine;

Alpine.start();
mountHomePage();
