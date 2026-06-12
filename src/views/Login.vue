<template>
  <div class="login-container">
    <div class="login-wrapper">

      <!-- Carte de connexion moderne -->
      <div class="login-card">

        <!-- Tabs Connexion / Inscription -->
        <div class="tabs-container">
          <button
            :class="['tab-btn', { active: activeTab === 'login' }]"
            @click="activeTab = 'login'"
          >
            <i class="fas fa-sign-in-alt"></i> Connexion
          </button>
          <button
            :class="['tab-btn', { active: activeTab === 'register' }]"
            @click="activeTab = 'register'"
          >
            <i class="fas fa-user-plus"></i> Inscription
          </button>
        </div>

        <!-- Logo/Brand -->
        <div class="login-header">
          <div class="logo-container">
            <div class="logo-icon">
              <svg width="48" height="48" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2V4M12 20V22M4 12H2M6.5 6.5L5 5M17.5 6.5L19 5M6.5 17.5L5 19M17.5 17.5L19 19M22 12H20M16 12C16 14.2091 14.2091 16 12 16C9.79086 16 8 14.2091 8 12C8 9.79086 9.79086 8 12 8C14.2091 8 16 9.79086 16 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                <circle cx="12" cy="12" r="3" fill="currentColor"/>
              </svg>
            </div>
            <h1 class="logo-text">Banque<span>Mada</span></h1>
          </div>
          <p class="subtitle">{{ activeTab === 'login' ? 'Accédez à votre espace sécurisé' : 'Créez votre compte gratuitement' }}</p>
        </div>

        <!-- FORMULAIRE DE CONNEXION -->
        <form v-if="activeTab === 'login'" @submit.prevent="connexion" class="login-form">
          <!-- Champ Login -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-user"></i>
            </div>
            <div class="input-field">
              <input
                v-model="username"
                type="text"
                required
                autocomplete="username"
              />
              <label>Nom d'utilisateur</label>
              <span class="input-border"></span>
            </div>
          </div>

          <!-- Champ Mot de passe -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-lock"></i>
            </div>
            <div class="input-field">
              <input
                v-model="password"
                :type="showPassword ? 'text' : 'password'"
                required
                autocomplete="current-password"
              />
              <label>Mot de passe</label>
              <span class="input-border"></span>
              <button
                type="button"
                class="password-toggle"
                @click="togglePassword"
              >
                <i :class="showPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>

          <!-- Options supplémentaires -->
          <div class="login-options">
            <label class="checkbox-container">
              <input type="checkbox" v-model="rememberMe">
              <span class="checkmark"></span>
              <span class="checkbox-text">Se souvenir de moi</span>
            </label>
            <a href="#" class="forgot-password" @click.prevent="forgotPassword">
              Mot de passe oublié ?
            </a>
          </div>

          <!-- Bouton de connexion -->
          <button type="submit" class="login-btn" :disabled="loading">
            <span v-if="!loading">
              <i class="fas fa-sign-in-alt"></i> Se connecter
            </span>
            <span v-else>
              <i class="fas fa-spinner fa-spin"></i> Connexion...
            </span>
          </button>
        </form>

        <!-- FORMULAIRE D'INSCRIPTION -->
        <form v-if="activeTab === 'register'" @submit.prevent="inscription" class="login-form">
          <!-- Champ Nom complet -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-user-circle"></i>
            </div>
            <div class="input-field">
              <input
                v-model="registerData.nom"
                type="text"
                required
              />
              <label>Nom complet</label>
              <span class="input-border"></span>
            </div>
          </div>

          <!-- Champ Email -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="input-field">
              <input
                v-model="registerData.email"
                type="email"
                required
              />
              <label>Email</label>
              <span class="input-border"></span>
            </div>
          </div>

          <!-- Champ Login -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-user"></i>
            </div>
            <div class="input-field">
              <input
                v-model="registerData.login"
                type="text"
                required
              />
              <label>Nom d'utilisateur</label>
              <span class="input-border"></span>
            </div>
          </div>

          <!-- Champ Mot de passe -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-lock"></i>
            </div>
            <div class="input-field">
              <input
                v-model="registerData.password"
                :type="showRegisterPassword ? 'text' : 'password'"
                required
              />
              <label>Mot de passe</label>
              <span class="input-border"></span>
              <button
                type="button"
                class="password-toggle"
                @click="toggleRegisterPassword"
              >
                <i :class="showRegisterPassword ? 'fas fa-eye-slash' : 'fas fa-eye'"></i>
              </button>
            </div>
          </div>

          <!-- Champ Confirmation mot de passe -->
          <div class="input-group-modern">
            <div class="input-icon">
              <i class="fas fa-lock"></i>
            </div>
            <div class="input-field">
              <input
                v-model="registerData.confirmPassword"
                :type="showRegisterPassword ? 'text' : 'password'"
                required
              />
              <label>Confirmer le mot de passe</label>
              <span class="input-border"></span>
            </div>
          </div>

          <!-- Bouton d'inscription -->
          <button type="submit" class="login-btn" :disabled="registerLoading">
            <span v-if="!registerLoading">
              <i class="fas fa-user-plus"></i> Créer mon compte
            </span>
            <span v-else>
              <i class="fas fa-spinner fa-spin"></i> Inscription...
            </span>
          </button>
        </form>

        <!-- Message d'erreur/succès -->
        <div v-if="message" :class="['message-box', messageType]">
          <i :class="messageType === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle'"></i>
          {{ message }}
        </div>

      </div>

      <!-- Décorations de fond -->
      <div class="bg-decoration">
        <div class="circle circle-1"></div>
        <div class="circle circle-2"></div>
        <div class="circle circle-3"></div>
      </div>

    </div>
  </div>
