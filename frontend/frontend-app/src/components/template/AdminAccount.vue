<template>
  <button @click="sendNotification">Отправить уведомления</button>
</template>

<script>
import axios from "axios";

export default {
  name: "AdminAccount",
  methods: {
    async sendNotification() {
      const token = localStorage.getItem("token");
      await axios.get(
        "admin/start-command",
        {
          headers: {
            Authorization: `Bearer ${token}`,
            "Content-Type": "application/json",
          },
        }
      );
    },
  },
};
</script>
