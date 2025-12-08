<template>
  <div v-if="isVisible" class="modal-overlay" @click.self="$emit('close')">
    <div class="modal-dialog modal-dialog-centered animate">
      <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Привязать электронную почту</h5>
          <button
            type="button"
            class="btn-close btn-close-white"
            @click="$emit('close')"
          ></button>
        </div>

        <div v-if="!isEmailSend" class="modal-body bg-light">
          <form>
            <div class="mb-3">
              <label for="codeInput" class="form-label"
                >Введите адрес электронной почты</label
              >
              <input
                v-model="email"
                type="email"
                class="form-control text-center fs-5"
                id="emailInput"
                placeholder="user@example.com"
              />
            </div>

            <button
              @click="linkEmail()"
              type="button"
              class="btn btn-primary w-100"
            >
              Отправить код подтверждения
            </button>
          </form>
        </div>
        <div v-if="isEmailSend" class="modal-body bg-light">
          <form>
            <p class="text-center text-muted">
              Мы отправили код подтверждения на вашу почту
              <strong>{{ email }}</strong>.
            </p>
            <div class="mb-3">
              <label for="codeInput" class="form-label"
                >Введите код подтверждения</label
              >
              <input
                v-model="code"
                type="text"
                class="form-control text-center fs-5"
                id="codeInput"
                placeholder="------"
              />
            </div>

            <button
              @click="verifiedCode()"
              type="button"
              class="btn btn-primary w-100"
            >
              Подтвердить почту
            </button>

            <div class="text-center mt-3">
              <small class="text-muted">Не получили код?</small><br />
              <button
                @click="linkEmail() "
                type="button"
                class="btn btn-link p-0"
              >
                Отправить снова
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "ModalEmailVerification",
  data() {
    return {
      email: "",
      code: "",
      isEmailSend: false,
    };
  },
  props: {
    isVisible: {
      type: Boolean,
      default: false,
    },
  },
  methods: {
    async linkEmail() {
      try {
        const userId = localStorage.getItem("user_id");

        const res = await axios.post("/link-email", {
          email: this.email,
          user_id: userId,
        });

        console.log(res.data);
        this.isEmailSend = true;
      } catch (err) {
        alert("ERR");
        console.error("ERROR ", err);
      }
    },
    async verifiedCode() {
      try {
        const userId = localStorage.getItem("user_id");

        const res = await axios.post(`/check-code/${userId}`, {
          code: this.code,
          email: this.email,
        });
        console.log(res.data);
      } catch (err) {
        alert("ERR");
        console.error("ERROR ", err);
      }
    },
    async resendCode() {},
  },
};
</script>

<style scoped>
/* Фон */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.35);
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding-top: 3rem;
  z-index: 1050;
  animation: fadeIn 0.25s ease-out;
}

/* Плавное появление контента */
.animate {
  animation: slideUp 0.3s ease-out;
}

/* Анимации */
@keyframes fadeIn {
  from {
    opacity: 0;
  }

  to {
    opacity: 1;
  }
}

@keyframes slideUp {
  from {
    transform: translateY(30px);
    opacity: 0;
  }

  to {
    transform: translateY(0);
    opacity: 1;
  }
}

/* Красивая карточка */
.modal-content {
  width: 450px;
  max-width: 90vw;
  background-color: white;
  border-radius: 12px;
}

.modal-header,
.modal-footer {
  padding: 1rem 1.5rem;
}

.modal-body {
  padding: 1.5rem;
}

.modal-header h5 {
  font-weight: 600;
}

.card {
  border-radius: 10px;
  background-color: #fff;
}
</style>