</template>

<script lang="ts">
import { defineComponent } from "vue";
import axios from "axios";

export default defineComponent({
  data() {
    return {
      activeTab: "login",

      // Connexion
      username: "",
      password: "",
      showPassword: false,
      loading: false,
      rememberMe: false,

      // Inscription
      registerData: {
        nom: "",
        email: "",
        login: "",
        password: "",
        confirmPassword: ""
      },
      showRegisterPassword: false,
      registerLoading: false,

      // Message
      message: "",
      messageType: "error"
    };
  },

  mounted() {
    const savedLogin = localStorage.getItem("savedLogin");
    if (savedLogin) {
      this.username = savedLogin;
      this.rememberMe = true;
    }
  },

  methods: {
    togglePassword() {
      this.showPassword = !this.showPassword;
    },

    toggleRegisterPassword() {
      this.showRegisterPassword = !this.showRegisterPassword;
    },

    async connexion() {
      if (!this.username || !this.password) {
        this.showMessage("Veuillez remplir tous les champs", "error");
        return;
      }

      this.loading = true;
      this.message = "";

      try {
        const response = await axios.post("http://localhost:8000/login.php", {
          login: this.username,
          password: this.password,
        });

        if (response.data.success) {
          localStorage.setItem("auth", "true");
          if (response.data.user) {
            localStorage.setItem("user", JSON.stringify(response.data.user));
          }
          if (this.rememberMe) {
            localStorage.setItem("savedLogin", this.username);
          } else {
            localStorage.removeItem("savedLogin");
          }
          this.$router.push("/liste");
        } else {
          this.showMessage(response.data.message, "error");
          this.shakeCard();
        }
      } catch (error) {
        this.showMessage("Erreur de connexion au serveur", "error");
        this.shakeCard();
      } finally {
        this.loading = false;
      }
    },

    async inscription() {
      // Validation
      if (!this.registerData.nom || !this.registerData.email || !this.registerData.login || !this.registerData.password) {
        this.showMessage("Veuillez remplir tous les champs", "error");
        return;
      }

      if (this.registerData.password !== this.registerData.confirmPassword) {
        this.showMessage("Les mots de passe ne correspondent pas", "error");
        return;
      }

      if (this.registerData.password.length < 4) {
        this.showMessage("Le mot de passe doit contenir au moins 4 caractères", "error");
        return;
      }

      if (!this.registerData.email.includes('@')) {
        this.showMessage("Veuillez entrer un email valide", "error");
        return;
      }

      this.registerLoading = true;
      this.message = "";

      try {
        const response = await axios.post("http://localhost:8000/register.php", {
          nom: this.registerData.nom,
          email: this.registerData.email,
          login: this.registerData.login,
          password: this.registerData.password,
          role: "utilisateur"
        });

        if (response.data.success) {
          this.showMessage(response.data.message, "success");
          // Réinitialiser le formulaire
          this.registerData = {
            nom: "",
            email: "",
            login: "",
            password: "",
            confirmPassword: ""
          };
          // Basculer vers la connexion après 2 secondes
          setTimeout(() => {
            this.activeTab = "login";
            this.username = this.registerData.login;
          }, 2000);
        } else {
          this.showMessage(response.data.message, "error");
        }
      } catch (error) {
        this.showMessage("Erreur lors de l'inscription", "error");
      } finally {
        this.registerLoading = false;
      }
    },

    shakeCard() {
      const card = document.querySelector('.login-card');
      if (card) {
        card.classList.add('shake');
        setTimeout(() => {
          card.classList.remove('shake');
        }, 500);
      }
    },

    forgotPassword() {
      this.showMessage("Contactez votre administrateur pour réinitialiser votre mot de passe", "error");
    },

    showMessage(msg: string, type: string) {
      this.message = msg;
      this.messageType = type;
      setTimeout(() => {
        this.message = "";
      }, 4000);
    }
  },
});
</script>

