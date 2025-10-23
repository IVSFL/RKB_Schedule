<template>
  <div>
    <div class="main-container my-4 container">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="btn-group" role="group">
          <button
            @click="showCalendar = true"
            type="button"
            class="btn"
            :class="
              activeView === 'calendar' ? 'btn-primary' : 'btn-outline-primary'
            "
          >
            Календарь
          </button>
          <button
            @click="(showCalendar = false), fetchDate()"
            type="button"
            class="btn"
            :class="
              activeView === 'addPatient'
                ? 'btn-primary'
                : 'btn-outline-primary'
            "
          >
            Записать пациента
          </button>
        </div>
        <div v-if="showCalendar" class="d-flex gap-2">
          <button @click="lastWeek" type="button" class="btn btn-primary">
            Прошлая неделя
          </button>
          <button @click="nextWeek" type="button" class="btn btn-primary">
            Следующая неделя
          </button>
        </div>
      </div>

      <table
        v-if="showCalendar"
        class="table table-bordered text-center align-middle"
      >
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

      <div v-if="!showCalendar">
        <div class="card">
          <div class="card-body">
            <!-- Поиск пациента -->
            <div class="mb-4">
              <label class="form-label fw-bold">Поиск пациента</label>
              <div class="input-group">
                <input
                  type="text"
                  class="form-control"
                  placeholder="Введите ФИО"
                  v-model="searchQuery"
                />
                <button class="btn btn-outline-secondary" type="button">
                  <i class="bi bi-search"></i>
                </button>
              </div>

              <!-- Результаты поиска -->
              <div v-if="searchResults.length > 0" class="mt-2">
                <div class="list-group">
                  <button
                    type="button"
                    class="list-group-item list-group-item-action"
                    v-for="patient in searchResults"
                    :key="patient.id"
                    @click="selectPatientFromSearch(patient)"
                  >
                    <div
                      class="d-flex justify-content-between align-items-center"
                    >
                      <div>
                        <strong
                          >{{ patient.last_name }} {{ patient.first_name }}
                          {{ patient.middle_name }}</strong
                        >
                        <br />
                        <small class="text-muted">{{ patient.phone }}</small>
                      </div>
                      <i class="bi bi-chevron-right"></i>
                    </div>
                  </button>
                </div>
              </div>
            </div>

            <!-- Выбранный пациент -->
            <div
              v-if="selectedPatientFromSearch"
              class="mb-4 p-3 border rounded bg-light"
            >
              <div class="d-flex justify-content-between align-items-center">
                <div>
                  <h6 class="mb-1">Выбранный пациент:</h6>
                  <strong
                    >{{ selectedPatientFromSearch.last_name }}
                    {{ selectedPatientFromSearch.first_name }}
                    {{ selectedPatientFromSearch.middle_name }}</strong
                  >
                  <div class="text-muted small">
                    {{ selectedPatientFromSearch.phone }}
                  </div>
                </div>
                <button type="button" class="btn btn-sm btn-outline-danger">
                  <i class="bi bi-x"></i>
                </button>
              </div>
            </div>

            <!-- Дата и время -->
            <div class="mb-4">
              <div class="row">
                <div class="col-md-6">
                  <label class="form-label fw-bold">Дата приема</label>
                  <select v-model="date" class="form-select">
                    <option selected disabled>Выберите дату:</option>
                    <option v-for="d in dates" :key="d.value" :value="d.value">
                      {{ d.label }}
                    </option>
                  </select>
                </div>
                <div class="col-md-6">
                  <label class="form-label fw-bold">Время приема</label>
                  <select v-model="time" class="form-select">
                    <option selected disabled>Время приема:</option>
                    <option v-for="t in times" :key="t.time_start" :value="t">
                      {{ t.start_time }} - {{ t.end_time }}
                    </option>
                  </select>
                </div>
              </div>

              <!-- Кнопка добавить дату -->
              <div class="mt-3">
                <button
                  @click="addDate()"
                  type="button"
                  class="btn btn-outline-primary"
                >
                  <i class="bi bi-plus-circle"></i> Добавить дату
                </button>
              </div>
            </div>

            <!-- Список выбранных дат -->
            <div v-if="selectedDateTime.length > 0" class="mb-4">
              <h6 class="fw-bold">Выбранные даты приема:</h6>
              <div class="list-group">
                <div
                  class="list-group-item d-flex justify-content-between align-items-center"
                >
                  <div v-for="(item, index) in selectedDateTime" :key="index">
                    <strong
                      >{{ formatStringDate(item.date) }}. Время:
                      {{ item.start_time }} - {{ item.end_time }}</strong
                    >
                  </div>
                  <button type="button" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-trash"></i>
                  </button>
                </div>
              </div>
            </div>

            <!-- Кнопки действия -->
            <div class="d-flex gap-2">
              <button
                @click="makeAppointment()"
                type="button"
                class="btn btn-success"
              >
                <i class="bi bi-check-circle"></i> Записать пациента
              </button>
            </div>
          </div>
        </div>
      </div>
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
      showCalendar: true,
      confirmedPatient: [],
      searchQuery: "",
      selectedPatientFromSearch: null,
      date: "",
      time: "",
      dates: [],
      times: [],
      selectedDateTime: [],
    };
  },
  watch: {
    async date(newDate) {
      if (newDate) {
        const res = await axios.get("/available_time", {
          params: { date: newDate },
        });
        this.times = res.data;
      }
    },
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
    searchResults() {
      if (this.searchQuery.length < 2) {
        return [];
      }

      const query = this.searchQuery.toLocaleLowerCase().trim();

      return this.confirmedPatient.filter((patient) => {
        const fullName =
          `${patient.last_name} ${patient.first_name} ${patient.middle_name}`.toLocaleLowerCase();

        return fullName.includes(query);
      });
    },
  },
  methods: {
    async fetchDate() {
      const res = await axios.get("available_date");
      const receivedDate = res.data;
      this.dates = receivedDate.map((d) => {
        const day = new Date(d);
        return {
          value: d,
          label: day
            .toLocaleDateString("ru-RU", {
              day: "numeric",
              month: "long",
              year: "numeric",
            })
            .replace(" .г", ""),
        };
      });
    },
    async fetchAppointments() {
      try {
        const doctorId = localStorage.getItem("this_user_id");

        const res = await axios.get(`/appointments/doctor/${doctorId}`);
        this.appointments = res.data;
        console.log(res.data);
      } catch (err) {
        alert("ERR");
        console.error("ERROR! ", err);
      }
    },
    async fetchConfirmedPatient() {
      try {
        const res = await axios.get("/patients/confirm");
        this.confirmedPatient = res.data;
        console.log(res.data);
      } catch (err) {
        console.log("ERR ", err);
      }
    },
    addDate() {
      if (this.date && this.time) {
        const newDateTime = {
          date: this.date,
          start_time: this.time.start_time,
          end_time: this.time.end_time,
          patientId: this.selectedPatientFromSearch.id,
        };
        this.selectedDateTime.push(newDateTime);
      }
      this.date = "";
      this.time = "";
      console.log(this.selectedDateTime);
    },
    async makeAppointment() {
      try {
        const doctorId = localStorage.getItem("this_user_id");
        for (const item of this.selectedDateTime) {
          const res = await axios.post("/appointments", {
            patient_id: item.patientId,
            doctor_id: doctorId,
            type_id: 1,
            appointment_date: item.date,
            appointment_start_time: item.start_time,
            appointment_end_time: item.end_time,
          });
          console.log(res);
        }
      } catch (err) {
        console.error("ERR! ", err);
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
    selectPatientFromSearch(patient) {
      this.selectedPatientFromSearch = patient;
      this.searchQuery = "";
      this.searchResults = [];
    },
    formatStringDate(dateString) {
      return dayjs(dateString).format("D MMMM YYYY");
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
    this.fetchConfirmedPatient();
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
