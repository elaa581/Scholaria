<template>

    <h2>Liste des Professeurs 👩‍🏫</h2>

    <router-link to="/teachers/create" class="btn-add">➕ Ajouter un Prof</router-link>

    <table class="styled-table">
      <thead>
        <tr>
          <th>ID</th>
          <th>Nom</th>
          <th>Prénom</th>
          <th>Email</th>
          <th>Adresse</th>
          <th>Téléphone</th>
          <th>CIN</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="teacher in teachers" :key="teacher.id">
          <td>{{ teacher.id }}</td>
          <td>{{ teacher.nom }}</td>
          <td>{{ teacher.prenom }}</td>
          <td>{{ teacher.email }}</td>
          <td>{{ teacher.address }}</td>
          <td>{{ teacher.phone }}</td>
          <td>{{ teacher.cin }}</td>
          <td>
            <router-link :to="`/teachers/${teacher.id}/edit`" class="btn-edit">Modifier</router-link>
            <button class="btn-delete" @click="deleteTeacher(teacher.id)">Supprimer</button>
          </td>
        </tr>
      </tbody>
    </table>

</template>

<script>
import axios from "axios";

export default {
  name: "TeachersIndex",
  data() {
    return {
      teachers: [],
    };
  },
  async mounted() {
    try {
      const res = await axios.get("/api/teachers");
      this.teachers = res.data;
    } catch (err) {
      console.error("Erreur API:", err);
    }
  },
  methods: {
    async deleteTeacher(id) {
      if (confirm("Voulez-vous vraiment supprimer ce professeur ?")) {
        await axios.delete(`/api/teachers/${id}`);
        this.teachers = this.teachers.filter(t => t.id !== id);
      }
    },
  },
};
</script>

<style>
/* Conteneur général */
.students-container {
    max-width: 1000px;
    margin: 30px auto;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: #ffffff;
    padding: 20px;
    border-radius: 12px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
}

/* Titre */
.students-container h2 {
    text-align: center;
    color: #004080; /* bleu foncé */
    margin-bottom: 20px;
}

/* Bouton Ajouter */
.btn-add {
    background-color: #ffd633; /* jaune vif */
    color: #004080;
    font-weight: bold;
    padding: 10px 18px;
    border-radius: 8px;
    border: none;
    text-decoration: none;
    display: inline-block;
    transition: background-color 0.3s;
    margin-bottom: 15px;
}

.btn-add:hover {
    background-color: #ffcc00; /* jaune plus foncé */
}

/* Tableau */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
}

thead {
    background-color: #004080; /* bleu foncé */
    color: #fff;
}

th, td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
}

tbody tr:nth-child(even) {
    background-color: #f2f7ff; /* bleu très clair */
}

tbody tr:hover {
    background-color: #e6f0ff;
}

/* Boutons actions */
/* Conteneur des actions */
td .btn-edit,
td .btn-delete {
    display: flex;
    margin: 5px; /* espace entre les boutons */
    padding: 6px 12px;
    border-radius: 6px;
    font-size: 14px;
    cursor: pointer;
    transition: 0.3s ease-in-out;
}

/* Bouton Modifier */
.btn-edit {
    background-color: #3498db;
    color: white;
    text-decoration: none;
    border: none;
}

.btn-edit:hover {
    background-color: #217dbb;
}

/* Bouton Supprimer */
.btn-delete {
    background-color: #e74c3c;
    color: white;
    border: none;
}

.btn-delete:hover {
    background-color: #c0392b;
}

</style>
