import { createApp } from "vue";
import App from "./App.vue";
import router from "./router";
import axios from "./axios";

const app = createApp(App);

// Ajouter axios globalement
app.config.globalProperties.$axios = axios;

// Utiliser le router et monter l'application
app.use(router).mount("#app");




