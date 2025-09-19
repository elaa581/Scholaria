<template>
  <header>
    <div class="dashboard-header">
      <div class="logo">Scholaria</div>
      <nav>
        <ul class="nav-links" :class="{ show: isMenuOpen }">
          <li><router-link to="/home"><span class="icon">🏠</span> Accueil</router-link></li>
          <li><router-link to="/students"><span class="icon">🎓</span> Élèves</router-link></li>
          <li><router-link to="/teachers"><span class="icon">👩‍🏫</span> Profs</router-link></li>
          <li><router-link to="/classes"><span class="icon">🏫</span> Classes</router-link></li>
          <li><router-link to="/profile"><span class="icon">👤</span> Profil</router-link></li>
          <li>
            <button @click="logout" class="btn btn-danger btn-sm">
              Déconnexion
            </button>
          </li>
        </ul>
        <button class="nav-toggle" @click="toggleMenu">&#9776;</button>
      </nav>
    </div>
  </header>
</template>

<script>
import axios from "axios"; // ton fichier axios.js

export default {
  name: "AppHeader",
  data() {
    return {
      isMenuOpen: false,
    };
  },
  methods: {
    toggleMenu() {
      this.isMenuOpen = !this.isMenuOpen;
    },
    async logout() {
      try {
        await axios.post("/logout");
        window.location.href = "/login"; // redirige vers la page login
      } catch (err) {
        console.error("Erreur lors de la déconnexion :", err);
      }
    },
  },
};
</script>

<style>
/* Reset */
ul, li {
  margin: 0;
  padding: 0;
  list-style: none;
}

/* Dashboard header */
.dashboard-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: linear-gradient(90deg, #0d0539, #1d57f9); /* dégradé bleu */
  padding: 12px 25px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.2);
  position: sticky;
  top: 0;
  z-index: 1000;
}

.logo {
  font-size: 1.8rem;
  font-weight: bold;
  color: #facc15; /* jaune */
  text-shadow: 1px 1px 2px rgba(0,0,0,0.3);
}

/* Menu horizontal */
.nav-links {
  display: flex;
  gap: 25px;
}

.nav-links li a {
  color: #facc15; /* jaune */
  font-weight: bold;
  font-size: 1.05rem;
  text-decoration: none;
  padding: 6px 12px;
  border-radius: 6px;
  display: flex;
  align-items: center;
  transition: all 0.3s ease;
}

.nav-links li a:hover {
  background: #facc15; /* jaune */
  color: #0d0539; /* bleu foncé */
  transform: translateY(-2px);
}

/* Icon spacing */
.nav-links li a .icon {
  margin-right: 8px;
}

/* Menu mobile */
.nav-toggle {
  display: none;
  font-size: 1.8rem;
  background: none;
  border: none;
  color: #facc15;
  cursor: pointer;
}

/* Responsive */
@media (max-width: 768px) {
  .nav-links {
    display: none;
    flex-direction: column;
    background: #0d0539;
    position: absolute;
    top: 65px;
    right: 20px;
    width: 220px;
    padding: 15px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
    gap: 15px;
    animation: fadeIn 0.3s ease;
  }
  .nav-links.show {
    display: flex;
  }
  .nav-toggle {
    display: block;
  }
}

/* Animation */
@keyframes fadeIn {
  from { opacity: 0; transform: translateY(-10px); }
  to { opacity: 1; transform: translateY(0); }
}
.nav-links li button {
 font-size: 0.8rem;
   background: none;
  font-weight: bold;
  padding: 8px;
  color: #facc15; /* jaune */
  text-shadow: 1px 1px 2px rgba(0,0,0,0.3);

}
.nav-links li button:hover{
   background: #facc15; /* jaune */
  color: #0d0539; /* bleu foncé */
  transform: translateY(-2px);
}
</style>

