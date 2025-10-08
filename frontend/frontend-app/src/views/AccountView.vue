<template>
  <div>
    <PatientAccount v-if="role === 'patient'"></PatientAccount>
    <DoctorAccount v-if="role === 'doctor'"></DoctorAccount>
  </div>
</template>

<script>
import PatientAccount from "@/components/template/PatientAccount.vue";
import DoctorAccount from "@/components/template/DoctorAccount.vue";

export default {
  name: "AccountView",
  components: {
    PatientAccount,
    DoctorAccount,
  },
  data() {
    return {
      role: localStorage.getItem("role"),
    };
  },
};
</script>
