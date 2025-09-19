<template>

    <h2>Liste des Classes</h2>
    <button @click="$router.push('/classes/create')" class="btn-create">Ajouter une Classe</button>

    <table>
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Niveau</th>
          <th>Capacité</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="classe in classes" :key="classe.id">
          <td>{{ classe.id }}</td>
          <td>{{ classe.nom }}</td>
          <td>{{ classe.niveau }}</td>
          <td>{{ classe.capacite }}</td>
          <td>
            <button @click="$router.push(`/classes/edit/${classe.id}`)">Modifier</button>
            <button @click="deleteClasse(classe.id)">Supprimer</button>
          </td>
        </tr>
      </tbody>
    </table>
  
</template>

<script>
import axios from "axios";
import { ref, onMounted } from "vue";

export default {
  name: "ClassesIndex",
  setup() {
    const classes = ref([]);

    const loadClasses = async () => {
      try {
        const res = await axios.get("/api/classes");
        classes.value = res.data;
      } catch (err) {
        console.error("Erreur chargement classes :", err.response?.data || err);
        alert("❌ Erreur lors du chargement des classes !");
      }
    };

    const deleteClasse = async (id) => {
      if (!confirm("Voulez-vous vraiment supprimer cette classe ?")) return;

      try {
        await axios.delete(`/api/classes/${id}`);
        classes.value = classes.value.filter(c => c.id !== id);
        alert("✅ Classe supprimée !");
      } catch (err) {
        console.error("Erreur suppression :", err.response?.data || err);
        alert("❌ Impossible de supprimer la classe !");
      }
    };

    onMounted(loadClasses);

    return { classes, deleteClasse };
  },
};
</script>

<style scoped>
.classes-container {
  max-width: 900px;
  margin: 2rem auto;
  padding: 1.5rem;
  background-color: #ffffff; /* jaune clair */
  border-radius: 10px;
  box-shadow: 0 4px 8px rgba(0,0,0,0.1);
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

h2 {
  text-align: center;
  color: #004aad; /* bleu foncé */
  margin-bottom: 1.5rem;
}

.btn-create {
  background-color: #ffd700; /* jaune doré */
  color: #004aad; /* bleu foncé */
  padding: 0.6rem 1.2rem;
  border-radius: 6px;
  border: none;
  cursor: pointer;
  font-weight: bold;
  transition: all 0.3s ease;
}

.btn-create:hover {
  background-color: #ffc107;
  color: #00296b;
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 1.5rem;
}

th, td {
  padding: 0.8rem 1rem;
  border-bottom: 1px solid #ffffff;
  text-align: left;
}

th {
  background-color: #004aad; /* bleu foncé */
  color: #fffbe6; /* jaune clair pour le texte */
}

td {
  background-color: #fff8dc; /* jaune très clair */
}

tr:nth-child(even) td {
  background-color: #ffffff; /* jaune clair alterné */
}

button {
  padding: 0.4rem 0.8rem;
  border-radius: 5px;
  border: none;
  cursor: pointer;
  font-weight: 500;
  transition: all 0.2s ease;
}

button:hover {
  opacity: 0.8;
}

td button:first-child {
  background-color: #004aad; /* bleu */
  color: #fffbe6;
  margin-right: 0.5rem;
}

td button:first-child:hover {
  background-color: #00296b;
}

td button:last-child {
  background-color: #ffd700; /* jaune */
  color: #004aad;
}

td button:last-child:hover {
  background-color: #ffc107;
  color: #00296b;
}
</style>
