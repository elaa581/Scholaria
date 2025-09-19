<template>
  <div>
    <Header />       

     <main class="main-container">
      <router-view />
    </main>

    <Footer />
  </div>
</template>

<script>
import Header from "./components/layout/Header.vue";
import Footer from "./components/layout/Footer.vue";

export default {
  name: "App",
  components: {
    Header,
    Footer
  }
};
</script>

<style>
.main-container {
  min-height: 50vh; /* toujours au moins 80% de la hauteur de l'écran */
  padding: 20px;
  background-color: #f5f5f5;
}
</style>



