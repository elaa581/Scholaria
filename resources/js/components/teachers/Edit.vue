<template>

    <h2>Modifier le Professeur : {{ teacher.nom }} {{ teacher.prenom }}</h2>

    <form @submit.prevent="updateTeacher">
      <label for="nom">Nom :</label>
      <input type="text" v-model="teacher.nom" id="nom" required />

      <label for="prenom">Prénom :</label>
      <input type="text" v-model="teacher.prenom" id="prenom" required />

      <label for="email">Email :</label>
      <input type="email" v-model="teacher.email" id="email" required />

      <label for="address">Adresse :</label>
      <input type="text" v-model="teacher.address" id="address" />

      <label for="phone">Téléphone :</label>
      <input type="text" v-model="teacher.phone" id="phone" />

      <label for="cin">CIN :</label>
      <input type="text" v-model="teacher.cin" id="cin" />

      <button type="submit" class="btn-submit">Mettre à jour</button>
    </form>

</template>

<script>
import axios from "axios";
import { reactive, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

export default {
  name: "TeachersEdit",
  setup() {
    const route = useRoute();
    const router = useRouter();

    // Objet réactif pour le professeur
    const teacher = reactive({
      nom: "",
      prenom: "",
      email: "",
      address: "",
      phone: "",
      cin: "",
    });

    // Charger les données du professeur depuis l'API
    const loadTeacher = async () => {
      try {
        const res = await axios.get(`/api/teachers/${route.params.id}`);
        Object.assign(teacher, res.data); // Met à jour les propriétés
      } catch (err) {
        console.error("Erreur lors du chargement :", err.response?.data || err);
        alert("❌ Erreur lors du chargement du professeur : " + JSON.stringify(err.response?.data));
      }
    };

    // Mettre à jour le professeur
    const updateTeacher = async () => {
      try {
        // Validation simple avant l'envoi
        if (!teacher.nom || !teacher.prenom || !teacher.email) {
          alert("❌ Les champs Nom, Prénom et Email sont obligatoires !");
          return;
        }

        const res = await axios.put(`/api/teachers/${route.params.id}`, teacher);
        alert("✅ Professeur mis à jour avec succès !");
        router.push("/teachers");
      } catch (err) {
        console.error("Erreur lors de la mise à jour :", err.response?.data || err);

        // Affiche les erreurs détaillées si Laravel renvoie un tableau
        if (err.response && err.response.data && err.response.data.errors) {
          const messages = Object.values(err.response.data.errors).flat().join("\n");
          alert("❌ Erreurs :\n" + messages);
        } else {
          alert("❌ Erreur lors de la mise à jour !");
        }
      }
    };

    // Charger les données dès que le composant est monté
    onMounted(loadTeacher);

    return { teacher, updateTeacher };
  },
};
</script>

<style scoped>
.form-container {
  max-width: 500px;
  margin: auto;
  padding: 1.5rem;
  background: #f8f8f8;
  border-radius: 8px;
}

label {
  display: block;
  margin-top: 1rem;
}

input {
  width: 100%;
  padding: 0.5rem;
  margin-top: 0.25rem;
  border-radius: 4px;
  border: 1px solid #ccc;
}

.btn-submit {
  margin-top: 1.5rem;
  padding: 0.75rem 1.5rem;
  background-color: #4caf50;
  color: white;
  border: none;
  border-radius: 6px;
  cursor: pointer;
}

.btn-submit:hover {
  background-color: #45a049;
}
</style>

