<template>
  <div
    class="container d-flex justify-content-center align-items-center vh-100"
  >
    <div class="card shadow-sm p-4" style="max-width: 420px; width: 100%">
      <h4 class="text-center mb-3">Подтверждение Email</h4>
      <p class="text-center text-muted">
        Мы отправили код подтверждения на вашу почту
        <strong>example@mail.com</strong>.
      </p>

      <form>
        <div class="mb-3">
          <label for="codeInput" class="form-label">Введите код</label>
          <input
            v-model="code"
            type="text"
            class="form-control text-center fs-5"
            id="codeInput"
            maxlength="6"
            placeholder="------"
          />
        </div>

        <button @click="checkCode()" type="button" class="btn btn-primary w-100">
          Подтвердить
        </button>

        <div class="text-center mt-3">
          <small class="text-muted">Не получили код?</small><br />
          <button @click="resendCode()" type="button" class="btn btn-link p-0">
            Отправить снова
          </button>
        </div>
      </form>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  data() {
    return {
      code: "",
    };
  },
  methods: {
    async checkCode() {
      try {
        const userId = localStorage.getItem("this_user_id");
        const res = await axios.post(`/check-code/${userId}`, {
          code: this.code,
        });
        console.log(res.data);
        const token = res.data.token;
        localStorage.setItem("token", token)
        this.$router.push({name: "account"});
      } catch (err) {
        alert('ERR');
        console.error('ERROR ', err);
      }
    },
  },
};
</script>
