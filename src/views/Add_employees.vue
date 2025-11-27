<template>
  <div class="container mt-4 col-md-4 bg-body-secondary ">
    <h2 class="text-center mb-3">เพิ่มข้อมูลพนักงาน</h2>
    <form @submit.prevent="addEmployees">
      <div class="mb-2">
        <input v-model="employees.firstname" class="form-control" placeholder="ชื่อ" required />
      </div>
      <div class="mb-2">
        <input v-model="employees.lastname" class="form-control" placeholder="นามสกุล" required />
      </div>
      <div class="mb-2">
        <input v-model="employees.position" class="form-control" placeholder="ตำแหน่ง" required />
      </div>
      <div class="mb-2">
        <input v-model="employees.salary" class="form-control" placeholder="เงินเดือน" required />
      </div>
     
      <div class="text-center mt-4 ">
      <button type="submit" class="btn btn-primary mb-4">บันทึก</button> &nbsp;
      <button type="reset" class="btn btn-secondary mb-4">ยกเลิก</button>
      </div>
    </form>

    <div v-if="message" class="alert alert-info mt-3">
      {{ message }}
    </div>
  </div>
</template>


<script>
export default {
  data() {
    return {
      employees: {
        firstname: "",
        lastname: "",
        position: "",
        salary: "",
        
      },
      message: ""
    };
  },
  methods: {
    async addEmployees() {
      try {
        const res = await fetch("http://localhost/final_67707925/src/views/Add_employees.vue", {
          method: "POST",
          headers: { "Content-Type": "application/json" },
          body: JSON.stringify(this.employees)
        });
        const data = await res.json();
        this.message = data.message;

        if (data.success) {
          // ✅ เคลียร์ข้อมูลใน textbox หลังบันทึกสำเร็จ
          this.employees = { firstname: "", lastname: "", position: "", salary: "", password: "" };
        }

      } catch (err) {
        this.message = "เกิดข้อผิดพลาด: " + err.message;
      }
    }
  }
}
</script>