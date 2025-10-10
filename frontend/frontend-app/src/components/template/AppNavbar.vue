<template>
  <nav class="navbar navbar-light bg-light shadow-sm">
    <div class="container d-flex justify-content-between">
      <router-link to="/" class="btn btn-outline-primary" active-class="active">
        Главная
      </router-link>

      <router-link
        to="/personalAccount"
        class="btn btn-outline-primary"
        active-class="active"
      >
        Личный кабинет
      </router-link>
    </div>
  </nav>
</template>

<script>
export default {
  name: "AppNavbar",
};
</script>

<style>
/* Добавляем стиль для активной кнопки */
.btn.active {
  background-color: #0d6efd;
  color: white;
}
</style>
