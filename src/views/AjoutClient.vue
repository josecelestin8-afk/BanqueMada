<template>
  <div class="container mt-4">

    <div class="card shadow p-4 mx-auto" style="max-width: 500px">

      <h3 class="text-center mb-4">
        <!-- <i class="fas fa-user-plus"></i> -->
         Nouveau Client
      </h3>

      <form @submit.prevent="ajouterClient">

        <!-- NOM -->
        <div class="mb-3">
          <label class="form-label"><strong>Nom du Client</strong></label>
          <input
            type="text"
            class="form-control"
            :class="{ 'is-invalid': errors.nom }"
            v-model="nom"
            placeholder="Nom du client"
            @input="validateNom"
          />
          <div class="invalid-feedback" v-if="errors.nom">
            {{ errors.nom }}
          </div>
        </div>

        <!-- SOLDE -->
        <div class="mb-3">
          <label class="form-label"><strong>Solde (Ar)</strong></label>
          <input
            type="text"
            class="form-control"
            :class="{ 'is-invalid': errors.solde }"
            v-model="soldeInput"
            placeholder="Solde du compte"
            @input="validateSolde"
          />
          <div class="invalid-feedback" v-if="errors.solde">
            {{ errors.solde }}
          </div>
          <small class="text-muted" v-if="!errors.solde && soldeInput">
            Valeur: {{ formatNumber(Number(soldeInput)) }} Ar
          </small>
        </div>

        <!-- BUTTON -->
        <button
          type="submit"
          class="btn btn-success w-100"
          :disabled="!isFormValid"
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
        <i :class="success ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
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
      soldeInput: "",
      message: "",
      success: false,
      errors: {
        nom: "",
        solde: ""
      }
    };
  },

  computed: {
    isFormValid(): boolean {
      return this.nom.trim() !== "" &&
             this.errors.nom === "" &&
             this.soldeInput !== "" &&
             this.errors.solde === "" &&
             Number(this.soldeInput) > 0;
    }
  },

  methods: {

    validateNom() {
      if (!this.nom || this.nom.trim() === "") {
        this.errors.nom = "Le nom est obligatoire";
      } else if (this.nom.length < 2) {
        this.errors.nom = "Le nom doit contenir au moins 2 caractères";
      } else if (/[0-9]/.test(this.nom)) {
        this.errors.nom = "Le nom ne doit pas contenir de chiffres";
      } else {
        this.errors.nom = "";
      }
    },

    validateSolde() {
      // Vider le message d'erreur
      this.errors.solde = "";

      // Vérifier si le champ est vide
      if (!this.soldeInput || this.soldeInput.trim() === "") {
        this.errors.solde = "Le solde est obligatoire";
        return;
      }

      // Vérifier si c'est un nombre valide (uniquement des chiffres)
      const soldeRegex = /^\d+$/;
      if (!soldeRegex.test(this.soldeInput)) {
        this.errors.solde = "Le solde doit être un chiffre uniquement ! (0-9 uniquement)";
        return;
      }

      // Vérifier si c'est un nombre positif
      const soldeValue = Number(this.soldeInput);
      if (isNaN(soldeValue)) {
        this.errors.solde = "Veuillez entrer un nombre valide";
        return;
      }

      if (soldeValue <= 0) {
        this.errors.solde = "Le solde doit être supérieur à 0";
        return;
      }

      if (soldeValue > 999999999) {
        this.errors.solde = "Le solde est trop élevé (max 999 999 999)";
        return;
      }
    },

    formatNumber(value: number): string {
      return new Intl.NumberFormat('fr-MG').format(value);
    },

    async ajouterClient() {
      // Validation avant envoi
      this.validateNom();
      this.validateSolde();

      if (!this.isFormValid) {
        this.message = "Veuillez corriger les erreurs dans le formulaire";
        this.success = false;
        return;
      }

      try {
        const response = await axios.post(
          "http://localhost:8000/ajouter.php",
          {
            nom: this.nom.trim(),
            solde: Number(this.soldeInput),
          }
        );

        this.message = response.data.message;
        this.success = response.data.success;

        // Reset si succès
        if (this.success) {
          this.nom = "";
          this.soldeInput = "";
          this.errors = { nom: "", solde: "" };

          // Disparition automatique du message après 3 secondes
          setTimeout(() => {
            this.message = "";
          }, 3000);
        }

      } catch (error) {
        this.message = "Erreur de connexion au serveur";
        this.success = false;
        console.error(error);
      }
    },
  },
});
</script>

<style scoped>
.card {
  border-radius: 15px;
  border: none;
  background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
}

.card h3 {
  color: #16213e;
  font-weight: 700;
}

.form-label {
  color: #16213e;
  font-weight: 600;
}

.form-control {
  border-radius: 10px;
  border: 2px solid #e0e0e0;
  transition: all 0.3s ease;
  padding: 10px 15px;
}

.form-control:focus {
  border-color: #2ebe54;
  box-shadow: 0 0 0 0.2rem rgba(46, 190, 84, 0.25);
}

.form-control.is-invalid:focus {
  border-color: #dc3545;
  box-shadow: 0 0 0 0.2rem rgba(220, 53, 69, 0.25);
}

.btn-success {
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  border: none;
  border-radius: 10px;
  padding: 12px;
  font-weight: 600;
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.btn-success:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(46, 190, 84, 0.3);
}

.btn-success:active:not(:disabled) {
  transform: translateY(0);
}

.btn-success:disabled {
  opacity: 0.6;
  cursor: not-allowed;
}

.alert {
  border-radius: 10px;
  border: none;
  animation: slideInUp 0.3s ease;
}

.alert-success {
  background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
  color: #155724;
  border-left: 4px solid #28a745;
}

.alert-danger {
  background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
  color: #721c24;
  border-left: 4px solid #dc3545;
}

.text-muted {
  font-size: 12px;
  margin-top: 5px;
  display: block;
}

@keyframes slideInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Responsive */
@media (max-width: 768px) {
  .card {
    margin: 10px;
  }

  .card h3 {
    font-size: 24px;
  }
}
</style>
