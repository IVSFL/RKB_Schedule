<template>
  <div class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="text-center p-4 shadow-lg rounded-4 login-box bg-white">
      <div
        class="spinner-border text-primary mb-3"
        role="status"
        style="width: 4rem; height: 4rem"
      >
        <span class="visually-hidden">Loading...</span>
      </div>

      <h3 class="mb-2 fw-bold text-primary">Выполняется вход…</h3>
      <p class="text-muted fs-5">Пожалуйста, подождите пару секунд</p>

      <p>{{ user }}</p>
    </div>
  </div>
</template>

<script>
import axios from "axios";


export default {
  name: "TelegramLogin",
  data() {
    return {
      user: "",
    };
  },
  async mounted() {
    try {
      const tg = window.Telegram.WebApp;

      if (!tg.initDataUnsafe || !tg.initDataUnsafe.user) {
        throw new Error("Нет данных Telegram WebApp");
      }

      //const initData = tg.initData;
      const telegramId = tg.initDataUnsafe.user.id;
      const user = tg.initDataUnsafe.user;

      this.user = user.first_name;

      const res = await axios.post("/auth/telegram-webapp-login", {
        telegram_id: telegramId,
      });

      const { user: loggedUser, related, token } = res.data;

      localStorage.setItem("token", token);
      localStorage.setItem("role", loggedUser.role);
      localStorage.setItem("user_id", loggedUser.user_id);
      localStorage.setItem("profile_id", related ? related.id : "");

      this.$router.push({ name: "account" });
    } catch (err) {
      console.error(err);
      alert("Ошибка авторизации");
    }
  },
};
</script>

<style scoped>
.login-box {
  max-width: 450px;
  border-radius: 20px;
  background: #ffffffcc;
  backdrop-filter: blur(3px);
}
</style>
