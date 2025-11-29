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
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "TelegramLogin",

  async mounted() {
    try {
      const tg = window.Telegram?.WebApp;
      if(tg?.initDataUnsafe?.user) {
        const telegramId = tg.initDataUnsafe.user.id;

        const res = await axios.post('/auth/telegram-webapp-login', {
          telegramId: telegramId,
        });

        const { user, related, token: authToken } = res.data;

      localStorage.setItem("token", authToken);
      localStorage.setItem("role", user.role);
      localStorage.setItem("user_id", user.user_id);
      localStorage.setItem("this_user_id", related ? related.id : "");

      this.$router.push({ name: "account" });
      }
    } catch (err) {
      alert("ERR");
      console.error("ERROR ", err);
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
