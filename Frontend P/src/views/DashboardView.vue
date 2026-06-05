<template>
  <div class="dashboard-container">
    <header class="navbar">
      <div class="nav-brand">📚 Panel de Inventario</div>
      <div class="nav-user" v-if="user">
        <span>Bienvenido, <strong>{{ user.fullname }}</strong></span>
        <button @click="handleLogout" class="btn-logout">Cerrar Sesión</button>
      </div>
    </header>

    <section class="filters-section">
      <h3>Filtrar por Categoría:</h3>
      <div class="categories-container">
        <button 
          @click="selectCategory('')" 
          :class="['btn-category', !selectedGenId ? 'active' : '']"
        >
          Todos los libros
        </button>
        <button 
          v-for="gen in generes" 
          :key="gen.id" 
          @click="selectCategory(gen.id)"
          :class="['btn-category', selectedGenId === gen.id ? 'active' : '']"
        >
          {{ gen.name }}
        </button>
      </div>
    </section>

    <main class="books-grid-container">
      <div v-if="books.length === 0" class="no-books">
        No se encontraron libros activos para esta categoría.
      </div>
      
      <div v-else class="books-grid">
        <div v-for="book in books" :key="book.id" class="book-card">
          <img :src="book.image || 'https://via.placeholder.com/150x200?text=Sin+Portada'" :alt="book.name" class="book-img" />
          <div class="book-info">
            <span class="book-genre">{{ book.genere ? book.genere.name : 'Sin Género' }}</span>
            <h4 class="book-title">{{ book.name }}</h4>
            <p class="book-summary">{{ truncateText(book.summary, 80) }}</p>
            <div class="book-footer">
              <span class="book-price">${{ book.price }}</span>
              <button @click="openEditModal(book)" class="btn-edit">Editar</button>
            </div>
          </div>
        </div>
      </div>
    </main>

    <div v-if="showModal" class="modal-overlay">
      <div class="modal-content">
        <h3>Modificar Información del Libro</h3>
        <form @submit.prevent="handleUpdateBook">
          <div class="form-group">
            <label>Nombre del Libro</label>
            <input type="text" v-model="editableBook.name" required />
          </div>

          <div class="form-group">
            <label>Precio ($)</label>
            <input type="number" step="0.01" v-model="editableBook.price" required />
          </div>

          <div class="form-group">
            <label>Categoría / Género</label>
            <select v-model="editableBook.gen_id" required>
              <option v-for="gen in generes" :key="gen.id" :value="gen.id">
                {{ gen.name }}
              </option>
            </select>
          </div>

          <div class="form-group">
            <label>Resumen / Sinopsis</label>
            <textarea v-model="editableBook.summary" rows="3"></textarea>
          </div>

          <div class="modal-actions">
            <button type="button" @click="closeModal" class="btn-cancel">Cancelar</button>
            <button type="submit" :disabled="saving" class="btn-save">
              {{ saving ? 'Guardando...' : 'Actualizar Libro' }}
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  name: 'DashboardView',
  data() {
    return {
      user: null,
      books: [],
      generes: [],
      selectedGenId: '', // Filtro activo de categoría
      showModal: false,
      editableBook: {}, // Copia del libro para el formulario
      saving: false
    }
  },
  created() {
    // Recuperar datos del usuario logueado
    const sessionUser = localStorage.getItem('user')
    if (sessionUser) {
      this.user = JSON.parse(sessionUser)
    }
    
    // Configurar Axios globales para inyectar el Token en cada petición
    const token = localStorage.getItem('token')
    axios.defaults.headers.common['Authorization'] = `Bearer ${token}`

    // Cargar datos iniciales de la API de Laravel
    this.fetchGeneres()
    this.fetchBooks()
  },
  methods: {
    // 1. Obtener categorías
    async fetchGeneres() {
      try {
        const response = await axios.get('http://127.0.0.1:8000/api/generes')
        this.generes = response.data
      } catch (error) {
        console.error('Error al traer géneros:', error)
      }
    },
    // 2. Obtener libros (con soporte para filtros por URL)
    async fetchBooks() {
      try {
        const url = this.selectedGenId 
          ? `http://127.0.0.1:8000/api/books?gen_id=${this.selectedGenId}`
          : 'http://127.0.0.1:8000/api/books'
        const response = await axios.get(url)
        this.books = response.data
      } catch (error) {
        console.error('Error al traer libros:', error)
      }
    },
    // 3. Cambiar de filtro de categoría
    selectCategory(genId) {
      this.selectedGenId = genId
      this.fetchBooks()
    },
    // 4. Control del Modal de Edición
    openEditModal(book) {
      this.editableBook = { ...book } // Clonamos para no alterar la tarjeta antes de guardar
      this.showModal = true
    },
    closeModal() {
      this.showModal = false
      this.editableBook = {}
    },
    // 5. Enviar la actualización PUT a la API
    async handleUpdateBook() {
      this.saving = true
      try {
        await axios.put(`http://127.0.0.1:8000/api/books/${this.editableBook.id}`, {
          name: this.editableBook.name,
          price: this.editableBook.price,
          gen_id: this.editableBook.gen_id,
          summary: this.editableBook.summary
        })
        
        // Si sale bien, refrescamos la lista y cerramos el modal
        await this.fetchBooks()
        this.closeModal()
        alert('Libro actualizado de forma exitosa')
      } catch (error) {
        alert('Ocurrió un error al intentar modificar el libro')
        console.error(error)
      } finally {
        this.saving = false
      }
    },
    // 6. Destruir sesión
    handleLogout() {
      localStorage.clear()
      this.$router.push('/')
    },
    // Utilidad para recortar textos largos en las cards
    truncateText(text, length) {
      if (!text) return ''
      return text.length > length ? text.substring(0, length) + '...' : text;
    }
  }
}
</script>