<style scoped>
/* Reset et base */
.login-container {
  min-height: 100vh;
  width: 100%;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  position: relative;
  overflow: hidden;
}

.login-wrapper {
  position: relative;
  min-height: 100vh;
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 20px;
}

/* Carte principale */
.login-card {
  position: relative;
  width: 100%;
  max-width: 500px;
  background: rgba(255, 255, 255, 0.98);
  border-radius: 30px;
  padding: 40px 35px;
  box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
  backdrop-filter: blur(10px);
  animation: fadeInUp 0.6s ease-out;
  z-index: 10;
}

/* Tabs */
.tabs-container {
  display: flex;
  gap: 10px;
  margin-bottom: 30px;
  background: #f0f0f0;
  padding: 5px;
  border-radius: 50px;
}

.tab-btn {
  flex: 1;
  padding: 10px;
  border: none;
  background: transparent;
  border-radius: 50px;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  color: #666;
}

.tab-btn i {
  margin-right: 8px;
}

.tab-btn.active {
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  color: white;
  box-shadow: 0 2px 10px rgba(46, 190, 84, 0.3);
}

.tab-btn:hover:not(.active) {
  background: #e0e0e0;
}

/* Header */
.login-header {
  text-align: center;
  margin-bottom: 30px;
}

.logo-container {
  margin-bottom: 15px;
}

.logo-icon {
  display: inline-block;
  color: #2ebe54;
  animation: rotate 10s linear infinite;
}

