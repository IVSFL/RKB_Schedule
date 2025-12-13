<template>
  <div class="main-container container">
    <div class="container-fluid">
      <div class="row">
        <!-- SIDEBAR -->
        <div class="col-3 bg-light border-end vh-100 p-3">
          <h5>Админ панель</h5>
          <ul class="nav flex-column">
            <li class="nav-item">
              <a class="nav-link link" @click="currentView = 'addManagement'"
                >Добавить врача</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link link" @click="currentView = 'patientList'"
                >Список пользователей</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link link" @click="currentView = 'doctorList'"
                >Список врачей</a
              >
            </li>
            <li class="nav-item">
              <a class="nav-link link" @click="currentView = 'commands'"
                >Команды</a
              >
            </li>
          </ul>
        </div>

        <div class="col-9 p-4">
          <!-- FORM ADD DOCTOR -->
          <div v-if="currentView === 'addManagement'">
            <h4>Добавить врача</h4>
            <form>
              <div class="mb-3">
                <label for="last-name" class="form-label">Фамилия</label>
                <input
                  v-model="lastName"
                  type="tel"
                  id="last-name"
                  class="form-control"
                  placeholder="Введите фамилию"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="first-name" class="form-label">Имя</label>
                <input
                  v-model="firstName"
                  type="tel"
                  id="first-name"
                  class="form-control"
                  placeholder="Введите имя"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="middle-name" class="form-label">Отчество</label>
                <input
                  v-model="middleName"
                  type="tel"
                  id="middle-name"
                  class="form-control"
                  placeholder="Введите отчество"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="phone" class="form-label">Номер телефона</label>
                <input
                  v-model="phone"
                  type="tel"
                  id="phone"
                  class="form-control"
                  placeholder="Введите номер телефона"
                  required
                />
              </div>
              <div class="mb-3">
                <label for="password" class="form-label">Пароль</label>
                <input
                  v-model="password"
                  type="password"
                  id="password"
                  class="form-control"
                  placeholder="Введите пароль"
                  required
                />
              </div>

              <div
                v-if="errorMessage"
                class="alert alert-danger alert-dismissible fade show"
                role="alert"
              >
                <div class="d-flex align-items-center">
                  <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                  <div class="flex-grow-1">
                    <p class="mb-0" id="error-message">
                      {{ errorMessage }}
                    </p>
                  </div>
                </div>
              </div>

              <div class="d-grid">
                <button
                  type="button"
                  class="btn btn-primary"
                  @click="addDoctor"
                >
                  Добавить пользователя с ролью доктор
                </button>
              </div>
              <div class="d-grid">
                <button type="button" class="btn btn-primary" @click="addAdmin">
                  Добавить пользователя с ролью администратор
                </button>
              </div>
            </form>
          </div>

          <!-- PATIENT LIST -->
          <div v-if="currentView === 'patientList'">
            <div class="row">
              <div class="col-12">
                <div v-for="p in patients" :key="p.id">
                  <div class="card" style="margin-bottom: 5px">
                    <div class="card-body status-green"
                    v-if="p.confirmed_at"
                    >
                      <h5 class="card-title">
                        {{ p.last_name }} {{ p.first_name }} {{ p.middle_name }}
                      </h5>
                      <p class="card-text">
                        <strong
                          >Время регистрации:
                          {{ formatDate(p.created_at) }}</strong
                        >
                        <br />
                        <strong
                          >Время последнего изменения:
                          {{ formatDate(p.updated_at) }}</strong
                        >
                        <br />
                        Номер телефона: {{ p.phone }} <br />
                        Система уведомлений:
                        {{ notificationLabel(p.notification_type) }} <br />
                      </p>
                      <button @click="deleteUser(p)" class="btn btn-primary">Удалить пользователя</button>
                    </div>

                    <div class="card-body status-red"
                    v-if="p.confirmed_at === null"
                    >
                      <h5 class="card-title">
                        {{ p.last_name }} {{ p.first_name }} {{ p.middle_name }}
                      </h5>
                      <p class="card-text">
                        <strong
                          >Время регистрации:
                          {{ formatDate(p.created_at) }}</strong
                        >
                        <br />
                        <strong
                          >Время последнего изменения:
                          {{ formatDate(p.updated_at) }}</strong
                        >
                        <br />
                        Номер телефона: {{ p.phone }} <br />
                        Система уведомлений:
                        {{ notificationLabel(p.notification_type) }} <br />
                      </p>
                      <button class="btn btn-primary">Удалить пользователя</button>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- DOCTOR LIST -->
          <div v-if="currentView === 'doctorList'">
            <div class="row">
              <div class="col-12">
                <div
                  class="card"
                  v-for="d in doctors"
                  :key="d.id"
                  style="margin-bottom: 5px"
                >
                  <div class="card-body">
                    <h5 class="card-title">
                      {{ d.last_name }} {{ d.first_name }} {{ d.middle_name }}
                    </h5>
                    <p class="card-text">
                      <strong
                        >Время регистрации:
                        {{ formatDate(d.created_at) }}</strong
                      >
                      <br />
                      <strong
                        >Время последнего изменения:
                        {{ formatDate(d.updated_at) }}</strong
                      >
                      <br />
                      Номер телефона: {{ d.phone }} <br />
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- COMMAND -->
          <div v-if="currentView === 'commands'">
            <h4>Команды</h4>
            <div class="mt-3 d-flex gap-3">
              <button class="btn btn-primary" @click="sendNotification">
                Отправить уведомления
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "axios";

