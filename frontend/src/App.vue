<script setup>
import Job from './views/Job/Home.vue';
</script>

<template>
  <div id="app">
    <header class="header">
      <div class="container">
        <div class="logo">
          <h1>JobBar</h1>
        </div>
        <nav class="nav">
          <router-link to="/" class="nav-link">Home</router-link>
          <router-link to="/jobs" class="nav-link">Jobs</router-link>
          <router-link to="/about" class="nav-link">About</router-link>
          <router-link to="/contact" class="nav-link">Contact</router-link>
        </nav>
        <div class="auth-links">
          <router-link to="/login" class="auth-link">Login</router-link>
          <router-link to="/register" class="auth-link register">Register</router-link>
        </div>
      </div>
    </header>
    
    <main class="main-content">
      <div class="container">
        <router-view />
        <Job />
      </div>
    </main>
    
    <footer class="footer">
      <div class="container">
        <p>&copy; 2023 JobBar. All rights reserved.</p>
      </div>
    </footer>
  </div>
</template>

<style>
/* Global Styles */
*, *::before, *::after {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

html, body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background-color: #f8f9fa;
  color: #333;
  line-height: 1.6;
}

.container {
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

/* App Layout */
#app {
  min-height: 100vh;
  display: flex;
  flex-direction: column;
}

/* Header Styles */
.header {
  background: white;
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
  position: sticky;
  top: 0;
  z-index: 100;
}

.header .container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 1rem 20px;
}

.logo h1 {
  color: #2c3e50;
  font-size: 1.8rem;
  font-weight: 700;
}

.nav {
  display: flex;
  gap: 2rem;
}

.nav-link {
  text-decoration: none;
  color: #6c757d;
  font-weight: 500;
  padding: 0.5rem 1rem;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.nav-link:hover,
.nav-link.router-link-active {
  color: #007bff;
  background-color: #f8f9fa;
}

.auth-links {
  display: flex;
  gap: 1rem;
}

.auth-link {
  text-decoration: none;
  padding: 0.5rem 1.5rem;
  border-radius: 25px;
  font-weight: 500;
  transition: all 0.3s ease;
}

.auth-link:not(.register) {
  color: #6c757d;
  border: 2px solid #e9ecef;
}

.auth-link:not(.register):hover {
  color: #007bff;
  border-color: #007bff;
}

.auth-link.register {
  background-color: #007bff;
  color: white;
  border: 2px solid #007bff;
}

.auth-link.register:hover {
  background-color: #0056b3;
  border-color: #0056b3;
}

/* Main Content */
.main-content {
  flex: 1;
  padding: 2rem 0;
}

/* Footer */
.footer {
  background-color: #2c3e50;
  color: white;
  text-align: center;
  padding: 2rem 0;
  margin-top: auto;
}

.footer p {
  margin: 0;
  opacity: 0.8;
}

/* Responsive Design */
@media (max-width: 768px) {
  .header .container {
    flex-direction: column;
    gap: 1rem;
  }
  
  .nav {
    order: 3;
    gap: 1rem;
  }
  
  .auth-links {
    order: 2;
  }
  
  .logo {
    order: 1;
  }
  
  .nav-link,
  .auth-link {
    padding: 0.4rem 0.8rem;
    font-size: 0.9rem;
  }
}

@media (max-width: 480px) {
  .nav {
    flex-wrap: wrap;
    justify-content: center;
  }
  
  .auth-links {
    flex-direction: column;
    width: 100%;
    gap: 0.5rem;
  }
}</style>