<template>
  <div class="login-container">
    <div class="login-card">
      <h2>Catálogo de Libros</h2>
      <p class="subtitle">Inicia sesión para gestionar el inventario</p>

      <form @submit.prevent="handleLogin">
        <div class="form-group">
          <label for="username">Nombre de Usuario (Correo)</label>
          <input 
            type="email" 
            id="username" 
            v-model="username" 
            placeholder="ejemplo@correo.com" 
            required
          />
        </div>

        <div class="form-group">
          <label for="password">Contraseña</label>
          <input 
            type="password" 
            id="password" 
            v-model="passwd" 
            placeholder="••••••••" 
            required
          />
        </div>

        <div v-if="errorMessage" class="error-alert">
          {{ errorMessage }}
        </div>

        <button type="submit" :disabled="loading" class="btn-login">
          {{ loading ? 'Ingresando...' : 'Iniciar Sesión' }}
        </button>
      </form>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'LoginView',
  data() {
    return {
      username: '', // Vinculado al input de usuario
      passwd: '',   // Vinculado al input de contraseña
      errorMessage: '', // Guarda el texto si las credenciales fallan
      loading: false // Controla el estado visual del botón
    }
  },
  methods: {
    async handleLogin() {
      this.errorMessage = ''
      this.loading = true

      try {
        // Petición POST a la API de Laravel (Sanctum)
        const response = await axios.post('http://127.0.0.1:8000/api/login', {
          username: this.username,
          passwd: this.passwd
        })

        // Si la API responde con éxito, guardamos el Token en el navegador
        const token = response.data.access_token
        const user = JSON.stringify(response.data.user)
        
        localStorage.setItem('token', token)
        localStorage.setItem('user', user)

        // Redireccionamos automáticamente al Catálogo (Dashboard)
        this.$router.push('/dashboard')

      } catch (error) {
        // Si el backend responde con un 401 u otro error, lo atrapamos aquí
        if (error.response && error.response.data) {
          this.errorMessage = error.response.data.message || 'Credenciales inválidas'
        } else {
          this.errorMessage = 'No se pudo conectar con el servidor backend'
        }
      } finally {
        this.loading = false
      }
    }
  }
}
</script>

<style scoped>
/* Estilos visuales para centrar la tarjeta de Login */
.login-container {
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 100vh;
  background-color: #f4f6f9;
}

.login-card {
  background: #ffffff;
  padding: 2.5rem;
  border-radius: 8px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  width: 100%;
  max-width: 400px;
}

h2 {
  margin: 0 0 0.5rem 0;
  color: #2c3e50;
  text-align: center;
}

.subtitle {
  color: #7f8c8d;
  text-align: center;
  margin-bottom: 2rem;
  font-size: 0.9rem;
}

.form-group {
  margin-bottom: 1.5rem;
}

label {
  display: block;
  margin-bottom: 0.5rem;
  font-weight: 600;
  font-size: 0.85rem;
  color: #34495e;
}

input {
  width: 100%;
  padding: 0.75rem;
  border: 1px solid #dcdde1;
  border-radius: 4px;
  box-sizing: border-box;
  font-size: 0.95rem;
  transition: border-color 0.2s;
}

input:focus {
  outline: none;
  border-color: #3498db;
}

.error-alert {
  background-color: #fde8e8;
  color: #e74c3c;
  padding: 0.75rem;
  border-radius: 4px;
  font-size: 0.85rem;
  margin-bottom: 1.5rem;
  border-left: 4px solid #e74c3c;
}

.btn-login {
  width: 100%;
  padding: 0.75rem;
  background-color: #3498db;
  color: white;
  border: none;
  border-radius: 4px;
  font-size: 1rem;
  font-weight: bold;
  cursor: pointer;
  transition: background-color 0.2s;
}

.btn-login:hover {
  background-color: #2980b9;
}

.btn-login:disabled {
  background-color: #bdc3c7;
  cursor: not-allowed;
}
</style>