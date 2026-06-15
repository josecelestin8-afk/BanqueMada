<script setup lang="ts">
import { RouterLink, RouterView, useRoute, useRouter } from 'vue-router'
import { ref, onMounted } from 'vue'

const route = useRoute()
const router = useRouter()
const isMobileMenuOpen = ref(false)
const currentUser = ref({
  login: '',
  nom: '',
  email: '',
  role: ''
})

// Charger l'utilisateur connecté
onMounted(() => {
  const userStr = localStorage.getItem("user")
  if (userStr) {
    try {
      currentUser.value = JSON.parse(userStr)
    } catch (e) {
      console.error("Erreur lors du chargement de l'utilisateur", e)
    }
  }
})

function logout() {
  localStorage.removeItem("auth")
  localStorage.removeItem("user") // Supprimer aussi les infos utilisateur
  router.push("/")
}

function closeMobileMenu() {
  isMobileMenuOpen.value = false
}

</script>

<template>
  <div>
    <!-- NAVBAR MODERNE -->
    <nav v-if="route.path !== '/'" class="navbar">
      <div class="nav-container">

        <!-- Logo / Brand -->
        <RouterLink class="nav-brand" to="/liste">
          <div class="brand-icon">
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M12 2V4M12 20V22M4 12H2M6.5 6.5L5 5M17.5 6.5L19 5M6.5 17.5L5 19M17.5 17.5L19 19M22 12H20M16 12C16 14.2091 14.2091 16 12 16C9.79086 16 8 14.2091 8 12C8 9.79086 9.79086 8 12 8C14.2091 8 16 9.79086 16 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
              <circle cx="12" cy="12" r="3" fill="currentColor"/>
            </svg>
          </div>
          <span class="brand-text">Banque<span class="brand-highlight">Mada</span></span>
        </RouterLink>

        <!-- Desktop Navigation -->
        <div class="nav-links-desktop">
          <RouterLink class="nav-link" to="/ajout" active-class="active">
            <i class="fas fa-plus-circle"></i>
            <span>Ajout</span>
          </RouterLink>

          <RouterLink class="nav-link" to="/liste" active-class="active">
            <i class="fas fa-users"></i>
            <span>Liste</span>
          </RouterLink>

          <RouterLink class="nav-link" to="/bilan" active-class="active">
            <i class="fas fa-chart-line"></i>
            <span>Bilan</span>
          </RouterLink>
        </div>

        <!-- User Actions Desktop -->
        <div class="nav-actions-desktop">
          <div class="user-info">
            <div class="user-avatar">
              <!-- <span class="avatar-initials">{{ getInitials() }}</span> -->
            </div>
            <div class="user-details">
              <!-- <span class="user-name">{{ getDisplayName() }}</span>
              <span class="user-role" v-if="currentUser.role === 'admin'">Administrateur</span>
              <span class="user-role" v-else>Utilisateur</span> -->
            </div>
          </div>
          <button class="btn-logout" @click="logout">
            <i class="fas fa-sign-out-alt"></i>
          </button>
        </div>

        <!-- Mobile Menu Button -->
        <button
          class="mobile-menu-btn"
          @click="isMobileMenuOpen = !isMobileMenuOpen"
          :class="{ active: isMobileMenuOpen }"
        >
          <span class="menu-icon">
            <span></span>
            <span></span>
            <span></span>
          </span>
        </button>
      </div>
    </nav>

    <!-- Overlay for mobile menu -->
    <div
      v-if="isMobileMenuOpen"
      class="mobile-overlay"
      @click="closeMobileMenu"
    ></div>

    <!-- ROUTER -->
    <div class="main-container">
      <RouterView />
    </div>
  </div>
</template>

<style scoped>
/* Variables modernes */
:root {
  --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  --primary-color: #667eea;
  --secondary-color: #764ba2;
  --dark-bg: #1a1a2e;
  --card-bg: #16213e;
  --text-light: #eee;
  --text-gray: #a0a0a0;
  --success: #10b981;
  --danger: #ef4444;
}

