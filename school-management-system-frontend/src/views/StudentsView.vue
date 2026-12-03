<script setup>
import { ref } from 'vue'

const students = ref([])
const selectedStudent = ref(null)
const editingStudent = ref(null)
const classes = ref([])
const newStudent =ref(null)


function loadStudents() {
  fetch('http://127.0.0.1:8000/api/students')
    .then((response) => response.json())
    .then((data) => {
      students.value = data

      if (selectedStudent.value) {
        selectedStudent.value = data.find((student) => student.id === selectedStudent.value.id)
      }
    })
}

loadStudents()

function viewStudent(student) {
  selectedStudent.value = student
}

function closeStudentDetails() {
  selectedStudent.value = null
}

function openEditStudent(student) {
  editingStudent.value = { ...student }
  selectedStudent.value = null
  console.log(editingStudent.value)
}

function openAddStudent() {
  newStudent.value = {
    student_code: '',
    first_name: '',
    last_name: '',
    gender: '',
    date_of_birth: '',
    phone: '',
    address: '',
    class_id: '',
    enrollment_date: '',
  }
  console.log(newStudent.value)
}


function saveStudent() {
  fetch(`http://127.0.0.1:8000/api/students/${editingStudent.value.id}`, {
    method: 'PATCH',

    headers: {
      'Content-Type': 'application/json',
    },

    body: JSON.stringify(editingStudent.value),
  })
    .then((response) => response.json())
    .then((data) => {
      console.log(data)
      loadStudents()
      editingStudent.value = null
    })
}

fetch('http://127.0.0.1:8000/api/classes')
  .then((response) => response.json())
  .then((data) => {
    classes.value = data
    console.log(classes.value)
  })

function closeEditStudent() {
  editingStudent.value = null
}

function deleteStudent(student) {
  const confirmed = confirm (
    'Are you sure you want to delete this student?'
  )

  if (!confirmed) {
    return
  }

  fetch(`http://127.0.0.1:8000/api/students/${student.id}`, {
    method: 'DELETE'
  })

  .then(response => response.json)
  .then(data => {
    console.log(data)
    loadStudents()
  })
}

function closeAddStudent() {
  console.log('Cancel Clicked')
  newStudent.value = null
}

function createStudent() {
  fetch('http://127.0.0.1:8000/api/students', {
    method: 'POST',

    headers: {
    'Content-Type': 'application/json'
    },

    body: JSON.stringify(newStudent.value)
  })
    
    .then(response => response.json())
    .then(data => {
      console.log(data)
      loadStudents()
      newStudent.value = null
    })
}
</script>

<template>
  <div>
    <h1>Students</h1>
    <p>Student Management Page</p>

    <button
      class="add-button"
      @click="openAddStudent"
    >
      + Add Student
    </button>

    <table class="student-table">
      <thead>
        <tr>
          <th>Student Code</th>
          <th>Full Name</th>
          <th>Gender</th>
          <th>Class</th>
          <th>Phone</th>
          <th>Enrollment Date</th>
          <th>Actions</th>
        </tr>
      </thead>

      <tbody>
        <tr v-for="student in students">
          <td>{{ student.student_code }}</td>
          <td>{{ student.first_name }} {{ student.last_name }}</td>
          <td>{{ student.gender }}</td>
          <td>{{ student.school_class.class_name }}</td>
          <td>{{ student.phone }}</td>
          <td>{{ student.enrollment_date }}</td>
          <td>
            <button class="action-button" @click="viewStudent(student)">View</button>
            <button class="action-button delete-button"
              @click="deleteStudent(student)">
              Delete
            </button>
          </td>
        </tr>
      </tbody>
    </table>

    <div v-if="newStudent" class="modal-overlay">
      <div class="modal-box">
      <h2>Add New Student</h2>

      <div class="form-group">
        <label>Student Code</label>
        <input v-model="newStudent.student_code">
      </div>

      <div class="form-group">
        <label>First Name</label>
        <input v-model="newStudent.first_name">
      </div>
      
      <div class="form-group">
      <label>Last Name</label>
      <input v-model="newStudent.last_name">
      </div>

      <div class="form-group">
        <label>Gender</label>
      <select v-model="newStudent.gender">
        <option value="Male">Male</option>
        <option value="Female">Female</option>
      </select>
      </div>

    <div class="form-group">
      <label>Date of Birth</label>
    <input
      type="date"
      v-model="newStudent.date_of_birth"
    ></div>

    <div class="form-group">
      <label>Phone</label>
    <input v-model="newStudent.phone">
    </div>

    <div class="form-group">
      <label>Enrollment Date</label>
    <input
      type="date"
      v-model="newStudent.enrollment_date"
    ></div>

    <div class="form-group">
      <label>Class</label>

    <select v-model="newStudent.class_id">
      <option
        v-for="schoolClass in classes"
        :value="schoolClass.id"
      >
        {{ schoolClass.class_name }}
      </option>
    </select>
    </div>


    <div class="form-actions">
    <button class="cancel-button" @click="closeAddStudent">Cancel</button>

    <button class="create-button" @click="createStudent">Create</button>
    </div>
    </div>
    </div>

    <div v-if="selectedStudent" class="student-details">
      <h2>Student Details</h2>
      <p>Student Code: {{ selectedStudent.student_code }}</p>
      <p>
        Full Name:
        {{ selectedStudent.first_name }} {{ selectedStudent.last_name }}
      </p>
      <p>Gender: {{ selectedStudent.gender }}</p>
      <p>Class: {{ selectedStudent.school_class.class_name }}</p>
      <p>Phone: {{ selectedStudent.phone }}</p>
      <p>Enrollment Date: {{ selectedStudent.enrollment_date }}</p>

      <div class="form-actions">
      <button class="close-button" @click="closeStudentDetails">Close</button>

      <button class="action-button edit-button" @click="openEditStudent(selectedStudent)">
        Edit
      </button>
      </div>
    </div>

    <div v-if="editingStudent" class="modal-overlay">
      <div class="modal-box">
      <h2>Edit Student</h2>

      <div class="form-group"><label>First Name</label>
      <input v-model="editingStudent.first_name" />
      </div>

      <div class="form-group">
  <label>Last Name</label>
  <input v-model="editingStudent.last_name" />