<style scoped>
/* Estructura Visual de la Aplicación */
.dashboard-container {
  min-height: 100vh;
  background-color: #f8fafc;
}

.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background-color: #1e293b;
  color: white;
  padding: 1rem 2rem;
}

.nav-brand {
  font-size: 1.3rem;
  font-weight: bold;
}

.nav-user {
  display: flex;
  align-items: center;
  gap: 1.5rem;
}

.btn-logout {
  background-color: #ef4444;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
}

.btn-logout:hover {
  background-color: #dc2626;
}

/* Sección de Filtros */
.filters-section {
  padding: 1.5rem 2rem;
  background: white;
  border-bottom: 1px solid #e2e8f0;
}

.filters-section h3 {
  margin: 0 0 0.75rem 0;
  font-size: 1rem;
  color: #64748b;
}

.categories-container {
  display: flex;
  gap: 0.75rem;
  flex-wrap: wrap;
}

.btn-category {
  background-color: #f1f5f9;
  border: 1px solid #cbd5e1;
  padding: 0.5rem 1.2rem;
  border-radius: 20px;
  cursor: pointer;
  color: #334155;
  font-weight: 500;
  transition: all 0.2s;
}

.btn-category:hover {
  background-color: #e2e8f0;
}

.btn-category.active {
  background-color: #3b82f6;
  color: white;
  border-color: #3b82f6;
}

/* Grid de Libros */
.books-grid-container {
  padding: 2rem;
}

.no-books {
  text-align: center;
  color: #64748b;
  font-size: 1.1rem;
  margin-top: 3rem;
}

.books-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(280px, 1-fraction));
  gap: 2rem;
}

/* Tarjetas de Libros */
.book-card {
  background: white;
  border-radius: 8px;
  box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
  overflow: hidden;
  display: flex;
  flex-direction: column;
  border: 1px solid #e2e8f0;
}

.book-img {
  width: 100%;
  height: 220px;
  object-fit: cover;
}

.book-info {
  padding: 1.25rem;
  display: flex;
  flex-direction: column;
  flex-grow: 1;
}

.book-genre {
  font-size: 0.75rem;
  color: #3b82f6;
  text-transform: uppercase;
  font-weight: 700;
  margin-bottom: 0.25rem;
}

.book-title {
  margin: 0 0 0.5rem 0;
  font-size: 1.15rem;
  color: #1e293b;
}

.book-summary {
  font-size: 0.88rem;
  color: #64748b;
  margin: 0 0 1.5rem 0;
  line-height: 1.4;
  flex-grow: 1;
}

.book-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: auto;
}

.book-price {
  font-size: 1.3rem;
  font-weight: bold;
  color: #0f172a;
}

.btn-edit {
  background-color: #10b981;
  color: white;
  border: none;
  padding: 0.4rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
}

.btn-edit:hover {
  background-color: #059669;
}

/* Ventana Modal */
.modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.5);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 1000;
}

.modal-content {
  background: white;
  padding: 2rem;
  border-radius: 8px;
  width: 100%;
  max-width: 500px;
  box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
}

.modal-content h3 {
  margin-top: 0;
  margin-bottom: 1.5rem;
  color: #1e293b;
}

.form-group {
  margin-bottom: 1.25rem;
}

.form-group label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.4rem;
  font-size: 0.85rem;
  color: #475569;
}

.form-group input, .form-group select, .form-group textarea {
  width: 100%;
  padding: 0.6rem;
  border: 1px solid #cbd5e1;
  border-radius: 4px;
  box-sizing: border-box;
}

.modal-actions {
  display: flex;
  justify-content: flex-end;
  gap: 0.75rem;
  margin-top: 1.75rem;
}

.btn-cancel {
  background-color: #94a3b8;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
}

.btn-save {
  background-color: #3b82f6;
  color: white;
  border: none;
  padding: 0.5rem 1rem;
  border-radius: 4px;
  cursor: pointer;
  font-weight: 600;
}

.btn-save:hover {
  background-color: #2563eb;
}
</style>