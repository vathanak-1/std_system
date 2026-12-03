<script setup>
import { ref } from 'vue'
const teachers =ref([])
const newTeacher = ref(null)
const editingTeacher = ref(null)

function loadTeachers() {
fetch('http://127.0.0.1:8000/api/teachers')
    .then((response) => response.json())
    .then((data) => {
    teachers.value = data
    console.log(teachers.value)
    })
}

loadTeachers()

function openAddTeacher() {
  newTeacher.value ={
    teacher_code: '',
    first_name: '',
    last_name: '',
    gender: '',
    date_of_birth: '',
    phone: '',
    address: '',
    hire_date: '',
    email: '',
  }

  console.log(newTeacher.value)
}

function openEditTeacher(teacher) {
  editingTeacher.value = { ...teacher }

  console.log(editingTeacher.value)
}
async function saveTeacher() {
  try {
    const response = await fetch('http://127.0.0.1:8000/api/teachers', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json'
      },
      body: JSON.stringify(newTeacher.value)
    })

    if (!response.ok) {
      throw new Error('Failed to save teacher')
    }

    await loadTeachers()

    newTeacher.value = null
  } catch (error) {
    console.error(error)
  }
}
</script>

<template>
<div>
    <h1>Teachers</h1>
    <p>Teacher Management Page</p>

    <button @click="openAddTeacher">
      + Add Teacher
    </button>

    <div v-if="newTeacher" class="teacher-form">

    <h2>Add Teacher</h2>

    <label>Teacher Code</label>
    <input v-model="newTeacher.teacher_code" />

    <label>First Name</label>
    <input v-model="newTeacher.first_name" />

    <label>Last Name</label>
    <input v-model="newTeacher.last_name" />

    <label>Gender</label>
    <select v-model="newTeacher.gender">
      <option value="Male">Male</option>
      <option value="Female">Female</option>
    </select>

    <label>Date of Birth</label>
    <input type="date" v-model="newTeacher.date_of_birth" />

    <label>Phone</label>
    <input v-model="newTeacher.phone" />

    <label>Address</label>
    <input v-model="newTeacher.address" />

    <label>Hire Date</label>
    <input type="date" v-model="newTeacher.hire_date" />

    <label>Email</label>
    <input type="email" v-model="newTeacher.email" />

    <div class="form-actions">
      <button @click="saveTeacher">Save</button>
      <button @click="newTeacher = null">Cancel</button>
    </div>

</div>

    <table class="teacher-table">
  <thead>
    <tr>
      <th>Teacher Code</th>
      <th>Full Name</th>
      <th>Gender</th>
      <th>Phone</th>
      <th>Hire Date</th>
      <th>Actions</th>
    </tr>
  </thead>

  <tbody>
    <tr v-for="teacher in teachers" :key="teacher.id">
      <td>{{ teacher.teacher_code }}</td>

      <td>
        {{ teacher.last_name }} {{ teacher.first_name }}
      </td>

      <td>{{ teacher.gender }}</td>
      <td>{{ teacher.phone }}</td>
      <td>{{ teacher.hire_date }}</td>

      <td>
        <button>View</button>
        <button @click="openEditTeacher(teacher)">
          Edit
        </button>
        <button>Delete</button>
      </td>
    </tr>
  </tbody>
</table>
</div>


</template>

<style scoped>
</style>