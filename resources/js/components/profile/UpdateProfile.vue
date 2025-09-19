<template>

      <div class="profile-header">
        <img :src="avatarUrl" alt="Avatar" class="avatar" />
        <h3>✏️ Modifier mon profil</h3>
      </div>

      <div v-if="loading" class="alert alert-info">Chargement des données...</div>

      <form v-else @submit.prevent="updateProfile">
        <div class="form-group">
          <i class="bi bi-person-fill icon"></i>
          <input type="text" v-model="form.name" placeholder="Nom" required />
        </div>

        <div class="form-group">
          <i class="bi bi-person-badge-fill icon"></i>
          <input type="text" v-model="form.prenom" placeholder="Prénom" />
        </div>

        <div class="form-group">
          <i class="bi bi-envelope-fill icon"></i>
          <input type="email" v-model="form.email" placeholder="Email" required />
        </div>

        <div class="form-group">
          <i class="bi bi-telephone-fill icon"></i>
          <input type="text" v-model="form.phone" placeholder="Téléphone" />
        </div>

        <div class="form-group">
          <i class="bi bi-info-circle-fill icon"></i>
          <textarea v-model="form.bio" placeholder="Bio" rows="3"></textarea>
        </div>

        <button type="submit" class="btn btn-primary w-100">Mettre à jour</button>
      </form>

      <transition name="fade">
        <div v-if="success" class="alert alert-success mt-3">{{ success }}</div>
      </transition>
      <transition name="fade">
        <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
      </transition>

</template>

<script>
import axios from "@/axios";
import { useRouter } from "vue-router";

export default {
  setup() {
    const router = useRouter();
    return { router };
  },
  data() {
    return {
      form: {
        name: "",
        prenom: "",
        email: "",
        phone: "",
        bio: "",
      },
      loading: true,
      success: "",
      error: "",
      avatarUrl: "https://i.pravatar.cc/150?img=3",
    };
  },
  mounted() {
    this.fetchProfile();
  },
  methods: {
    async fetchProfile() {
      try {
        const res = await axios.get("/profile/data");
        this.form = res.data;
        this.avatarUrl = `https://ui-avatars.com/api/?name=${this.form.name}+${this.form.prenom}&background=random&size=128`;
        this.loading = false;
      } catch (err) {
        this.error = "Impossible de charger le profil.";
        this.loading = false;
      }
    },
    async updateProfile() {
      this.success = "";
      this.error = "";
      try {
        const res = await axios.put("/profile/update", this.form);
        this.success = res.data.message;

        setTimeout(() => {
          this.router.push("/profile");
        }, 1500);
      } catch (err) {
        this.error = "Erreur lors de la mise à jour.";
        console.error(err);
      }
    },
  },
};
</script>

<style scoped>
.profile-container {
  max-width: 600px;
  margin: 40px auto;
}
.profile-card {
  background: #fff;
  padding: 25px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
}
.profile-header {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 25px;
}
.avatar {
  width: 70px;
  height: 70px;
  border-radius: 50%;
  border: 2px solid #007bff;
}
.form-group {
  position: relative;
  margin-bottom: 15px;
}
.form-group input,
.form-group textarea {
  width: 100%;
  padding: 10px 10px 10px 35px;
  border-radius: 8px;
  border: 1px solid #ccc;
  transition: all 0.3s;
}
.form-group input:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #007bff;
  box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
}
.icon {
  position: absolute;
  top: 50%;
  left: 10px;
  transform: translateY(-50%);
  color: #007bff;
}
button {
  font-weight: 600;
  padding: 10px;
  border-radius: 8px;
}
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.5s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>




