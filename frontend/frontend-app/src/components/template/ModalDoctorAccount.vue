<template>
  <div v-if="isVisible" class="modal-overlay">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content bg-white position-relative"> <!-- position-relative нужен для кнопки -->
        
        <!-- Кнопка закрытия в правом верхнем углу -->
        <button
          type="button"
          class="btn-close position-absolute top-0 end-0 m-2"
          @click="$emit('close')"
        ></button>

        <div class="modal-header">
          <h5 class="modal-title">MODAL WINDOW</h5>
        </div>
        
        <div class="modal-body">
          Содержимое модалки
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "ModalDoctorAccount",
  props: {
    isVisible: {
      type: Boolean,
      default: false,
    },
  },
};
</script>

<style>
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: rgba(0, 0, 0, 0.2);
}

.modal-overlay .modal-dialog {
  pointer-events: auto;
}

.modal-content {
  background-color: white;
  padding: 50px;
  border-radius: 0.25rem;
  box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
  position: relative; 
}
</style>
