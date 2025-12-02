<template>
  <div>
    <div class="container my-4">
      <div class="card shadow-sm p-4 rounded-3">
        <h5 class="mb-3 text-center">Настройки уведомлений</h5>

        <div class="mb-3">
          <label for="notification-type" class="form-label"
            >Тип уведомления</label
          >

          <select
            v-model="selectedNotificationType"
            class="form-select"
            id="notification-type"
          >
            <option :value="notificationType" disabled>
              {{ notificationLabel(notificationType) }}
            </option>

            <option
              v-for="(item, index) in filteredNotificationTypes"
              :key="index"
              :value="item"
            >
              {{ notificationLabel(item) }}
            </option>
          </select>
        </div>

        <div class="d-grid">
          <button
            @click="sendNotificationType"
            type="button"
            class="btn btn-primary"
          >
            Сохранить
          </button>
        </div>
      </div>

      <div class="mb-3 text-center">
        <button @click="connectTelegram" class="btn btn-primary">
          Привязать Telegram
        </button>
      </div>

      <div class="mb-3 text-center">
        <button @click="openModalEmailVerification" class="btn btn-primary">
          Привязать электронную почту
        </button>
      </div>
    </div>

    <div class="container my-4">
      <div class="card shadow-sm p-4 rounded-3">
        <h1 class="h4 mb-4 text-center">Мои записи к врачу</h1>

        <div v-if="appointments.length === 0" class="text-center text-muted">
          У вас нет записей к врачу
        </div>

        <div class="row g-3">
          <div v-for="a in appointments" :key="a.id" class="col-md-4 col-lg-3">
            <div class="card shadow-sm p-3 h-100">
              <h5 class="card-title mb-2">
                {{ formatDate(a.appointment_date) }}
              </h5>

              <p class="card-text mb-1">
                Врач:
                <strong
                  >{{ a.doctor.first_name }} {{ a.doctor.last_name }}</strong
                >
              </p>

              <p class="mb-1">
                Время: {{ a.appointment_start_time.slice(0, 5) }} -
                {{ a.appointment_end_time.slice(0, 5) }}
              </p>

              <span class="badge" :class="badgeClass(a.status)">
                {{ statusLabel(a.status) }}
              </span>
            </div>
          </div>
        </div>
      </div>
    </div>

    <ModalEmailVerificationVue
      :isVisible="showModal"
      @close="showModal = false"
    ></ModalEmailVerificationVue>
  </div>
</template>

<script>
import axios from "axios";

import ModalEmailVerificationVue from './ModalEmailVerification.vue';

export default {
  name: "PatientAccount",
components: {
    ModalEmailVerificationVue,
  },
  data() {
    return {
      appointments: [],
      notificationType: "",
      notificationTypes: ["phone", "telegram", "sms", "email"],
      selectedNotificationType: "",
      showModal: false,
    };
  },

  computed: {
    filteredNotificationTypes() {
      return this.notificationTypes.filter(
        (item) => item !== this.notificationType
      );
    },
  },

  mounted() {
    this.fetchAppointments();
    this.getNotificationType();
  },

  methods: {
    connectTelegram() {
      const patientId = localStorage.getItem("this_user_id");
      const botUsername = "ivsfl_bot";
      const url = `https://t.me/${botUsername}?start=${patientId}`;
      window.open(url, "_blank");
    },

    openModalEmailVerification(){
      this.showModal = true;
    },

    formatDate(date) {
      return new Date(date).toLocaleDateString("ru-RU", {
        day: "numeric",
        month: "long",
        year: "numeric",
      });
    },

    async fetchAppointments() {
      try {
        const patientId = localStorage.getItem("this_user_id");
        const token = localStorage.getItem("token");

        const res = await axios.get(
          `/patient/appointments/patient/${patientId}`,
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          }
        );

        this.appointments = res.data;
      } catch (err) {
        alert("Ошибка загрузки записей");
        console.error(err);
      }
    },

    async getNotificationType() {
      try {
        const patientId = localStorage.getItem("this_user_id");
        const token = localStorage.getItem("token");

        const res = await axios.get(
          `/patient/patients/notification-type/${patientId}`,
          {
            headers: {
              Authorization: `Bearer ${token}`,
            },
          }
        );

        this.notificationType = res.data;
        this.selectedNotificationType = res.data;
      } catch (err) {
        alert("Ошибка загрузки типа уведомлений");
        console.error(err);
      }
    },

    async sendNotificationType() {
      try {
        const patientId = localStorage.getItem("this_user_id");
        const token = localStorage.getItem("token");
        const system = this.selectedNotificationType;

        await axios.put(
          `/patient/patients/notification-type/${patientId}/${system}`,
          {},
          {
            headers: {
              Authorization: `Bearer ${token}`,
              "Content-Type": "application/json",
            },
          }
        );

        alert("Тип уведомлений сохранён!");
      } catch (err) {
        alert("Ошибка сохранения уведомлений");
        console.error(err);
      }
    },

    badgeClass(status) {
      switch (status) {
        case "confirmed":
          return "bg-primary";
        case "pending":
          return "bg-warning text-dark";
        case "complited":
          return "bg-success";
        case "cancelled":
          return "bg-danger";
        default:
          return "bg-secondary";
      }
    },

    notificationLabel(type) {
      switch (type) {
        case "phone":
          return "Звонок по телефону";
        case "telegram":
          return "Telegram";
        case "sms":
          return "СМС сообщение";
        case "email":
          return "Письмо на почту";
        default:
          return "Неизвестно";
      }
    },

    statusLabel(status) {
      switch (status) {
        case "confirmed":
          return "Подтвержден";
        case "pending":
          return "Ожидает подтверждения";
        case "complited":
          return "Завершено";
        case "cancelled":
          return "Отменено";
        default:
          return "Неизвестно";
      }
    },
  },
};
</script>
