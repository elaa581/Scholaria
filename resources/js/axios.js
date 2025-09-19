// resources/js/axios.js
import axios from "axios";


axios.defaults.baseURL = "http://127.0.0.1:8000"; // pas besoin de /api si tu mélanges login + API
axios.defaults.headers.common["Accept"] = "application/json";
axios.defaults.withCredentials = true; // important pour les cookies

// Ajouter automatiquement le token CSRF
let token = document.querySelector('meta[name="csrf-token"]');
if (token) {
  axios.defaults.headers.common["X-CSRF-TOKEN"] = token.content;
}

export default axios;
