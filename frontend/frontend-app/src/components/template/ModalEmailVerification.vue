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

        <div class="modal-body bg-light">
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

            <button
              @click="checkCode()"
              type="button"
              class="btn btn-primary w-100"
            >
              Подтвердить
            </button>

            <div class="text-center mt-3">
              <small class="text-muted">Не получили код?</small><br />
              <button
                @click="resendCode()"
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
export default {
  name: "ModalEmailVerification",
  data() {
    return {
      email: "",
    };
  },
  props: {
    isVisible: {
      type: Boolean,
      default: false,
    },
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
