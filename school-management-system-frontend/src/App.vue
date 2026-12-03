<script setup>
import { RouterView, RouterLink } from 'vue-router'
</script>

<template>
  <div class="admin-layout">
    <aside class="sidebar">
      <h2>School Admin</h2>

      <nav>
        <RouterLink to="/" class="menu-item">
          Dashboard
        </RouterLink>
        <RouterLink to="/students" class="menu-item">
          Students
        </RouterLink>
        <RouterLink to="/teachers">
          Teachers
        </RouterLink>
        <p class="menu-item">Classes</p>
        <p class="menu-item">Attendances</p>
      </nav>
    </aside>

    <main class="main-content">
      <RouterView />
    </main>
  </div>
</template>


<style scoped>
.admin-layout {
  display: flex;
  min-height: 100vh;
}

.sidebar {
  width: 220px;
  padding: 24px;
  background-color: #fce4ec;
}

.main-content {
  flex: 1;
  padding: 24px;
  background-color: #fff8dc;
}

.sidebar h2 {
  margin-top: 0;
}

.main-content h1 {
  margin-top: 0;
}

.menu-item {
  padding: 12px 14px;
  margin: 8px 0;
  border-radius: 10px;
  cursor: pointer;
}

.menu-item:hover {
  background-color: #f8bbd0;
}

.menu-item.active {
  background-color: #f48fb1;
  font-weight: bold;
}

.menu-item {
  display: block;
  padding: 12px 14px;
  margin: 8px 0;
  border-radius: 10px;
  cursor: pointer;
  font-size: 16px;
  font-weight: 500;

  text-decoration: none;
  color: black;

}

.admin-layout {
  display: flex;
  min-height: 100vh;
  font-family: Arial, sans-serif;
}

.sidebar h2 {
  margin: 0 0 28px 0;
  line-height: 1;
  font-size: 22px;
}

.router-link-active{
  background-color: #f48fb1;
  font-weight: bold;
}
</style>
