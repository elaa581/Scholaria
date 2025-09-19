<template>
  <div class="dashboard p-4">
    <!-- Header -->
    <div class="text-center mb-5">
      <h1 class="fw-bold display-6">📊 Tableau de Bord</h1>
      <p class="text-muted">Vue d’ensemble de votre école</p>
    </div>

    <!-- Statistiques -->
    <div class="row g-4 mb-5">
      <div v-for="card in cards" :key="card.title" class="col-md-3">
        <div :class="['stat-card shadow-lg h-100 text-white d-flex flex-column justify-content-center align-items-center', card.bg]">
          <h6 class="text-uppercase fw-bold mb-2">{{ card.title }}</h6>
          <h2 class="fw-bolder display-6">{{ card.count }}</h2>
        </div>
      </div>
    </div>

    <!-- Graphiques -->
    <div class="row g-4">
      <!-- Élèves par classe -->
      <div class="col-md-6">
        <div class="chart-card shadow-lg rounded-4 p-3 h-100">
          <h5 class="fw-bold mb-3">Répartition des élèves par classe</h5>
          <canvas id="studentsChart"></canvas>
        </div>
      </div>

      <!-- Classes par professeur -->
      <div class="col-md-6">
        <div class="chart-card shadow-lg rounded-4 p-3 h-100">
          <h5 class="fw-bold mb-3">Nombre de classes par professeur</h5>
          <canvas id="teachersChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import axios from "../../axios"; // ou import axios from 'axios';
import { onMounted, ref } from "vue";
import Chart from "chart.js/auto";

export default {
  name: "Dashboard",
  setup() {
    const cards = ref([
      { title: "Élèves", count: 0, bg: "bg-gradient-primary" },
      { title: "Profs", count: 0, bg: "bg-gradient-success" },
      { title: "Classes", count: 0, bg: "bg-gradient-warning" },
      { title: "Absences", count: 0, bg: "bg-gradient-danger" },
    ]);

    const fetchData = async () => {
      try {
        const res = await axios.get("/api/dashboard");
        const data = res.data;

        // Cartes statistiques
        cards.value[0].count = data.studentsCount;
        cards.value[1].count = data.teachersCount;
        cards.value[2].count = data.classesCount;
        cards.value[3].count = data.absencesCount;

        // Graphique : élèves par classe
        new Chart(document.getElementById("studentsChart"), {
          type: "bar",
          data: {
            labels: data.classesLabels,
            datasets: [
              {
                label: "Nombre d'élèves",
                data: data.studentsData,
                backgroundColor: "rgba(54, 162, 235, 0.7)",
                borderRadius: 6,
              },
            ],
          },
          options: { responsive: true, plugins: { legend: { display: false } } },
        });

        // Graphique : classes par professeur
        new Chart(document.getElementById("teachersChart"), {
          type: "bar",
          data: {
            labels: data.teachersLabels,
            datasets: [
              {
                label: "Classes",
                data: data.classesPerTeacher,
                backgroundColor: "rgba(75, 192, 192, 0.7)",
                borderRadius: 6,
              },
            ],
          },
          options: { responsive: true, plugins: { legend: { display: false } } },
        });
      } catch (err) {
        console.error("Erreur fetch dashboard :", err);
      }
    };

    onMounted(fetchData);

    return { cards };
  },
};
</script>

<style scoped>
.dashboard {
  background: #ffffff;
  min-height: 100vh;
  font-family: "Segoe UI", sans-serif;
}

/* Cartes */
.stat-card {
  border-radius: 1rem;
  padding: 1px;
  margin: 15px;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
  text-align: center;
}
.stat-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
}

/* Dégradés modernes */
.bg-gradient-primary {
  background: linear-gradient(135deg, #4e73df, #224abe);
  color: #fff;
  font-size: 25px;
}
.bg-gradient-success {
  background: linear-gradient(135deg, #1cc88a, #0e6644);
  color: #fff;
  font-size: 25px;
}
.bg-gradient-warning {
  background: linear-gradient(135deg, #f6c23e, #c79600);
  color: #fff;
  font-size: 25px;
}
.bg-gradient-danger {
  background: linear-gradient(135deg, #e74a3b, #a71d2a);
  color: #fff;
  font-size: 25px;
}

/* Cartes graphiques */
.chart-card {
  background: #fff;
  padding: 1.5rem;
  border-radius: 1rem;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}
.chart-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
}
</style>