/* Navbar principale */
.navbar {
  background: linear-gradient(135deg, #2ebe54 0%, #16213e 100%);
  backdrop-filter: blur(10px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 1000;
  border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.nav-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 0.75rem 2rem;
  display: flex;
  justify-content: space-between;
  align-items: center;
  width: 100%;
}

/* Brand / Logo */
.nav-brand {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  text-decoration: none;
  font-weight: 700;
  font-size: 1.5rem;
  transition: transform 0.3s ease;
}

.nav-brand:hover {
  transform: scale(1.05);
}

.brand-icon {
  color: var(--primary-color);
  display: flex;
  align-items: center;
  animation: rotate 10s linear infinite;
}

@keyframes rotate {
  from {
    transform: rotate(0deg);
  }
  to {
    transform: rotate(360deg);
  }
}

.brand-text {
  background: linear-gradient(135deg, #fff 0%, var(--primary-color) 100%);
  -webkit-background-clip: text;
  background-clip: text;
  /* color: transparent; */
}

.brand-highlight {
  background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
  -webkit-background-clip: text;
  background-clip: text;
  /* color: transparent; */
}

/* Navigation Desktop */
.nav-links-desktop {
  display: flex;
  gap: 0.5rem;
  align-items: center;
  background: rgba(255, 255, 255, 0.05);
  padding: 0.25rem;
  border-radius: 50px;
  backdrop-filter: blur(10px);
}

.nav-link {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.6rem 1.2rem;
  border-radius: 50px;
  text-decoration: none;
  color: var(--text-gray);
  font-weight: 500;
  transition: all 0.3s ease;
  position: relative;
  overflow: hidden;
}

.nav-link i {
  font-size: 1.1rem;
  transition: transform 0.3s ease;
}

.nav-link span {
  font-size: 0.9rem;
}

.nav-link:hover {
  color: white;
  background: rgba(255, 255, 255, 0.1);
  transform: translateY(-2px);
}

.nav-link:hover i {
  transform: scale(1.1);
}

.nav-link.active {
  background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
  color: white;
  box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

/* User Actions Desktop */
.nav-actions-desktop {
  display: flex;
  align-items: center;
  gap: 1rem;
}

.user-info {
  display: flex;
  align-items: center;
  gap: 0.75rem;
  padding: 0.4rem 1rem 0.4rem 0.4rem;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50px;
  transition: all 0.3s ease;
}

.user-info:hover {
  background: rgba(255, 255, 255, 0.1);
  transform: translateY(-2px);
}

.user-avatar {
  width: 38px;
  height: 38px;
  background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.avatar-initials {
  color: white;
  font-weight: bold;
  font-size: 1rem;
}

.avatar-initials.large {
  font-size: 1.5rem;
}

.user-details {
  display: flex;
  flex-direction: column;
}

.user-name {
  color: white;
  font-size: 0.85rem;
  font-weight: 600;
}

.user-role {
  color: var(--text-gray);
  font-size: 0.7rem;
}

.user-role i {
  font-size: 0.7rem;
}

.btn-logout {
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 0.5rem 1.2rem;
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 50px;
  color: var(--danger);
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 0.9rem;
  font-weight: 500;
}

.btn-logout:hover {
  background: var(--danger);
  color: white;
  transform: translateY(-2px);
  box-shadow: 0 4px 15px rgba(239, 68, 68, 0.3);
}

/* Mobile Menu Button */
.mobile-menu-btn {
  display: none;
  background: none;
  border: none;
  cursor: pointer;
  padding: 0.5rem;
  z-index: 100;
}

.menu-icon {
  width: 24px;
  height: 20px;
  position: relative;
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.menu-icon span {
  width: 100%;
  height: 2px;
  background: white;
  transition: all 0.3s ease;
}

.mobile-menu-btn.active .menu-icon span:nth-child(1) {
  transform: rotate(45deg) translate(5px, 5px);
}

.mobile-menu-btn.active .menu-icon span:nth-child(2) {
  opacity: 0;
}

.mobile-menu-btn.active .menu-icon span:nth-child(3) {
  transform: rotate(-45deg) translate(7px, -7px);
}

/* Mobile Navigation */
.nav-links-mobile {
  position: fixed;
  top: 0;
  right: -100%;
  width: 80%;
  max-width: 350px;
  height: 100vh;
  background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
  backdrop-filter: blur(20px);
  padding: 5rem 1.5rem 1.5rem;
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
  transition: right 0.3s ease;
  z-index: 999;
  box-shadow: -5px 0 20px rgba(0, 0, 0, 0.3);
}

.nav-links-mobile.open {
  right: 0;
}

.mobile-user-info {
  display: flex;
  align-items: center;
  gap: 1rem;
  padding: 1rem;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 15px;
  margin-bottom: 1rem;
}

.mobile-avatar {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
}

.mobile-user-info h4 {
  color: white;
  margin: 0;
  font-size: 1.1rem;
}

.mobile-user-info p {
  color: var(--text-gray);
  margin: 5px 0 0;
  font-size: 0.8rem;
}

.mobile-user-role {
  display: inline-flex;
  align-items: center;
  gap: 0.3rem;
  margin-top: 5px;
  padding: 0.2rem 0.5rem;
  background: rgba(102, 126, 234, 0.2);
  border-radius: 20px;
  font-size: 0.7rem;
  color: var(--primary-color);
}

.mobile-user-role.admin {
  background: rgba(239, 68, 68, 0.2);
  color: #fbbf24;
}

.nav-links-mobile .nav-link {
  padding: 1rem;
  border-radius: 12px;
  justify-content: flex-start;
}

.mobile-logout {
  margin-top: auto;
  display: flex;
  align-items: center;
  gap: 0.5rem;
  padding: 1rem;
  background: rgba(239, 68, 68, 0.1);
  border: 1px solid rgba(239, 68, 68, 0.3);
  border-radius: 12px;
  color: var(--danger);
  cursor: pointer;
  transition: all 0.3s ease;
  font-size: 1rem;
  font-weight: 500;
}

.mobile-logout:hover {
  background: var(--danger);
  color: white;
}

/* Overlay */
.mobile-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  backdrop-filter: blur(3px);
  z-index: 998;
  animation: fadeIn 0.3s ease;
}

@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}

/* Main Container */
.main-container {
  max-width: 1400px;
  margin: 0 auto;
  padding: 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
  .nav-links-desktop,
  .nav-actions-desktop {
    display: none;
  }

  .mobile-menu-btn {
    display: block;
  }

  .nav-container {
    padding: 0.75rem 1rem;
  }

  .brand-text {
    font-size: 1.2rem;
  }

  .brand-icon svg {
    width: 28px;
    height: 28px;
  }
}

@media (min-width: 769px) and (max-width: 1024px) {
  .nav-link span {
    display: none;
  }

  .nav-link i {
    font-size: 1.3rem;
    margin: 0;
  }

  .nav-link {
    padding: 0.6rem 1rem;
  }

  .user-details {
    display: none;
  }

  .btn-logout span {
    display: none;
  }

  .btn-logout {
    padding: 0.5rem 1rem;
  }
}

/* Animations */
@keyframes slideIn {
  from {
    opacity: 0;
    transform: translateY(-20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.nav-link {
  animation: slideIn 0.3s ease backwards;
}

.nav-link:nth-child(1) { animation-delay: 0.1s; }
.nav-link:nth-child(2) { animation-delay: 0.2s; }
.nav-link:nth-child(3) { animation-delay: 0.3s; }
</style>
