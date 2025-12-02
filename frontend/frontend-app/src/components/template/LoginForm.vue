<template>
  <div
    class="login-wrapper d-flex flex-column justify-content-center align-items-center container_log"
  >
    <div class="card shadow-sm p-4 rounded-3 login-card">
      <h3 class="text-center mb-4">Вход в систему</h3>

      <form @submit.prevent="handleLogin">
        <div class="mb-3">
          <label for="phone" class="form-label">Электронная почта</label>
          <input
            v-model="phone"
            type="tel"
            id="phone"
            class="form-control"
            placeholder="Введите номер телефона"
            required
          />
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Пароль</label>
          <input
            v-model="password"
            type="password"
            id="password"
            class="form-control"
            placeholder="Введите пароль"
            required
          />
        </div>

        <div
          v-if="errorMessage"
          class="alert alert-danger alert-dismissible fade show"
          role="alert"
        >
          <div class="d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
            <div class="flex-grow-1">
              <p class="mb-0" id="error-message">
                {{ errorMessage }}
              </p>
            </div>
          </div>
        </div>

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Войти</button>
        </div>

        <div class="d-grid">
          <button @click="loginTelegram()" type="button" class="btn btn-outline-info">
            Войти через Telegram
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "LoginForm",
  data() {
    return {
      phone: "",
      password: "",
      errorMessage: "",
      isLoading: false,
    };
  },
  methods: {
    async handleLogin() {
      try {
        const res = await axios.post("/login", {
          phone: this.phone,
          password: this.password,
        });

        const { token, user, related } = res.data;

        localStorage.setItem("token", token);
        localStorage.setItem("role", user.role);
        localStorage.setItem("user_id", user.user_id);
        localStorage.setItem("this_user_id", related ? related.id : "");

        this.$router.push({ name: "account" });
      } catch (err) {
        this.handleError(err);
        console.error("ERROR: ", err);
      }
    },

    loginTelegram() {
      const botUsername = 'ivsfl_bot';
      const url = `https://t.me/${botUsername}`;
      window.open(url, '_blank');
    },

    handleError(error) {
      if (error.response) {
        const status = error.response.status;

        switch (status) {
          case 422:
            this.errorMessage = "Неверный email или пароль";
            break;

          case 401:
            this.errorMessage = "Неверный email или пароль";
            break;
          default:
            this.errorMessage = "Ошибка сервера, попробуйте позже";
        }
      }
    },
  },
};
</script>

<style>
.container_log {
  margin-top: 5%;
}

.btn{
  margin-bottom: 5px;
}
</style>
