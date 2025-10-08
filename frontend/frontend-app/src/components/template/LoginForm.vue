<template>
  <div
    class="login-wrapper d-flex flex-column justify-content-center align-items-center container_log"
  >
    <div class="card shadow-sm p-4 rounded-3 login-card">
      <h3 class="text-center mb-4">Вход в систему</h3>

      <form @submit.prevent="handleLogin">
        <div class="mb-3">
          <label for="email" class="form-label">Электронная почта</label>
          <input
            v-model="email"
            type="email"
            id="email"
            class="form-control"
            placeholder="Введите email"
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

        <div class="d-grid">
          <button type="submit" class="btn btn-primary">Войти</button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from 'axios';

export default {
  name: "LoginForm",
  data() {
    return {
      email: '',
      password: '',
    }
  },
  methods: {
    async handleLogin() {
      try{
        const res = await axios.post('http://127.0.0.1:8000/api/login', {
          email: this.email,
          password: this.password,
        });

        const { token, user, related } = res.data;

        localStorage.setItem('token', token);
        localStorage.setItem('role', user.role);
        localStorage.setItem('user_id', user.user_id);
        localStorage.setItem('this_user_id', related ? related.id : '');

        this.$router.push({ name: 'account' });
      } catch(err) {
          alert('ERR');
          console.error('ERROR: ', err);
        }
    }
  }
};
</script>

<style>
.container_log {
  margin-top: 5%;
}
</style>
