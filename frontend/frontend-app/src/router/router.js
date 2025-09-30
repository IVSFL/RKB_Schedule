import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '@/views/HomeView.vue';
import EntryView from '@/views/EntryView.vue';

const routes = [
  {path: '/', name: 'Home', component: HomeView},
  {path: '/entry', name: 'entry', component: EntryView}
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

export default router;