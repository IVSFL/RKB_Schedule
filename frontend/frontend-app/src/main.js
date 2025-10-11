import { createApp } from "vue";
import App from "./App.vue";
import router from "./router/router";
import axios from "axios";

import "bootstrap/dist/css/bootstrap.min.css";
import "bootstrap/dist/js/bootstrap.bundle.min.js";

createApp(App).use(router).mount("#app");

axios.defaults.baseURL = "http://rkb.bairinc0.beget.tech/api";
