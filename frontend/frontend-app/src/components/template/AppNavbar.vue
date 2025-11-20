<template>
  <nav class="navbar navbar-light bg-light shadow-sm">
    <div class="container d-flex justify-content-between">
      <router-link to="/" class="btn btn-outline-primary" active-class="active">
        Главная
      </router-link>

      <button
        :class="['btn', isInAccount ? 'btn-danger' : 'btn-outline-primary']"
        @click="handleAccountClick"
      >
        {{ isInAccount ? 'Выйти' : 'Личный кабинет' }}
      </button>
    </div>
  </nav>
</template>

<script>
import axios from 'axios';
export default {
  name: "AppNavbar",
  computed: {
    isInAccount() {
      return this.$route.name === 'account';
    },
  },
  methods: {
    handleAccountClick() {
      const token = localStorage.getItem('token');

      if (this.isInAccount) {
         localStorage.clear();
         axios.get('/logout', {
          'headers': {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json'
          }
         })
        this.$router.push('/');
      } else if (token) {
        this.$router.push('/personalAccount');
      } else {
        this.$router.push('/login');
      }
    },
  },
};
</script>

<style>
.btn.active {
  background-color: #0d6efd;
  color: white;
}
</style>
