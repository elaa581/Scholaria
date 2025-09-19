<template>

    <h2>Modifier la Classe : {{ classe.nom }}</h2>

    <form @submit.prevent="updateClasse">
      <label for="nom">Nom :</label>
      <input type="text" v-model="classe.nom" id="nom" required />

      <label for="niveau">Niveau :</label>
      <input type="text" v-model="classe.niveau" id="niveau" required />

      <label for="capacite">Capacité :</label>
      <input type="number" v-model="classe.capacite" id="capacite" required min="1" />

      <button type="submit">Mettre à jour</button>
    </form>
 
</template>

<script>
import axios from "axios";
import { reactive, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";

export default {
  name: "ClassesEdit",
  setup() {
    const route = useRoute();
    const router = useRouter();

    const classe = reactive({
      nom: "",
      niveau: "",
      capacite: "",
    });

    const loadClasse = async () => {
      try {
        const res = await axios.get(`/api/classes/${route.params.id}`);
        Object.assign(classe, res.data);
      } catch (err) {
        console.error("Erreur chargement :", err.response?.data || err);
        alert("❌ Erreur lors du chargement de la classe !");
      }
    };

    const updateClasse = async () => {
      try {
        await axios.put(`/api/classes/${route.params.id}`, classe);
        alert("✅ Classe mise à jour !");
        router.push("/classes");
      } catch (err) {
        console.error("Erreur update :", err.response?.data || err);
        alert("❌ Impossible de mettre à jour la classe !");
      }
    };

    onMounted(loadClasse);

    return { classe, updateClasse };
  },
};
</script>
