<template>
  <div class="container mt-4">

    <div class="card shadow p-4 mx-auto" style="max-width: 500px">

      <h3 class="text-center mb-4">
        Nouvelle Client
      </h3>

      <form @submit.prevent="ajouterClient">

        <!-- NOM -->
        <div class="mb-3">
          <label class="form-label"><strong>Nom du Client</strong></label>
          <input
            type="text"
            class="form-control"
            v-model="nom"
            placeholder="Nom du client"
            required
          />
        </div>

        <!-- SOLDE -->
        <div class="mb-3">
          <label class="form-label"><strong>Solde (Ar)</strong></label>
          <input
            type="number"
            class="form-control"
            v-model="solde"
            placeholder="Solde du compte"
            required
          />
        </div>

        <!-- BUTTON -->
        <button
          type="submit"
          class="btn btn-success w-100"
          :disabled="!nom || solde <= 0"
        >
         <i class="fas fa-plus"></i> Ajouter
        </button>

      </form>

      <!-- MESSAGE -->
      <div
        v-if="message"
        class="alert mt-3"
        :class="success ? 'alert-success' : 'alert-danger'"
      >
        {{ message }}
      </div>

    </div>

  </div>
</template>

<script lang="ts">
import { defineComponent } from "vue";
import axios from "axios";

export default defineComponent({
  name: "AjoutClientView",

  data() {
    return {
      nom: "",
      solde: 0,
      message: "",
      success: false,
    };
  },

  methods: {

    async ajouterClient() {

      /* 🔴 VALIDATION FRONTEND */
      if (!this.nom || this.nom.trim() === "") {
        this.message = "Nom obligatoire";
        this.success = false;
        return;
      }

      if (!this.solde || this.solde <= 0) {
        this.message = "Solde invalide";
        this.success = false;
        return;
      }

      try {

        const response = await axios.post(
          "http://localhost:8000/ajouter.php",
          {
            nom: this.nom.trim(),
            solde: Number(this.solde),
          }
        );

        this.message = response.data.message;
        this.success = response.data.success;

        /* reset si succès */
        if (this.success) {
          this.nom = "";
          this.solde = 0;
        }

      } catch (error) {
        this.message = "Erreur serveur";
        this.success = false;
      }
    },
  },
});
</script>
