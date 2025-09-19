<template>

    <h2>Ajouter une Classe</h2>

    <form @submit.prevent="createClasse">
      <label for="nom">Nom :</label>
      <input type="text" v-model="classe.nom" id="nom" required />

      <label for="niveau">Niveau :</label>
      <input type="text" v-model="classe.niveau" id="niveau" required />

      <label for="capacite">Capacité :</label>
      <input type="number" v-model="classe.capacite" id="capacite" required min="1" />

      <button type="submit">Ajouter</button>
    </form>

</template>

<script>
import axios from "axios";
import { reactive } from "vue";
import { useRouter } from "vue-router";

export default {
  name: "ClassesCreate",
  setup() {
    const router = useRouter();

    const classe = reactive({
      nom: "",
      niveau: "",
      capacite: "",
    });

    const createClasse = async () => {
      try {
  await axios.post("/api/classes", classe);
  alert("✅ Classe ajoutée !");
  router.push("/classes");
} catch (err) {
  console.error(err.response?.data || err);
  alert("❌ Impossible d'ajouter la classe : " + JSON.stringify(err.response?.data));
}
    };

    return { classe, createClasse };
  },
};
</script>

