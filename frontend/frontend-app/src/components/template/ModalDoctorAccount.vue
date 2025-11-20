<template>
  <div v-if="isVisible" class="modal-overlay" @click.self="$emit('close')">
    <div class="modal-dialog modal-dialog-centered animate">
      <div class="modal-content shadow-lg border-0 rounded-4 overflow-hidden">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Информация о пациенте</h5>
          <button
            type="button"
            class="btn-close btn-close-white"
            @click="$emit('close')"
          ></button>
        </div>

        <div class="modal-body bg-light">
          <div v-if="patient" class="card border-0 shadow-sm p-3">
            <div class="d-flex align-items-center mb-3">
              <div
                class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                style="width: 60px; height: 60px; font-size: 24px"
              >
                {{ patient.first_name[0] }}{{ patient.last_name[0] }}
              </div>
              <div>
                <h5 class="mb-1">
                  {{ patient.last_name }} {{ patient.first_name }}
                  {{ patient.middle_name }}
                </h5>
                <p class="text-muted mb-0">Пациент #{{ patient.id }}</p>
                <div v-if="localPatient.confirmed_at === null">
                  <button
                    @click="confirmPatient"
                    class="btn btn-primary"
                    style="margin-top: 0.2rem"
                  >
                    Подтвердить пользователя
                  </button>
                </div>
                <strong v-if="localPatient.confirmed_at" class="text-success">
                  Пациент подтверждён! <br />
                  {{ labelStatus(localAppointment.status) }}
                </strong>
              </div>
            </div>

            <hr />

            <ul class="list-unstyled mb-0">
              <li>
                <strong>📅 Дата рождения:</strong> {{ patient.birth_date }}
              </li>
              <li><strong>📞 Телефон:</strong> {{ patient.phone }}</li>
            </ul>

            <div class="mt3" v-if="localAppointment">
              <label for="statusPatient" class="form-label"
                >Статус записи:</label
              >
              <select
                id="statusPatient"
                class="form-select"
                v-model="statusPatient"
              >
                <option value="" disabled>Изменить статус, заявки</option>
                <option
                  v-for="status in filterStatus"
                  :key="status"
                  :value="status"
                >
                  {{ labelStatus(status) }}
                </option>
              </select>
            </div>
          </div>

          <div v-else class="text-center text-muted py-4">
            Нет данных о пациенте
          </div>
        </div>

        <div class="modal-footer bg-white border-0">
          <button
            class="btn btn-secondary"
            style="margin-right: 0.5rem"
            @click="$emit('close')"
          >
            Закрыть
          </button>
          <button
            class="btn btn-primary"
            style="margin-right: 0.5rem"
            @click="saveStatus"
          >
            Сохранить
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "ModalDoctorAccount",
  data() {
    return {
      localPatient: null,
      localAppointment: null,
      statusPatient: "",
      appointmentStatus: ["confirmed", "pending", "complited", "rejected"],
      filterStatus: [],
    };
  },
  props: {
    isVisible: {
      type: Boolean,
      default: false,
    },
    patient: {
      type: Object,
      default: null,
    },
    a: {
      type: Object,
      default: null,
    },
  },
  methods: {
    async confirmPatient() {
      try {
        const doctorId = localStorage.getItem("this_user_id");
        const patientId = this.patient.id;
        const token = localStorage.getItem("token");

        const res = await axios.put(
          `doctor/patient/confirm/${patientId}/${doctorId}`,
          {}, // тело пустое
          {
            // тут headers !!!
            headers: {
              Authorization: `Bearer ${token}`,
              "Content-Type": "application/json",
            },
          }
        );

        this.localPatient = res.data;
      } catch (err) {
        alert("ERR");
        console.error(err);
      }
    },
    filterAppointment(currentStatus) {
      this.filterStatus = [];
      this.filterStatus = this.appointmentStatus.filter(
        (ap) => ap !== currentStatus
      );
      console.log(this.filterStatus);
    },
    labelStatus(status) {
      switch (status) {
        case "confirmed":
          return "Подтвержден";
        case "pending":
          return "Ожидает подтверждения";
        case "complited":
          return "Завершено";
        case "rejected":
          return "Отменено";
        default:
          return "Неизвестно";
      }
    },
    async saveStatus() {
      try {
        const appointmentId = this.localAppointment.id;
        const token = localStorage.getItem("token");

        const res = await axios.put(
          `/doctor/appointments/${appointmentId}`,
          { status: this.statusPatient }, // <-- ТЕЛО ЗАПРОСА
          {
            headers: {
              Authorization: `Bearer ${token}`,
              "Content-Type": "application/json",
            },
          }
        );
        console.log(res.data);
        this.localAppointment.status = this.statusPatient;
        this.$emit("updated");
      } catch (err) {
        alert("ERR");
        console.error("ERROR! ", err);
      }
    },
  },
  mounted() {},
  watch: {
    patient(newValue) {
      this.localPatient = { ...newValue };
    },
    async a(newValue) {
      this.localAppointment = { ...newValue };
      console.log(this.localAppointment);
      this.filterAppointment(this.localAppointment.status);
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
