<template>
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm p-4 rounded-3 text-center">
          <h1 class="h4 mb-3">Добро пожаловать!</h1>
          <p class="mb-4">
            Войдите в личный кабинет или запишитесь на первичный прием.
          </p>
          <div class="row g-3">
            <div class="col-12 col-md-6">
              <button @click="goToEntry" type="button" class="btn btn-primary w-100">
                Записаться на прием
              </button>
            </div>
            <div class="col-12 col-md-6">
              <button @click="goToLogin" type="button" class="btn btn-primary w-100">Войти</button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'AuthPrompt',
  methods:{
    goToEntry(){
      this.$router.push({ name: 'entry' });
    },
    goToLogin(){
      this.$router.push({ name: 'login' })
    }
  }
};
</script>