export default {
  name: "AdminAccount",
  data() {
    return {
      currentView: "addManagement",
      lastName: "",
      firstName: "",
      middleName: "",
      phone: "",
      password: "",
      patients: [],
      doctors: [],
    };
  },
  methods: {
    async addDoctor() {
      const token = localStorage.getItem("token");
      await axios.post(
        "admin/register/doctor",
        {
          last_name: this.lastName,
          first_name: this.firstName,
          middle_name: this.middleName,
          phone: this.phone,
          password: this.password,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
          },
        }
      );
    },
    async addAdmin() {
      const token = localStorage.getItem("token");
      await axios.post(
        "admin/register/admin",
        {
          last_name: this.lastName,
          first_name: this.firstName,
          middle_name: this.middleName,
          phone: this.phone,
          password: this.password,
        },
        {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
          },
        }
      );
    },
    async fetchPatient() {
      try {
        const token = localStorage.getItem("token");
        const res = await axios.get("admin/patients", {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
          },
        });
        this.patients = res.data;
        console.log(this.patients);
      } catch (err) {
        console.error(err);
      }
    },
    async fetchDoctor() {
      try {
        const token = localStorage.getItem("token");
        const res = await axios.get("admin/doctors", {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
          },
        });
        this.doctors = res.data;
        console.log(this.doctors);
      } catch (err) {
        console.error(err);
      }
    },
    async sendNotification() {
      const token = localStorage.getItem("token");
      await axios.get("admin/start-command", {
        headers: {
          Authorization: `Bearer ${token}`,
          "Content-Type": "application/json",
        },
      });
    },
    async deleteUser() {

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
    formatDate(dateString) {
      const dateObject = new Date(dateString);
      const optionsDateOnly = {
        year: "numeric",
        month: "long",
        day: "numeric",
      };
      const formattedDate = dateObject.toLocaleDateString(
        "ru-RU",
        optionsDateOnly
      );

      return formattedDate;
    },
  },
  mounted() {
    this.fetchPatient();
    this.fetchDoctor();
  },
};
</script>

<style scoped>
.link {
  cursor: pointer;
}

.status-green {
  background-color: rgba(0, 128, 0, 0.384);
  opacity: 1;
}

.status-red {
  background-color: rgba(255, 0, 0, 0.384);
  opacity: 1;
}
</style>
