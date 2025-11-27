<template lang="">
   
     <div class="container mt-4">
    <h2 class="mb-3">แสดงข้อมูลพนักงาน</h2>
    
    <div class="mb-3">
      <a class="btn btn-primary" href="/add_employees" role="button">Add+</a>
    </div>

    <!-- ตารางแสดงข้อมูลลูกค้า -->
    <table class="table table-bordered table-striped">
      <thead class="table-primary">
        <tr>
          <th>ID</th>
          <th>ชื่อ</th>
          <th>นามสกุล</th>
          <th>ตำแหน่ง</th>
          <th>เงินเดือน</th>
         
        </tr>
      </thead>
      <tbody>
        <tr v-for="employee in employeess" :key="employee.emp_id">
          <td>{{ employee.emp_id }}</td>
          <td>{{ employee.firstname }}</td>
          <td>{{ employee.lastname }}</td>
          <td>{{ employee.position }}</td>
          <td>{{ employee.salary }}</td>

<!--เพิ่มปุ่มลบ -->
     





        </tr>
      </tbody>
    </table>

    <!-- Loading -->
    <div v-if="loading" class="text-center">
      <p>กำลังโหลดข้อมูล...</p>
    </div>

    <!-- Error -->
    <div v-if="error" class="alert alert-danger">
      {{ error }}
    </div>
  </div>




</template>
<script>
import { ref, onMounted } from "vue";

export default {
  name: "EmployeesList",
  setup() {
    const employeess = ref([]);
    const loading = ref(true);
    const error = ref(null);

    // ฟังก์ชันดึงข้อมูลจาก API ด้วย GET
    const fetchEmployeess = async () => {
      try {
        const response = await fetch("http://localhost/exprojact_67707925/php_api/database/show_employees.php", {
          method: "GET",
          headers: {
            "Content-Type": "application/json"
          }
        });

        if (!response.ok) {
          throw new Error("ไม่สามารถดึงข้อมูลได้");
        }

        const result = await response.json();
        if (result.success) {
          employeess.value = result.data;
        } else {
          error.value = result.message;
        }

      } catch (err) {
        error.value = err.message;
      } finally {
        loading.value = false;
      }
    };

    onMounted(() => {
      fetchEmployeess();
    });





//ฟังก์ชั่นการลบข้อมูล ***
const deleteEmployees = async (id) => {
  if (!confirm("คุณต้องการลบข้อมูลนี้ใช่หรือไม่?")) return;

  try {
    const response = await fetch("http://localhost/exprojact_67707925/php_api/database/show_employees.php", {
      method: "DELETE",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify({ employees_id: id })
    });

    const result = await response.json();

    if (result.success) {
      // ลบออกจาก customers ทันที (ไม่ต้องโหลดใหม่)
      employeess.value = employeess.value.filter(c => c.employees_id !== id);
      alert(result.message);
    } else {
      alert(result.message);
    }

  } catch (err) {
    alert("เกิดข้อผิดพลาด: " + err.message);
  }
};
 







    return {
      employeess,
      loading,
      deleteEmployees,
      error
    };
  }
};
</script>