.logo-text {
  font-size: 28px;
  font-weight: 700;
  margin: 0;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.logo-text span {
  background: linear-gradient(135deg, #16213e 0%, #2ebe54 100%);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.subtitle {
  color: #666;
  margin: 5px 0 0;
  font-size: 13px;
}

/* Formulaire */
.login-form {
  margin-bottom: 20px;
}

/* Input moderne */
.input-group-modern {
  display: flex;
  gap: 12px;
  margin-bottom: 25px;
  align-items: flex-start;
}

.input-icon {
  flex-shrink: 0;
  width: 42px;
  height: 42px;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  border-radius: 10px;
  display: flex;
  align-items: center;
  justify-content: center;
  color: white;
  font-size: 16px;
}

.input-field {
  flex: 1;
  position: relative;
}

.input-field input {
  width: 100%;
  padding: 10px 0;
  font-size: 15px;
  border: none;
  border-bottom: 2px solid #ddd;
  outline: none;
  background: transparent;
  transition: all 0.3s ease;
}

.input-field label {
  position: absolute;
  left: 0;
  top: 10px;
  color: #999;
  font-size: 15px;
  pointer-events: none;
  transition: all 0.3s ease;
}

.input-field input:focus ~ label,
.input-field input:valid ~ label {
  top: -18px;
  font-size: 11px;
  color: #2ebe54;
}

.input-field input:focus {
  border-bottom-color: #2ebe54;
}

.input-border {
  position: absolute;
  bottom: 0;
  left: 0;
  width: 0;
  height: 2px;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  transition: width 0.3s ease;
}

.input-field input:focus ~ .input-border {
  width: 100%;
}

.password-toggle {
  position: absolute;
  right: 0;
  top: 50%;
  transform: translateY(-50%);
  background: none;
  border: none;
  color: #999;
  cursor: pointer;
  padding: 5px;
}

.password-toggle:hover {
  color: #2ebe54;
}

/* Options */
.login-options {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 25px;
  font-size: 13px;
}

.checkbox-container {
  display: flex;
  align-items: center;
  cursor: pointer;
  user-select: none;
  position: relative;
  padding-left: 25px;
}

.checkbox-container input {
  position: absolute;
  opacity: 0;
  cursor: pointer;
}

.checkmark {
  position: absolute;
  left: 0;
  height: 16px;
  width: 16px;
  background-color: #fff;
  border: 2px solid #ddd;
  border-radius: 4px;
  transition: all 0.3s ease;
}

.checkbox-container:hover input ~ .checkmark {
  border-color: #2ebe54;
}

.checkbox-container input:checked ~ .checkmark {
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  border-color: #2ebe54;
}

.checkmark:after {
  content: "";
  position: absolute;
  display: none;
}

.checkbox-container input:checked ~ .checkmark:after {
  display: block;
}

.checkbox-container .checkmark:after {
  left: 4px;
  top: 1px;
  width: 4px;
  height: 8px;
  border: solid white;
  border-width: 0 2px 2px 0;
  transform: rotate(45deg);
}

.checkbox-text {
  color: #666;
  font-size: 12px;
}

.forgot-password {
  color: #2ebe54;
  text-decoration: none;
  font-size: 12px;
  transition: color 0.3s ease;
}

.forgot-password:hover {
  color: #16213e;
  text-decoration: underline;
}

/* Bouton */
.login-btn {
  width: 100%;
  padding: 12px;
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  border: none;
  border-radius: 25px;
  color: white;
  font-size: 14px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 4px 15px rgba(46, 190, 84, 0.3);
}

.login-btn:hover:not(:disabled) {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(46, 190, 84, 0.4);
}

.login-btn:active:not(:disabled) {
  transform: translateY(0);
}

.login-btn:disabled {
  opacity: 0.7;
  cursor: not-allowed;
}

/* Message box */
.message-box {
  padding: 10px;
  border-radius: 10px;
  margin-top: 15px;
  font-size: 13px;
  text-align: center;
  animation: shake 0.5s ease;
}

.message-box i {
  margin-right: 8px;
}

.message-box.error {
  background: #fee;
  color: #c33;
  border-left: 3px solid #dc3545;
}

.message-box.success {
  background: #d4edda;
  color: #155724;
  border-left: 3px solid #28a745;
}

/* Décorations */
.bg-decoration {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  overflow: hidden;
  z-index: 1;
}

.circle {
  position: absolute;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  animation: float 20s infinite;
}

.circle-1 {
  width: 300px;
  height: 300px;
  top: -150px;
  right: -150px;
}

.circle-2 {
  width: 200px;
  height: 200px;
  bottom: -100px;
  left: -100px;
  animation-delay: -5s;
}

.circle-3 {
  width: 150px;
  height: 150px;
  bottom: 20%;
  right: 10%;
  animation-delay: -10s;
}

/* Animations */
@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(30px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

@keyframes shake {
  0%, 100% { transform: translateX(0); }
  25% { transform: translateX(-5px); }
  75% { transform: translateX(5px); }
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

@keyframes float {
  0%, 100% { transform: translateY(0) rotate(0deg); }
  50% { transform: translateY(-20px) rotate(10deg); }
}

.shake {
  animation: shake 0.5s ease;
}

/* Responsive */
@media (max-width: 768px) {
  .login-card {
    padding: 30px 20px;
  }

  .logo-text {
    font-size: 24px;
  }

  .input-icon {
    width: 38px;
    height: 38px;
    font-size: 14px;
  }

  .input-group-modern {
    gap: 10px;
    margin-bottom: 20px;
  }
}

@media (max-width: 480px) {
  .login-options {
    flex-direction: column;
    gap: 12px;
    align-items: flex-start;
  }

  .tabs-container {
    margin-bottom: 20px;
  }

  .tab-btn {
    padding: 8px;
    font-size: 12px;
  }
}
</style>
