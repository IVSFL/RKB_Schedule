<template>
  <div>
    <div class="main-container my-4 container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h1 class="h4 mb-0">Календарь пациентов</h1>

        <div class="d-flex gap-2">
          <button @click="lastWeek" type="button" class="btn btn-primary">
            Прошлая неделя
          </button>
          <button @click="nextWeek" type="button" class="btn btn-primary">
            Следующая неделя
          </button>
        </div>
      </div>

      <table class="table table-bordered text-center align-middle">
        <thead class="table-light align-middle">
          <tr>
            <th v-for="(day, index) in weekDays" :key="index">
              <div class="fw-bold text-capitalize">{{ day.label }}</div>
              <div class="text-muted small">{{ formatDate(day.date) }}</div>
            </th>
          </tr>
        </thead>

        <tbody>
          <tr>
            <td v-for="(day, index) in weekDays" :key="index">
              <div
                v-for="(a, i) in appointmentsByDate(day.date)"
                :key="i"
                class="border rounded p-2 mb-2"
                role="button"
                @click="openPatientModal(a.patient, a)"
              >
                Пациент:
                <strong
                  >{{ a.patient.last_name }} {{ a.patient.first_name }}</strong
                ><br />
                <small>
                  Время: {{ a.appointment_start_time.slice(0, 5) }} -
                  {{ a.appointment_end_time.slice(0, 5) }} </small
                ><br />
                <span class="badge mt-1" :class="badgeClass(a.status)">
                  {{ statusLabel(a.status) }}
                </span>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <ModalDoctorAccount
      :isVisible="showModal"
      :patient="selectedPatient"
      :a="selectedAppointment"
      @close="showModal = false"
      @updated="fetchAppointments"
    ></ModalDoctorAccount>
  </div>
</template>

<script>
import axios from "axios";
import dayjs from "dayjs";
import "dayjs/locale/ru";
dayjs.locale("ru");

import ModalDoctorAccount from "./ModalDoctorAccount.vue";

export default {
  name: "doctorAccount",
  components: {
    ModalDoctorAccount,
  },
  data() {
    return {
      currentMonday: this.getMonday(dayjs()),
      appointments: [],
      showModal: false,
      selectedPatient: null,
      selectedAppointment: null,
    };
  },
  computed: {
    weekDays() {
      return Array.from({ length: 5 }, (_, i) => {
        const date = this.currentMonday.add(i, "day");
        return {
          date,
          label: date.format("dddd"),
        };
      });
    },
  },
  methods: {
    async fetchAppointments() {
      try {
        const doctorId = localStorage.getItem("this_user_id");

        const res = await axios.get(
          `/appointments/doctor/${doctorId}`
        );
        this.appointments = res.data;
        console.log(res.data);
      } catch (err) {
        alert("ERR");
        console.error("ERROR! ", err);
      }
    },
    openPatientModal(patient, a) {
      this.selectedPatient = patient;
      this.selectedAppointment = a;
      this.showModal = true;
      console.log(this.selectedPatient);
      console.log(a);
    },
    getMonday(date) {
      const day = date.day();
      const diff = (day === 0 ? -6 : 1) - day;
      return date.add(diff, "day").startOf("day");
    },
    nextWeek() {
      this.currentMonday = this.currentMonday.add(7, "day");
    },
    lastWeek() {
      this.currentMonday = this.currentMonday.subtract(7, "day");
    },
    formatDate(date) {
      return date.format("D MMMM YYYY");
    },
    appointmentsByDate(date) {
      return this.appointments.filter((a) =>
        dayjs(a.appointment_date).isSame(date, "day")
      );
    },
    badgeClass(status) {
      switch (status) {
        case "confirmed":
          return "bg-primary";
        case "pending":
          return "bg-warning text-dark";
        case "complited":
          return "bg-success";
        case "rejected":
          return "bg-danger";
        case "missed":
          return "bg-secondary";
        default:
          return "bg-light text-dark";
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
        case "rejected":
          return "Отменено";
        default:
          return "Неизвестно";
      }
    },
  },
  mounted() {
    this.fetchAppointments();
  },
};
</script>

<style>
th {
  vertical-align: middle !important;
  height: 70px;
  min-width: 180px;
}

th .small {
  font-size: 0.9rem;
  color: #6c757d;
}

td {
  vertical-align: top !important;
}
</style>
