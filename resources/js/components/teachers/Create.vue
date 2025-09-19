
<template>

    <h2>Ajouter un Professeur</h2>

    <form @submit.prevent="addTeacher">
      <label for="nom">Nom :</label>
      <input v-model="form.nom" type="text" id="nom" placeholder="Nom du prof" required />

      <label for="prenom">Prénom :</label>
      <input v-model="form.prenom" type="text" id="prenom" placeholder="Prénom du prof" required />

      <label for="email">Email :</label>
      <input v-model="form.email" type="email" id="email" placeholder="exemple@mail.com" required />

      <label for="address">Adresse :</label>
      <input v-model="form.address" type="text" id="address" placeholder="Adresse du prof" required />

      <label for="phone">Téléphone :</label>
      <input v-model="form.phone" type="text" id="phone" placeholder="+216 ..." required />

      <label for="cin">CIN :</label>
      <input v-model="form.cin" type="text" id="cin" placeholder="Numéro CIN" required />

      <button type="submit" class="btn-submit">Ajouter</button>
    </form>

</template>

<script>
import axios from "axios";

export default {
  name: "TeachersCreate",
  data() {
    return {
      form: {
        nom: "",
        prenom: "",
        email: "",
        address: "",
        phone: "",
        cin: ""
      }
    };
  },
  methods: {
    async addTeacher() {
      try {
        await axios.post("/api/teachers", this.form);
        alert("✅ Professeur ajouté avec succès !");
        this.$router.push("/teachers"); // redirection vers la liste
      } catch (err) {
        console.error("Erreur lors de l'ajout :", err);
        alert("❌ Une erreur est survenue !");
      }
    }
  }
};
</script>

<style>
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

