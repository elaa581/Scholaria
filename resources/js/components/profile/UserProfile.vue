<template>

   
      <!-- Header avec avatar -->
      <div class="profile-header">
        <img
          src="https://cdn-icons-png.flaticon.com/512/149/149071.png"
          alt="Avatar"
          class="profile-avatar"
        />
        <h3 class="profile-title">👤 Mon Profil</h3>
      </div>

      <!-- Infos -->
      <div class="profile-info">
        <p><strong>Nom :</strong> {{ user.name }}</p>
<p><strong>Prénom :</strong> {{ user.prenom || "Non renseigné" }}</p>
<p><strong>Email :</strong> {{ user.email }}</p>
<p><strong>Téléphone :</strong> {{ user.phone || "Non renseigné" }}</p>
<p><strong>Bio :</strong> {{ user.bio || "Aucune bio" }}</p>
<p><strong>Créé le :</strong> {{ formatDate(user.created_at) }}</p>
      </div>

      <!-- Bouton -->
      <router-link to="/profile/edit" class="btn-edit">
        ✏️ Modifier le profil
      </router-link>


</template>

<script>
import axios from "../../axios";

export default {
  name: "UserProfile",
  data() {
    return {
      user: {},
    };
  },
  methods: {
    async fetchUser() {
      try {
        const res = await axios.get("/profile/data");
        this.user = res.data;
      } catch (err) {
        console.error("Erreur récupération profil :", err);
      }
    },
    formatDate(date) {
      if (!date) return "Date inconnue";
      return new Date(date).toLocaleDateString("fr-FR", {
        year: "numeric",
        month: "long",
        day: "numeric",
      });
    },
  },
  mounted() {
    this.fetchUser();
  },
};
</script>

<style scoped>
/* Centrage global */
.profile-container {
  display: flex;
  justify-content: center;
  align-items: center;
  margin-top: 50px;
}

/* Carte */
.profile-card {
  background: #fff;
  width: 420px;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
  text-align: center;
}

/* Header */
.profile-header {
  display: flex;
  flex-direction: column;
  align-items: center;
  margin-bottom: 20px;
}

.profile-avatar {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 3px solid #3498db;
  margin-bottom: 10px;
}

.profile-title {
  color: #2c3e50;
  font-size: 1.5rem;
  font-weight: bold;
}

/* Infos */
.profile-info p {
  font-size: 1rem;
  margin: 10px 0;
  color: #444;
  text-align: left;
}

.profile-info i {
  color: #3498db;
  margin-right: 8px;
}

/* Bouton */
.btn-edit {
  display: inline-block;
  margin-top: 20px;
  padding: 12px;
  width: 100%;
  background: #f1c40f;
  color: #fff;
  font-weight: bold;
  font-size: 1rem;
  border-radius: 8px;
  text-decoration: none;
  transition: 0.3s;
}

.btn-edit:hover {
  background: #d4ac0d;
  color: #000;
}
</style>
