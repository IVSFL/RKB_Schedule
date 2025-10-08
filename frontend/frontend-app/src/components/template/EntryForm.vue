<template>
  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow-sm p-4 rounded-3">
          <h1 class="h4 mb-4 text-center">Записаться к врачу</h1>
          <form @submit.prevent="handleSubmit">
            <div class="mb-3">
              <label for="exampleInputSurname" class="form-label"
                >Фамилия</label
              >
              <input
                v-model="last_name"
                type="text"
                class="form-control"
                id="exampleInputSurname"
                placeholder="Введите фамилию"
              />
            </div>
            <div class="mb-3">
              <label for="exampleInputName" class="form-label">Имя</label>
              <input
                v-model="first_name"
                type="text"
                class="form-control"
                id="exampleInputName"
                placeholder="Введите имя"
              />
            </div>
            <div class="mb-3">
              <label for="exampleInputPatronymic" class="form-label"
                >Отчество</label
              >
              <input
                v-model="middle_name"
                type="text"
                class="form-control"
                id="exampleInputPatronymic"
                placeholder="Введите отчество"
              />
            </div>
            <div class="mb-3">
              <label for="exampleInputTel" class="form-label"
                >Номер телефона</label
              >
              <input
                v-model="phone"
                type="tel"
                class="form-control"
                id="exampleInputTel"
                placeholder="Введите номер телефона"
              />
            </div>
            <div class="mb-3">
              <label for="exampleInputEmail" class="form-label"
                >Электронная почта</label
              >
              <input
                v-model="email"
                type="email"
                class="form-control"
                id="exampleInputEmail"
                placeholder="Введите электронную почту"
              />
            </div>

            <div class="mb-3">
              <label for="exampleInputPassword" class="form-label"
                >Пароль</label
              >
              <input
                v-model="password"
                type="password"
                class="form-control"
                id="exampleInputEmail"
                placeholder="Введите пароль"
              />
            </div>

            <div class="mb-3">
              <label for="dateOfBirth" class="form-label">Дата рождения:</label>
              <input
                v-model="birth_date"
                type="date"
                class="form-control"
                id="dateOfBirth"
                name="dateOfBirth"
              />
            </div>

            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="date-select" class="form-label"
                    >Дата приема</label
                  >
                  <select v-model="date" class="form-select" id="date-select">
                    <option selected disabled>Выберите дату</option>
                    <option v-for="d in dates" :key="d.value" :value="d.value">
                      {{ d.label }}
                    </option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="time-select" class="form-label"
                    >Время приема</label
                  >
                  <select
                    v-model="selectedSlot"
                    class="form-select"
                    id="time-select"
                  >
                    <option selected disabled>Выберите время</option>
                    <option
                      v-for="(slot, index) in times"
                      :key="index"
                      :value="slot"
                    >
                      {{ slot.start_time }} - {{ slot.end_time }}
                    </option>
                  </select>
                </div>
              </div>
            </div>
            <div class="d-grid">
              <button type="submit" class="btn btn-primary">Записаться</button>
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
  name: "EntryForm",
  data() {
    return {
      form: {
        last_name: "",
        first_name: "",
        middle_name: "",
        phone: "",
        email: "",
        password: "",
        birth_date: "",
      },
      date: "",
      time: "",
      dates: [],
      times: [],
    };
  },
  async mounted() {
    const res = await axios.get("http://127.0.0.1:8000/api/available_date");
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
          .replace(" г.", ""),
      };
    });
    //this.dates = res.data;
  },
  watch: {
    async date(newDate) {
      if (newDate) {
        const res = await axios.get(
          "http://127.0.0.1:8000/api/available_time",
          {
            params: { date: newDate },
          }
        );
        this.times = res.data;
      }
    },
  },
  methods: {
    async handleSubmit() {
      try {
        const registerRes = await axios.post("http://127.0.0.1:8000/api/register", {
          role_id: 1,
          email: this.email,
          password: this.password,
          first_name: this.first_name,
          last_name: this.last_name,
          middle_name: this.middle_name,
          birth_date: this.birth_date,
          phone: this.phone,
        });

        const patientId = registerRes.data.user_id;
        //const userToken = registerRes.data.token;
        localStorage.setItem('token', registerRes.data.token);
        localStorage.setItem('role', 'patient');

        await axios.post("http://127.0.0.1:8000/api/appointments", {
          patient_id: patientId,
          doctor_id: 1,
          type_id: 1,
          appointment_date: this.date,
          appointment_start_time: this.selectedSlot.start_time,
          appointment_end_time: this.selectedSlot.end_time,
        });
        this.$router.push({ name: 'account' });
      } catch (err) {
        console.error(err);
        alert("ERR");
      }
    },
  },
};
</script>
