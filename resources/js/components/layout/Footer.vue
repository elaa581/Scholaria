<template>
  <footer>
    <div class="footer-container">
      <p>&copy; {{ currentYear }} Scholaria. Tous droits réservés.</p>
      <p>Contact: info@scholaria.com | +216 00 000 000</p>
    </div>
  </footer>
</template>

<script>
export default {
  name: "AppFooter",
  data() {
    return {
      currentYear: new Date().getFullYear()
    };
  }
};
</script>

<style>
footer {
  background: linear-gradient(90deg, #0d0539, #1d57f9); /* bleu dégradé */
  color: #facc15; /* texte jaune */
  text-align: center;
  padding: 20px 10px;
  font-weight: bold;
  font-size: 1rem;
  position: relative;
  bottom: 0;
  width: 100%;
  box-shadow: 0 -2px 5px rgba(0,0,0,0.2); /* petite ombre */
}

footer p {
  margin: 5px 0;
  transition: color 0.3s ease;
}

footer p:hover {
  color: #ffffff; /* blanc au survol */
}

/* Responsive */
@media (max-width: 768px) {
  footer {
    font-size: 0.9rem;
    padding: 15px 5px;
  }
}
</style>

