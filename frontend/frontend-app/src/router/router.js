import { createRouter, createWebHistory } from "vue-router";
import HomeView from "@/views/HomeView.vue";
import EntryView from "@/views/EntryView.vue";
import AccountView from "@/views/AccountView.vue";
import LoginView from "@/views/LoginView.vue";
import VerifiedCode from "@/views/VerifiedCode.vue";

const routes = [
  { path: "/", name: "Home", component: HomeView },
  { path: "/login", name: "login", component: LoginView },
  { path: "/entry", name: "entry", component: EntryView },
  { path: "/personalAccount", name: "account", component: AccountView },
  { path: "/verified-code", name: "verified", component: VerifiedCode },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem("token");

  if (to.name === "account" && !token) {
    next("/login");
  } else {
    next();
  }
});

export default router;
