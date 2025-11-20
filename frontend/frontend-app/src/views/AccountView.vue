<template>
  <div>
    <PatientAccount v-if="role === 'patient'"></PatientAccount>
    <DoctorAccount v-if="role === 'doctor'"></DoctorAccount>
    <AdminAccount v-if="role === 'admin'"></AdminAccount>
  </div>
</template>

<script>
import PatientAccount from "@/components/template/PatientAccount.vue";
import DoctorAccount from "@/components/template/DoctorAccount.vue";
import AdminAccount from "@/components/template/AdminAccount.vue";

export default {
  name: "AccountView",
  components: {
    PatientAccount,
    DoctorAccount,
    AdminAccount,
  },
  data() {
    return {
      role: localStorage.getItem("role"),
    };
  },
};
</script>
