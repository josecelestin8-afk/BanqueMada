<template>
  <div class="container mt-4">

    <div class="content-card">
      <div class="card-header-custom">
        <h2 class="mb-0">
          <i class="fas fa-list"></i> Liste des clients
        </h2>
        <!-- <button class="btn-refresh" @click="loadClients" title="Actualiser">
          <i class="fas fa-sync-alt" :class="{ spinning: loading }"></i>
        </button> -->
      </div>

      <!-- MESSAGE DE NOTIFICATION -->
      <div v-if="message" :class="['alert', messageType, 'alert-dismissible fade show']" role="alert">
        <i :class="messageType === 'alert-success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
        {{ message }}
        <button type="button" class="btn-close" @click="message = ''"></button>
      </div>

      <!-- LOADING SPINNER -->
      <div v-if="loading" class="text-center my-5">
        <div class="spinner-border text-success" role="status">
          <span class="visually-hidden">Chargement...</span>
        </div>
        <p class="mt-2">Chargement des clients...</p>
      </div>

      <!-- CONTENU PRINCIPAL -->
      <div v-if="!loading">

        <!-- Barre de recherche -->
        <div class="search-section">
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-search"></i></span>
            <input
              v-model="search"
              type="text"
              class="form-control"
              placeholder="Rechercher par nom..."
            />
            <button v-if="search" class="btn btn-outline-secondary" @click="clearSearch">
              <i class="fas fa-times"></i>
            </button>
          </div>
          <div class="search-info" v-if="search">
            {{ filteredClients.length }} résultat(s) trouvé(s)
          </div>
        </div>

        <!-- TABLEAU -->
        <div class="table-responsive">
          <table class="table table-modern">
            <thead>
              <tr>
                <th>Id</th>
                <th>Numéro de Compte</th>
                <th>Nom</th>
                <th>Solde (Ar)</th>
                <th>Observation</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <tr v-for="c in paginatedClients" :key="c.numCompte">
                <td class="fw-bold">{{ c.id }}</td>
                <td class="fw-bold">{{ c.numCompte }}</td>
                <td>
                  {{ c.nom }}
                </td>
                <td>
                  <span class="solde-badge" :class="getSoldeClass(c.solde)">
                    {{ formatNumber(c.solde) }}
                  </span>
                </td>
                <td>
                  <span class="observation-badge" :class="getObservationClass(c.solde)">
                    {{ observation(c.solde) }}
                  </span>
                </td>
                <td>
                  <button
                    class="btn-action btn-edit"
                    @click="openEdit(c)"
                    title="Modifier"
                  >
                    <i class="fas fa-edit"></i>
                  </button>
                  <button
                    class="btn-action btn-delete"
                    @click="openDelete(c)"
                    title="Supprimer"
                  >
                    <i class="fas fa-trash"></i>
                  </button>
                </td>
              </tr>
              <tr v-if="paginatedClients.length === 0">
                <td colspan="5" class="text-center py-5">
                  <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                  <p class="text-muted">Aucun client trouvé</p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- PAGINATION -->
        <div class="pagination-wrapper">
          <div class="pagination-info">
            Affichage de {{ (currentPage - 1) * perPage + 1 }} à
            {{ Math.min(currentPage * perPage, filteredClients.length) }} sur
            {{ filteredClients.length }} clients
          </div>
          <nav>
            <ul class="pagination modern-pagination">
              <li class="page-item" :class="{ disabled: currentPage === 1 }">
                <button class="page-link" @click="firstPage">
                  <i class="fas fa-angle-double-left"></i>
                </button>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === 1 }">
                <button class="page-link" @click="prevPage">
                  <i class="fas fa-angle-left"></i>
                </button>
              </li>
              <li
                class="page-item"
                v-for="page in displayedPages"
                :key="page"
                :class="{ active: currentPage === page }"
              >
                <button class="page-link" @click="goToPage(page)">
                  {{ page }}
                </button>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                <button class="page-link" @click="nextPage">
                  <i class="fas fa-angle-right"></i>
                </button>
              </li>
              <li class="page-item" :class="{ disabled: currentPage === totalPages }">
                <button class="page-link" @click="lastPage">
                  <i class="fas fa-angle-double-right"></i>
                </button>
              </li>
            </ul>
          </nav>
        </div>

      </div>
    </div>

    <!-- MODAL MODIFICATION -->
    <div class="modal fade" id="editModal" tabindex="-1" ref="editModal">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-modal">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="fas fa-edit text-success"></i>
              Modifier client
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-bold">
                <!-- <i class="fas fa-user"></i>  -->
                Nom du client
              </label>
              <input
                v-model="editClient.nom"
                class="form-control modern-input"
                placeholder="Saisir le nom"
                :class="{ 'is-invalid': editError.nom }"
              />
              <div class="invalid-feedback" v-if="editError.nom">
                {{ editError.nom }}
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label fw-bold">
                <!-- <i class="fas fa-money-bill-wave"></i>  -->
                Solde (Ar)
              </label>
              <input
                v-model="editClient.solde"
                type="number"
                class="form-control modern-input"
                placeholder="Saisir le solde"
                :class="{ 'is-invalid': editError.solde }"
              />
              <div class="invalid-feedback" v-if="editError.solde">
                {{ editError.solde }}
              </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="fas fa-times"></i> Annuler
            </button>
            <button type="button" class="btn btn-success" @click="updateClient" :disabled="updateLoading">
              <i class="fas fa-save"></i> {{ updateLoading ? 'Enregistrement...' : 'Enregistrer' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- MODAL SUPPRESSION -->
    <div class="modal fade" id="deleteModal" tabindex="-1" ref="deleteModal">
      <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content modern-modal">
          <div class="modal-header">
            <h5 class="modal-title">
              <i class="fas fa-exclamation-triangle text-danger"></i>
              Confirmation
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
          </div>
          <div class="modal-body text-center">
            <i class="fas fa-user-slash fa-4x text-danger mb-3"></i>
            <p>Supprimer <strong>{{ deleteClient.nom }}</strong> ?</p>
            <small class="text-muted">Cette action est irréversible</small>
          </div>
          <div class="modal-footer justify-content-center">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
              <i class="fas fa-times"></i> Annuler
            </button>
            <button type="button" class="btn btn-danger" @click="deleteClientAction" :disabled="deleteLoading">
              <i class="fas fa-trash"></i> {{ deleteLoading ? 'Suppression...' : 'Confirmer' }}
            </button>
          </div>
        </div>
      </div>
    </div>

  </div>
</template>

<script lang="ts">
import { defineComponent } from "vue";
import axios from "axios";
import { Modal } from "bootstrap";

interface Client {
  numCompte: number;
  nom: string;
  solde: number;
}

export default defineComponent({

  data() {
    return {
      clients: [] as Client[],
      message: "",
      messageType: "alert-info",
      search: "",

      loading: false,
      updateLoading: false,
      deleteLoading: false,

      editClient: {} as Client,
      deleteClient: {} as Client,

      editError: {
        nom: "",
        solde: ""
      },

      currentPage: 1,
      perPage: 5,

      editModal: null as Modal | null,
      deleteModal: null as Modal | null,
    };
  },

  mounted() {
    this.loadClients();
    this.$nextTick(() => {
      this.editModal = new Modal(document.getElementById("editModal") as HTMLElement);
      this.deleteModal = new Modal(document.getElementById("deleteModal") as HTMLElement);
    });
  },

  computed: {

    filteredClients(): Client[] {
      return this.clients.filter(c =>
        c.nom.toLowerCase().includes(this.search.toLowerCase())
      );
    },

    paginatedClients(): Client[] {
      const start = (this.currentPage - 1) * this.perPage;
      return this.filteredClients.slice(start, start + this.perPage);
    },

    totalPages(): number {
      return Math.ceil(this.filteredClients.length / this.perPage);
    },

    displayedPages(): number[] {
      const pages = [];
      const maxVisible = 5;
      let start = Math.max(1, this.currentPage - Math.floor(maxVisible / 2));
      let end = Math.min(this.totalPages, start + maxVisible - 1);

      if (end - start + 1 < maxVisible) {
        start = Math.max(1, end - maxVisible + 1);
      }

      for (let i = start; i <= end; i++) {
        pages.push(i);
      }
      return pages;
    },

    totalSolde(): number {
      return this.clients.reduce((sum, client) => sum + client.solde, 0);
    },

    soldeMoyen(): number {
      if (this.clients.length === 0) return 0;
      return Math.floor(this.totalSolde / this.clients.length);
    },

    maxSolde(): number {
      if (this.clients.length === 0) return 0;
      return Math.max(...this.clients.map(c => c.solde));
    }

  },

  methods: {

    async loadClients() {
      this.loading = true;
      try {
        const res = await axios.get("http://localhost:8000/liste.php");
        this.clients = res.data;
      } catch (error) {
        this.showMessage("❌ Erreur de chargement des clients", "alert-danger");
        console.error(error);
      } finally {
        this.loading = false;
      }
    },

    observation(solde: number): string {
      if (solde < 1000) return "Insuffisant";
      if (solde <= 5000) return "Moyen";
      return "Élevé";
    },

    getSoldeClass(solde: number): string {
      if (solde < 1000) return "solde-faible";
      if (solde <= 5000) return "solde-moyen";
      return "solde-eleve";
    },

    getObservationClass(solde: number): string {
      if (solde < 1000) return "obs-insuffisant";
      if (solde <= 5000) return "obs-moyen";
      return "obs-eleve";
    },

    getObservationIcon(solde: number): string {
      if (solde < 1000) return "fas fa-exclamation-triangle";
      if (solde <= 5000) return "fas fa-chart-line";
      return "fas fa-chart-line";
    },

    formatNumber(value: number): string {
      return new Intl.NumberFormat('fr-MG').format(value);
    },

    clearSearch() {
      this.search = "";
      this.currentPage = 1;
    },

    firstPage() {
      this.currentPage = 1;
    },

    lastPage() {
      this.currentPage = this.totalPages;
    },

    openEdit(client: Client) {
      this.editClient = { ...client };
      this.editError = { nom: "", solde: "" };
      this.editModal?.show();
    },

    validateEdit(): boolean {
      let isValid = true;
      this.editError = { nom: "", solde: "" };

      if (!this.editClient.nom || this.editClient.nom.trim() === "") {
        this.editError.nom = "Le nom est requis";
        isValid = false;
      }

      if (this.editClient.solde === undefined || this.editClient.solde < 0) {
        this.editError.solde = "Le solde doit être un nombre positif";
        isValid = false;
      }

      return isValid;
    },

    async updateClient() {
      if (!this.validateEdit()) return;

      this.updateLoading = true;
      try {
        const res = await axios.post(
          "http://localhost:8000/modifier.php",
          this.editClient
        );

        if (res.data.success) {
          this.showMessage(res.data.message, "alert-success");
          await this.loadClients();
          this.editModal?.hide();
        } else {
          this.showMessage(res.data.message, "alert-danger");
        }

      } catch (error: any) {
        let errorMsg = "❌ Erreur lors de la modification";
        if (error.response && error.response.data && error.response.data.message) {
          errorMsg = error.response.data.message;
        }
        this.showMessage(errorMsg, "alert-danger");
        console.error(error);
      } finally {
        this.updateLoading = false;
      }
    },

    openDelete(client: Client) {
      this.deleteClient = client;
      this.deleteModal?.show();
    },

    async deleteClientAction() {
      this.deleteLoading = true;
      try {
        const res = await axios.post(
          "http://localhost:8000/supprimer.php",
          { numCompte: this.deleteClient.numCompte }
        );

        if (res.data.success) {
          this.showMessage(res.data.message, "alert-success");
          await this.loadClients();
          this.deleteModal?.hide();

          if (this.paginatedClients.length === 0 && this.currentPage > 1) {
            this.currentPage--;
          }
        } else {
          this.showMessage(res.data.message, "alert-danger");
        }

      } catch (error: any) {
        let errorMsg = "❌ Erreur lors de la suppression";
        if (error.response && error.response.data && error.response.data.message) {
          errorMsg = error.response.data.message;
        }
        this.showMessage(errorMsg, "alert-danger");
        console.error(error);
      } finally {
        this.deleteLoading = false;
      }
    },

    nextPage() {
      if (this.currentPage < this.totalPages) this.currentPage++;
    },

    prevPage() {
      if (this.currentPage > 1) this.currentPage--;
    },

    goToPage(page: number) {
      this.currentPage = page;
    },

    showMessage(msg: string, type: string = "alert-info") {
      this.message = msg;
      this.messageType = type;

      setTimeout(() => {
        this.message = "";
      }, 4000);
    }
  }
});
</script>

<style scoped>
/* Styles modernes */
.stats-header {
  animation: fadeInUp 0.5s ease;
}

.stat-card {
  background: linear-gradient(135deg, #fff 0%, #f8f9fa 100%);
  border-radius: 15px;
  padding: 20px;
  display: flex;
  align-items: center;
  gap: 15px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
  transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.stat-card:hover {
  transform: translateY(-5px);
  box-shadow: 0 5px 20px rgba(0,0,0,0.12);
}

.stat-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 24px;
}

.stat-info h3 {
  margin: 0;
  font-size: 24px;
  font-weight: bold;
  color: #2ebe54;
}

.stat-info p {
  margin: 0;
  color: #666;
  font-size: 14px;
}

.content-card {
  background: white;
  border-radius: 15px;
  padding: 25px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.08);
}

.card-header-custom {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  padding-bottom: 15px;
  border-bottom: 2px solid #f0f0f0;
}

.card-header-custom h2 {
  font-size: 24px;
  color: #16213e;
}

.btn-refresh {
  background: none;
  border: none;
  font-size: 20px;
  color: #2ebe54;
  cursor: pointer;
  transition: transform 0.3s ease;
}

.btn-refresh:hover {
  transform: rotate(180deg);
}

.spinning {
  animation: spin 1s linear infinite;
}

@keyframes spin {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Alertes */
.alert {
  border-radius: 12px;
  border: none;
  padding: 15px 20px;
  font-weight: 500;
  animation: slideInRight 0.3s ease;
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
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

.alert-info {
  background: linear-gradient(135deg, #d1ecf1 0%, #bee5eb 100%);
  color: #0c5460;
  border-left: 4px solid #17a2b8;
}

@keyframes slideInRight {
  from {
    opacity: 0;
    transform: translateX(100%);
  }
  to {
    opacity: 1;
    transform: translateX(0);
  }
}

.search-section {
  margin-bottom: 20px;
}

.search-info {
  margin-top: 8px;
  font-size: 14px;
  color: #666;
}

.table-modern {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
}

.table-modern thead th {
  background: #16213e;
  color: white;
  padding: 12px;
  border: none;
}

.table-modern tbody tr {
  background: white;
  box-shadow: 0 2px 5px rgba(0,0,0,0.05);
  transition: transform 0.3s ease;
}

.table-modern tbody tr:hover {
  transform: translateX(5px);
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.table-modern td {
  padding: 12px;
  border: none;
  vertical-align: middle;
}

.solde-badge {
  display: inline-block;
  padding: 4px 12px;
  border-radius: 20px;
  font-weight: 500;
}

.solde-faible {
  background: #fee;
  color: #000000;
}

.solde-moyen {
  background: #fff3cd;
  color: #000000;
}

.solde-eleve {
  background: #d4edda;
  color: #000000;
}

.observation-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 13px;
}

.obs-insuffisant {
  background: #fee;
  color: #000000;
}

.obs-moyen {
  background: #fff3cd;
  color: #000000;
}

.obs-eleve {
  background: #d4edda;
  color: #000000;
}

.btn-action {
  width: 32px;
  height: 32px;
  border: none;
  border-radius: 8px;
  margin: 0 3px;
  cursor: pointer;
  transition: all 0.3s ease;
}

.btn-edit {
  background: green;
  color: white;
}

.btn-edit:hover {
  background: #04a652;
  transform: scale(1.1);
}

.btn-delete {
  background: #dc3545;
  color: white;
}

.btn-delete:hover {
  background: #c82333;
  transform: scale(1.1);
}

.pagination-wrapper {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 20px;
  padding-top: 15px;
  border-top: 1px solid #e0e0e0;
}

.pagination-info {
  font-size: 14px;
  color: #666;
}

.modern-pagination {
  margin: 0;
}

.modern-pagination .page-link {
  border: none;
  margin: 0 3px;
  border-radius: 8px;
  color: #16213e;
  transition: all 0.3s ease;
}

.modern-pagination .page-item.active .page-link {
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  color: white;
}

.modern-pagination .page-link:hover {
  transform: translateY(-2px);
  background: #2ebe54;
  color: white;
}

.modern-modal {
  border-radius: 15px;
  border: none;
}

.modern-input {
  border-radius: 8px;
  border: 1px solid #ddd;
  transition: all 0.3s ease;
}

.modern-input:focus {
  border-color: #2ebe54;
  box-shadow: 0 0 0 0.2rem rgba(46, 190, 84, 0.25);
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@media (max-width: 768px) {
  .pagination-wrapper {
    flex-direction: column;
    gap: 15px;
  }

  .stat-card {
    padding: 15px;
  }

  .stat-icon {
    width: 50px;
    height: 50px;
    font-size: 20px;
  }

  .stat-info h3 {
    font-size: 18px;
  }
}
</style>
