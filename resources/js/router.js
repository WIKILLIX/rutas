import { createRouter, createWebHistory } from 'vue-router';

import CalcularRuta from './Pages/Ruta/CalcularRuta.vue';

const routes = [
    {
        path: '/',
        name: 'calcular-ruta',
        component: CalcularRuta,
    },
];

export default createRouter({
    history: createWebHistory(),
    routes,
});