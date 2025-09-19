<template>
    <h2>Ajouter un nouvel élève</h2>

    <form @submit.prevent="addStudent">
      <label for="nom">Nom :</label>
      <input type="text" v-model="student.nom" id="nom" required />

      <label for="prenom">Prénom :</label>
      <input type="text" v-model="student.prenom" id="prenom" required />

      <label for="date_naissance">Date de naissance :</label>
      <input type="date" v-model="student.date_naissance" id="date_naissance" />

      <label for="address">Adresse :</label>
<input type="text" v-model="student.address" id="address" required />

<label for="classe_id">Classe :</label>
<select v-model="student.classe_id" id="classe_id" >
  <option value="">-- Choisir une classe --</option>
  <option v-for="classe in classes" :key="classe.id" :value="classe.id">
  {{ classe.nom }} (Niveau {{ classe.niveau }})
</option>
</select>

      <button type="submit">Ajouter</button>
    </form>
  
</template>

<script setup>
import axios from "axios";
import { ref, onMounted } from "vue";
import { useRouter } from "vue-router";

const router = useRouter();

const student = ref({
  nom: "",
  prenom: "",
  date_naissance: "",
  address: "",
  classe_id: ""
});

const classes = ref([]);

const loadClasses = async () => {
  try {
    const res = await axios.get("/api/classes");
    classes.value = res.data;
  } catch (err) {
    console.error("Erreur loadClasses :", err.response?.data || err);
    alert("❌ Impossible de charger les classes !");
  }
};

const addStudent = async () => {
  try {
    // Validation simple
    if (!student.value.nom || !student.value.prenom || !student.value.address) {
      alert("❌ Veuillez remplir tous les champs obligatoires !");
      return;
    }

    // Envoi de la requête
    const res = await axios.post("/api/students", student.value);

    // ✅ Si tout est ok, afficher alert et rediriger
    alert("✅ Élève ajouté avec succès !");
    router.push("/students"); // redirige vers la liste des étudiants
  } catch (err) {
    console.error("Erreur ajout :", err.response?.data || err);
    alert("❌ Impossible d'ajouter l'élève !");
  }
};

onMounted(loadClasses);
</script>


<style>
/* Container */
.container {
    max-width: 600px;
    margin: 50px auto;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 4px 15px rgba(0, 0, 0, 0.1);
    font-family: 'Arial', sans-serif;
}

/* Titre */
.container h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1e3a8a;
    font-size: 1.8rem;
    font-weight: bold;
}

/* Labels */
form label {
    display: block;
    margin: 12px 0 6px;
    font-weight: 600;
    color: #1e3a8a;
}

/* Inputs */
form input, form select {
    width: 100%;
    padding: 10px 14px;
    border: 1px solid #ddd;
    border-radius: 6px;
    font-size: 1rem;
    outline: none;
    transition: 0.3s;
}

/* Focus effect */
form input:focus, form select:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 6px rgba(59, 130, 246, 0.3);
}

/* Bouton */
form button {
    margin-top: 20px;
    width: 100%;
    background: linear-gradient(90deg, #1e3a8a, #3b82f6);
    color: #fff;
    padding: 12px;
    font-size: 1.1rem;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

/* Effet hover bouton */
form button:hover {
    background: linear-gradient(90deg, #facc15, #eab308);
    color: #1e3a8a;
}


</style>

