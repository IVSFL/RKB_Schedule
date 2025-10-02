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

            <!--Временно-->
            <div class="form-check">
              <input
                type="checkbox"
                class="form-check-input"
                id="exampleCheck1"
                v-model="isDoctor"
              />
              <label class="form-check-label" for="exampleCheck1"
                >Я доктор</label
              >
            </div>

            <!-- Тестовая регистрация без времени приема
            <div class="row">
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label for="date-select" class="form-label"
                    >Дата приема</label
                  >
                  <select class="form-select" id="date-select">
                    <option selected disabled>Выберите дату</option>
                    <option value="2025-09-23">23 сентября 2025</option>
                    <option value="2025-09-24">24 сентября 2025</option>
                    <option value="2025-09-25">25 сентября 2025</option>
                  </select>
                </div>
                <div class="col-md-6 mb-3">
                  <label for="time-select" class="form-label"
                    >Время приема</label
                  >
                  <select class="form-select" id="time-select">
                    <option selected disabled>Выберите время</option>
                    <option value="09:00">09:00</option>
                    <option value="10:30">10:30</option>
                    <option value="12:00">12:00</option>
                    <option value="14:00">14:00</option>
                  </select>
                </div>
              </div>
            </div>
            -->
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
export default {
  name: "EntryForm",
  data() {
    return {
      isDoctor: false,
      form: {
        last_name: "",
        first_name: "",
        middle_name: "",
        phone: "",
        email: "",
        password: "",
        birth_date: "",

        last_name_doctor: "",
        first_name_doctor: "",
        middle_name_doctor: "",
        phone_doctor: "",
        birth_date_doctor: "",
      },
    };
  },
  methods: {
    handleSubmit() {
      if (this.isDoctor) {

        this.$emit("submit", {
          last_name_doctor: this.last_name,
          first_name_doctor: this.first_name,
          middle_name_doctor: this.middle_name,
          phone_doctor: this.phone,
          email: this.email,
          password: this.password,
          birth_date_doctor: this.birth_date,
          role: 'doctor',
        });
      } else {

        this.$emit("submit", {
          last_name: this.last_name,
          first_name: this.first_name,
          middle_name: this.middle_name,
          phone: this.phone,
          email: this.email,
          password: this.password,
          birth_date: this.birth_date,
          role: 'patient',
        });
      }
    },
  },
};
</script>
