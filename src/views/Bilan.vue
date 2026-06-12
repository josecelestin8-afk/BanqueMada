<template>
  <div class="container mt-4">
    <h2 class="mb-3 text-center">Bilan Bancaire</h2>

    <!-- Cartes statistiques compactes -->
    <div class="row g-2 mb-3">
      <div class="col-md-4">
        <div class="card stat-card total-card text-center p-2">
          <div class="card-body p-2">
            <!-- <i class="fas fa-chart-line stat-icon-small"></i> -->
            <h6 class="stat-title-small">Total</h6>
            <h5 class="stat-value-small">{{ formatNumber(total) }} Ar</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-card min-card text-center p-2">
          <div class="card-body p-2">
            <!-- <i class="fas fa-arrow-down stat-icon-small"></i> -->
            <h6 class="stat-title-small">Minimum</h6>
            <h5 class="stat-value-small">{{ formatNumber(minimum) }} Ar</h5>
          </div>
        </div>
      </div>

      <div class="col-md-4">
        <div class="card stat-card max-card text-center p-2">
          <div class="card-body p-2">
            <!-- <i class="fas fa-arrow-up stat-icon-small"></i> -->
            <h6 class="stat-title-small">Maximum</h6>
            <h5 class="stat-value-small">{{ formatNumber(maximum) }} Ar</h5>
          </div>
        </div>
      </div>
    </div>

    <!-- Message -->
    <div v-if="message" :class="['alert', messageType, 'alert-sm p-2 mb-2']">
      <i :class="messageType === 'alert-success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
      {{ message }}
    </div>

    <!-- Histogramme compact -->
    <div class="card shadow-sm">
      <div class="card-header py-2">
        <small>Histogramme des soldes</small>
      </div>
      <div class="card-body p-2">
        <canvas id="bilanChart" style="height: 250px;"></canvas>
      </div>
    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from "vue";
import axios from "axios";
import Chart from "chart.js/auto";

export default defineComponent({
  name: "BilanView",

  data() {
    return {
      total: 0,
      minimum: 0,
      maximum: 0,
      message: "",
      messageType: "alert-info",
      barChart: null as Chart | null,
    };
  },

  async mounted() {
    await this.chargerBilan();
  },

  beforeUnmount() {
    if (this.barChart) {
      this.barChart.destroy();
    }
  },

  methods: {
    async chargerBilan() {
      try {
        const response = await axios.get("http://localhost:8000/bilan.php");

        this.total = Number(response.data.total);
        this.minimum = Number(response.data.minimum);
        this.maximum = Number(response.data.maximum);

        this.afficherHistogramme();
        this.showMessage("Bilan chargé", "alert-success");

      } catch (error) {
        this.showMessage("Erreur de chargement", "alert-danger");
      }
    },

    afficherHistogramme() {
      const canvas = document.getElementById("bilanChart") as HTMLCanvasElement;

      if (this.barChart) {
        this.barChart.destroy();
      }

      this.barChart = new Chart(canvas, {
        type: "bar",
        data: {
          labels: ["Total", "Min", "Max"],
          datasets: [{
            label: "Ar",
            data: [this.total, this.minimum, this.maximum],
            backgroundColor: ["#2ebe54", "#dc3545", "#ffc107"],
            borderRadius: 5,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: true,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => `${ctx.raw.toLocaleString('fr-MG')} Ar`
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { callback: (val) => Number(val).toLocaleString('fr-MG') }
            }
          }
        },
      });
    },

    formatNumber(value: number): string {
      return value.toLocaleString('fr-MG');
    },

    showMessage(msg: string, type: string) {
      this.message = msg;
      this.messageType = type;
      setTimeout(() => this.message = "", 2000);
    },
  },
});
</script>

<style scoped>
/* Cartes compactes */
.stat-card {
  border: none;
  border-radius: 8px;
  transition: transform 0.2s;
}

.stat-card:hover {
  transform: translateY(-2px);
}

.total-card {
  background: linear-gradient(135deg, #2ebe54, #16213e);
  color: white;
}

.min-card {
  background: linear-gradient(135deg, #dc3545, #c82333);
  color: white;
}

.max-card {
  background: linear-gradient(135deg, #ffc107, #ff9800);
  color: white;
}

.stat-icon-small {
  font-size: 20px;
  margin-bottom: 5px;
  display: inline-block;
}

.stat-title-small {
  font-size: 11px;
  margin: 0;
  opacity: 0.9;
  text-transform: uppercase;
}

.stat-value-small {
  font-size: 16px;
  margin: 0;
  font-weight: bold;
}

/* Alert compact */
.alert-sm {
  font-size: 12px;
  padding: 6px 12px;
}

.alert-success {
  background: #d4edda;
  color: #155724;
  border-left: 3px solid #28a745;
}

.alert-danger {
  background: #f8d7da;
  color: #721c24;
  border-left: 3px solid #dc3545;
}

/* Card compact */
.card-header {
  background: #16213e;
  color: white;
  font-size: 13px;
}

.shadow-sm {
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
}
</style>
