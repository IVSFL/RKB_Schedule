import { createRouter, createWebHashHistory } from "vue-router";
import HomeView from "@/views/HomeView.vue";
import EntryView from "@/views/EntryView.vue";
import AccountView from "@/views/AccountView.vue";
import LoginView from "@/views/LoginView.vue";
import VerifiedCode from "@/views/VerifiedCode.vue";
import TelegramLoginView from "@/views/TelegramLoginView.vue";
import EmailNotification from "@/views/EmailNotification.vue";

const routes = [
  { path: "/", name: "Home", component: HomeView },
  { path: "/login", name: "login", component: LoginView },
  { path: "/entry", name: "entry", component: EntryView },
  { path: "/personalAccount", name: "account", component: AccountView },
  { path: "/verified-code", name: "verified", component: VerifiedCode },
  {
    path: "/login/telegram",
    name: "telegram-login",
    component: TelegramLoginView,
  },
  {
    path: "/notification",
    name: "email-notification",
    component: EmailNotification,
  },
];

const router = createRouter({
  history: createWebHashHistory(),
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