</div>

<div class="form-group">
  <label>Gender</label>
  <select v-model="editingStudent.gender">
    <option value="Male">Male</option>
    <option value="Female">Female</option>
  </select>
</div>

<div class="form-group">
  <label>Date of Birth</label>
  <input
    type="date"
    v-model="editingStudent.date_of_birth"
  />
</div>

<div class="form-group">
  <label>Phone</label>
  <input v-model="editingStudent.phone" />
</div>

<div class="form-group">
  <label>Enrollment Date</label>
  <input
    type="date"
    v-model="editingStudent.enrollment_date"
  />
</div>

<div class="form-group">
  <label>Class</label>
  <select v-model="editingStudent.class_id">
    <option
      v-for="schoolClass in classes"
      :value="schoolClass.id"
    >
      {{ schoolClass.class_name }}
    </option>
  </select>
</div>
<div class="form-actions">
      <button  @click="saveStudent" class="create-button">Save</button>

      <button  @click="closeEditStudent" class="cancel-button">Cancel</button>
</div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.student-table {
  width: 100%;
}

.student-table th,
.student-table td {
  padding: 12px;
  text-align: left;
}

.student-table th {
  border-bottom: 2px solid #f48fb1;
  background: #fce4ec;
}

.student-table td {
  border-bottom: 1px solid #ddd;
}

.action-button {
  padding: 6px 10px;
  margin-right: 5px;
  border-radius: 6px;
  cursor: pointer;
  border: none;
}

.view-button {
  background-color: #bbdefb;
}

.edit-button {
  background-color: #fff59d;
}

.delete-button {
  background-color: #ffcdd2;
}

.student-details {
  margin-top: 24px;
  padding: 20px;
  background: #fffdf5;
  border-radius: 12px;
}

.close-button {
  padding: 8px 16px;
  border: none;
  border-radius: 8px;
  background-color: #f8bbd0;
  cursor: pointer;
  font-size: 14px;
}


.modal-overlay {
  position: fixed;
  inset: 0;
  display: flex;
  justify-content: center;
  align-items: center;
  background-color: rgba(0, 0, 0, 0.35)
}

.modal-box {
  background-color: white;
  padding: 24px;
  width: 500px;
  border-radius: 12px;
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.form-group {
  display: flex;
  flex-direction: column;
  margin-bottom: 12px;
}

.form-group input, .form-group select {
  width: 100%;
}

.cancel-button {
  padding: 8px 16px;
  border: none;
  border-radius: 8px;
  background-color: #eeeeee;
  cursor: pointer;
}

.create-button {
  padding: 8px 16px;
  border: none;
  border-radius: 8px;
  background-color: #f48fb1;
  cursor: pointer;
  font-weight: bold;
}

.form-actions {
  display: flex;
  gap: 10px;
  margin-top: 12px;
}

.create-button:hover {
  background-color: #ec6f9d;
}

.cancel-button:hover {
  background-color: #dddddd;
}

.add-button {
  padding: 10px 18px;
  border: none;
  border-radius: 8px;
  background-color: #f48fb1;
  font-size: 14px;
  font-weight: bold;
  cursor: pointer;

  margin-bottom: 12px;
}

.add-button:hover {
  background-color: #ec6f9d;
}

.create-button:hover {
  background-color: #ec6f9d;
}
</style>
